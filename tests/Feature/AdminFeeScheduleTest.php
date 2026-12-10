<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\EscrowLedger;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminFeeScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_applies_same_fee_schedule_to_bank_transfer_and_dana_even_for_repeat_sellers(): void
    {
        $admin = Admin::create([
            'nama' => 'Fee Admin',
            'email' => 'fee-admin@example.test',
            'password' => Hash::make('password'),
        ]);
        $seller = $this->createUser('fee-seller@example.test');
        $buyer = $this->createUser('fee-buyer@example.test');

        Order::create([
            'kode_order' => 'ORD-VERIFIED-OLD',
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'metode_pembayaran' => 'transfer',
            'metode_penyerahan' => 'kampus',
            'status_pesanan' => 'diproses',
            'status_pembayaran' => 'dibayar',
            'escrow_status' => 'dana_ditahan',
            'total_harga' => 15000,
        ]);

        $orders = [
            $this->createPendingTransferOrder($buyer, $seller, 25000, 'dana', 'ORD-FEE-DANA', 2000),
            $this->createPendingTransferOrder($buyer, $seller, 100000, 'bank_transfer', 'ORD-FEE-BANK', 12000),
        ];

        $this->actingAs($admin, 'admin');

        foreach ($orders as [$order, $expectedFee]) {
            $this->post(route('admin.payments.confirm', $order->id))
                ->assertRedirect()
                ->assertSessionHas('success', 'Pembayaran diverifikasi. Dana ditahan admin.');

            $this->assertDatabaseHas('orders', [
                'id' => $order->id,
                'fee_platform' => $expectedFee,
                'nominal_ke_seller' => $order->total_harga - $expectedFee,
            ]);
            $this->assertDatabaseHas('escrow_ledgers', [
                'order_id' => $order->id,
                'tipe' => 'fee_platform',
                'nominal' => -$expectedFee,
            ]);
        }
    }

    private function createPendingTransferOrder(
        User $buyer,
        User $seller,
        int $total,
        string $channel,
        string $code,
        int $expectedFee
    ): array {
        $order = Order::create([
            'kode_order' => $code,
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'metode_pembayaran' => 'transfer',
            'metode_penyerahan' => 'kampus',
            'status_pesanan' => 'diproses',
            'status_pembayaran' => 'menunggu_verifikasi',
            'escrow_status' => 'belum_ada_dana',
            'total_harga' => $total,
        ]);

        Payment::create([
            'order_id' => $order->id,
            'metode' => 'transfer',
            'kanal_pembayaran' => $channel,
            'bukti_transfer' => 'bukti/' . $code . '.jpg',
            'status' => 'menunggu',
        ]);

        return [$order, $expectedFee];
    }

    private function createUser(string $email): User
    {
        return User::create([
            'nama_lengkap' => 'Fee Test User',
            'email' => $email,
            'nomor_hp' => '08123456789',
            'password' => Hash::make('password'),
            'status_akun' => 'disetujui',
        ]);
    }
}
