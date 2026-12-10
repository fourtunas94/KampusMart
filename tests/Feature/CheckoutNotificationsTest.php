<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Order;
use App\Models\PlatformSetting;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CheckoutNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_notifies_buyer_and_seller_for_the_new_order(): void
    {
        $buyer = $this->createUser('buyer@example.test');
        $seller = $this->createUser('seller@example.test');
        $category = Category::create(['nama' => 'Perlengkapan']);
        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'nama_produk' => 'Produk Uji',
            'deskripsi' => 'Produk untuk menguji notifikasi checkout.',
            'kondisi' => 'baru',
            'harga_awal' => 10000,
            'stok' => 2,
            'metode_penyerahan' => 'keduanya',
            'status' => 'tersedia',
        ]);
        $cart = Cart::create(['buyer_id' => $buyer->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'qty' => 1,
        ]);
        PlatformSetting::create([
            'key' => 'incoming_bank_account_number',
            'value' => '1234567890',
        ]);

        $this->actingAs($buyer, 'web')
            ->post(route('checkout.store'), [
                'metode_pembayaran' => 'transfer',
                'metode_penyerahan' => 'kampus',
            ])
            ->assertRedirect(route('orders.buyer'));

        $order = Order::firstOrFail();
        $this->assertDatabaseHas('notifications', [
            'user_id' => $buyer->id,
            'tipe' => 'pesanan_dibuat',
            'ref_id' => $order->id,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $seller->id,
            'tipe' => 'pesanan_baru',
            'ref_id' => $order->id,
        ]);
        $this->assertNull($order->batas_bayar);
    }

    private function createUser(string $email): User
    {
        return User::create([
            'nama_lengkap' => 'Test User',
            'email' => $email,
            'nomor_hp' => '08123456789',
            'password' => Hash::make('password'),
            'status_akun' => 'disetujui',
        ]);
    }
}
