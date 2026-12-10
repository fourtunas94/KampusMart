<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CartNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_sees_cart_icon_in_navigation(): void
    {
        $user = User::create([
            'nama_lengkap' => 'Test Buyer',
            'email' => 'cart-buyer@example.test',
            'nomor_hp' => '08123456789',
            'password' => Hash::make('password'),
            'status_akun' => 'disetujui',
        ]);
        Notification::create([
            'user_id' => $user->id,
            'tipe' => 'pesanan_dibuat',
            'judul' => 'Pesanan Berhasil Dibuat',
            'pesan' => 'Pesanan menunggu konfirmasi.',
        ]);

        $this->actingAs($user, 'web')
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('id="mobile-menu-toggle"', false)
            ->assertSee('id="mobile-navigation"', false)
            ->assertSee('aria-label="Keranjang Belanja"', false)
            ->assertSee('aria-label="Notifikasi"', false)
            ->assertSee(route('notifications.index'), false)
            ->assertSee(route('cart.index'), false);
    }
}
