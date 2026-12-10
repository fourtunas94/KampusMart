<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BankAccount;
use App\Models\Complaint;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminRefundRejectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejecting_refund_completes_complaint_and_notifies_buyer_and_seller(): void
    {
        $admin = $this->createAdmin();
        $refund = $this->createRefund('diajukan', 'diproses');
        $adminNote = 'Bukti transaksi tidak memenuhi ketentuan.';

        $this->actingAs($admin, 'admin')
            ->post(route('admin.refunds.reject', $refund->id), [
                'catatan_admin' => $adminNote,
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Refund ditolak.');

        $this->assertDatabaseHas('refunds', [
            'id' => $refund->id,
            'status' => 'ditolak',
            'catatan_admin' => $adminNote,
        ]);
        $this->assertDatabaseHas('complaints', [
            'id' => $refund->complaint_id,
            'status' => 'selesai',
            'tanggapan_admin' => $adminNote,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $refund->buyer_id,
            'tipe' => 'refund_ditolak',
            'ref_id' => $refund->order_id,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $refund->order->seller_id,
            'tipe' => 'refund_ditolak',
            'ref_id' => $refund->order_id,
        ]);
    }

    public function test_admin_can_finish_a_complaint_after_a_partially_failed_rejection(): void
    {
        $admin = $this->createAdmin();
        $refund = $this->createRefund('ditolak', 'diproses');
        $adminNote = 'Bukti transaksi tidak memenuhi ketentuan.';
        $refund->update(['catatan_admin' => $adminNote]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.refunds.index'))
            ->assertOk()
            ->assertSee('Selesaikan Komplain');

        $this->post(route('admin.refunds.reject', $refund->id), [
            'catatan_admin' => $adminNote,
        ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Status komplain berhasil diselesaikan.');

        $this->assertDatabaseHas('complaints', [
            'id' => $refund->complaint_id,
            'status' => 'selesai',
            'tanggapan_admin' => $adminNote,
        ]);
        $this->assertSame(2, Notification::where('tipe', 'refund_ditolak')->count());
    }

    public function test_admin_can_reopen_a_rejected_refund_for_review(): void
    {
        $admin = $this->createAdmin();
        $refund = $this->createRefund('ditolak', 'selesai');
        $adminNote = 'Bukti transaksi tidak memenuhi ketentuan.';
        $refund->update(['catatan_admin' => $adminNote]);
        $refund->complaint->update(['tanggapan_admin' => $adminNote]);

        foreach ([$refund->buyer_id, $refund->order->seller_id] as $userId) {
            Notification::create([
                'user_id' => $userId,
                'tipe' => 'refund_ditolak',
                'judul' => 'Refund Ditolak',
                'pesan' => 'Pengajuan refund ditolak.',
                'ref_id' => $refund->order_id,
            ]);
        }

        $this->actingAs($admin, 'admin')
            ->get(route('admin.refunds.index'))
            ->assertOk()
            ->assertSee('Tinjau Ulang');

        $this->post(route('admin.refunds.reopen', $refund->id))
            ->assertRedirect()
            ->assertSessionHas('success', 'Refund dibuka kembali dan menunggu peninjauan admin.');

        $this->assertDatabaseHas('refunds', [
            'id' => $refund->id,
            'status' => 'diajukan',
            'catatan_admin' => $adminNote,
        ]);
        $this->assertDatabaseHas('complaints', [
            'id' => $refund->complaint_id,
            'status' => 'diproses',
            'tanggapan_admin' => null,
        ]);
        $this->assertSame(2, Notification::where('tipe', 'refund_ditinjau_ulang')->count());
        $this->assertSame(2, Notification::where('tipe', 'refund_ditolak')->where('is_read', true)->count());
    }

    public function test_refund_list_can_be_searched_filtered_and_paginated(): void
    {
        $admin = $this->createAdmin();
        $refunds = [];

        for ($i = 0; $i < 12; $i++) {
            $refunds[] = $this->createRefund('diajukan', 'diproses');
        }

        $this->actingAs($admin, 'admin')
            ->get(route('admin.refunds.index'))
            ->assertOk()
            ->assertSee('Menampilkan 1-10 dari 12 pengajuan')
            ->assertSee($refunds[11]->order->kode_order)
            ->assertDontSee($refunds[0]->order->kode_order);

        $this->get(route('admin.refunds.index', ['page' => 2]))
            ->assertOk()
            ->assertSee($refunds[0]->order->kode_order)
            ->assertDontSee($refunds[11]->order->kode_order);

        $this->get(route('admin.refunds.index', [
            'q' => $refunds[0]->order->kode_order,
            'status' => 'diajukan',
        ]))
            ->assertOk()
            ->assertSee($refunds[0]->order->kode_order)
            ->assertDontSee($refunds[1]->order->kode_order);
    }

    public function test_approving_refund_uses_and_saves_the_buyers_selected_destination(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $refund = $this->createRefund('diajukan', 'diproses');
        BankAccount::create([
            'user_id' => $refund->buyer_id,
            'nama_bank' => 'Bank Contoh',
            'nama_pemilik' => 'Buyer Bank',
            'nomor_rekening' => '1234567890',
            'nama_pemilik_dana' => 'Buyer DANA',
            'nomor_dana' => '081234567890',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.refunds.index'))
            ->assertOk()
            ->assertSee('Transfer Bank — Bank Contoh')
            ->assertSee('081234567890')
            ->assertSee('name="metode_transfer_balik"', false);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.refunds.approve', $refund->id), [
                'metode_transfer_balik' => 'dana',
                'bukti_transfer_balik' => UploadedFile::fake()->create('bukti-refund.png', 10, 'image/png'),
                'catatan_admin' => 'Refund telah dikirim.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success', 'Refund disetujui dan ditransfer.');

        $refund->refresh();
        $this->assertDatabaseHas('refunds', [
            'id' => $refund->id,
            'status' => 'ditransfer',
            'metode_transfer_balik' => 'dana',
            'bank_tujuan_balik' => 'DANA',
            'nomor_rekening_tujuan_balik' => '081234567890',
            'nama_pemilik_tujuan_balik' => 'Buyer DANA',
        ]);
        Storage::disk('public')->assertExists($refund->bukti_transfer_balik);
        $this->assertDatabaseHas('orders', [
            'id' => $refund->order_id,
            'escrow_status' => 'dana_dikembalikan',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $refund->buyer_id,
            'tipe' => 'refund_ditransfer',
            'ref_id' => $refund->order_id,
        ]);
    }

    public function test_refund_cannot_be_approved_without_a_complete_buyer_destination(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();
        $refund = $this->createRefund('diajukan', 'diproses');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.refunds.approve', $refund->id), [
                'metode_transfer_balik' => 'dana',
                'bukti_transfer_balik' => UploadedFile::fake()->create('bukti-refund.png', 10, 'image/png'),
            ])
            ->assertRedirect()
            ->assertSessionHas('error', 'Buyer belum melengkapi tujuan transfer yang dipilih di halaman Profil.');

        $this->assertDatabaseHas('refunds', [
            'id' => $refund->id,
            'status' => 'diajukan',
        ]);
        $this->assertDatabaseHas('orders', [
            'id' => $refund->order_id,
            'escrow_status' => 'dana_ditahan',
        ]);
        $this->assertSame([], Storage::disk('public')->allFiles('bukti-refund'));
    }

    private function createAdmin(): Admin
    {
        return Admin::create([
            'nama' => 'Refund Admin',
            'email' => 'refund-admin@example.test',
            'password' => Hash::make('password'),
        ]);
    }

    private function createRefund(string $refundStatus, string $complaintStatus): Refund
    {
        $unique = strtoupper(bin2hex(random_bytes(5)));
        $buyer = $this->createUser('refund-buyer-' . $unique . '@example.test');
        $seller = $this->createUser('refund-seller-' . $unique . '@example.test');
        $order = Order::create([
            'kode_order' => 'ORD-REFUND-' . $unique,
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'metode_pembayaran' => 'transfer',
            'metode_penyerahan' => 'kampus',
            'status_pesanan' => 'diproses',
            'status_pembayaran' => 'dibayar',
            'escrow_status' => 'dana_ditahan',
            'total_harga' => 25000,
        ]);
        $complaint = Complaint::create([
            'order_id' => $order->id,
            'pelapor_id' => $buyer->id,
            'deskripsi' => 'Barang yang diterima tidak sesuai.',
            'status' => $complaintStatus,
        ]);

        return Refund::create([
            'order_id' => $order->id,
            'buyer_id' => $buyer->id,
            'complaint_id' => $complaint->id,
            'nominal' => 25000,
            'alasan' => 'tidak_sesuai',
            'deskripsi_alasan' => 'Barang tidak sesuai.',
            'status' => $refundStatus,
        ]);
    }

    private function createUser(string $email): User
    {
        return User::create([
            'nama_lengkap' => 'Refund Test User',
            'email' => $email,
            'nomor_hp' => '08123456789',
            'password' => Hash::make('password'),
            'status_akun' => 'disetujui',
        ]);
    }
}
