<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Notification;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminNotificationCenterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_notifications_from_the_bell_and_mark_them_read(): void
    {
        $admin = Admin::create([
            'nama' => 'Admin One',
            'email' => 'admin-one@example.test',
            'password' => Hash::make('password'),
        ]);
        $secondAdmin = Admin::create([
            'nama' => 'Admin Two',
            'email' => 'admin-two@example.test',
            'password' => Hash::make('password'),
        ]);

        Notification::notifyAdmins(
            'produk_menunggu_persetujuan',
            'Produk Menunggu Persetujuan',
            'Produk baru perlu ditinjau.',
            123
        );

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.notifications.index'))
            ->assertSee('aria-label="Notifikasi Admin"', false)
            ->assertDontSee('Notifikasi Terbaru')
            ->assertDontSee('Produk Menunggu Persetujuan')
            ->assertSee('id="admin-sidebar-toggle"', false)
            ->assertSee('Pesanan Terbaru')
            ->assertSee('Belum ada pesanan.')
            ->assertDontSee('Buku Kalkulus Teknik');

        $notification = Notification::where('admin_id', $admin->id)->firstOrFail();
        $this->post(route('admin.notifications.read', $notification->id))
            ->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'is_read' => true,
        ]);
        $this->assertDatabaseHas('notifications', [
            'admin_id' => $secondAdmin->id,
            'is_read' => false,
        ]);
    }

    public function test_admin_dashboard_shows_real_recent_orders(): void
    {
        $admin = Admin::create([
            'nama' => 'Admin One',
            'email' => 'admin-one@example.test',
            'password' => Hash::make('password'),
        ]);
        $buyer = User::create([
            'nama_lengkap' => 'Buyer Example',
            'nim' => '1111111111',
            'program_studi' => 'Teknik Informatika',
            'email' => 'buyer@example.test',
            'nomor_hp' => '081111111111',
            'password' => Hash::make('password'),
            'foto_ktm' => 'ktm/buyer.jpg',
            'status_akun' => 'disetujui',
        ]);
        $seller = User::create([
            'nama_lengkap' => 'Seller Example',
            'nim' => '2222222222',
            'program_studi' => 'Teknik Mesin',
            'email' => 'seller@example.test',
            'nomor_hp' => '082222222222',
            'password' => Hash::make('password'),
            'foto_ktm' => 'ktm/seller.jpg',
            'status_akun' => 'disetujui',
        ]);
        Order::create([
            'kode_order' => 'ORD-DASH-001',
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'metode_pembayaran' => 'transfer',
            'metode_penyerahan' => 'kampus',
            'status_pesanan' => 'diproses',
            'status_pembayaran' => 'belum_bayar',
            'total_harga' => 25000,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('ORD-DASH-001')
            ->assertSee('Buyer Example')
            ->assertSee('Seller Example')
            ->assertSee('Rp 25.000');
    }
}
