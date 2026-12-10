<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CodMeetingPointTest extends TestCase
{
    use RefreshDatabase;

    public function test_cod_checkout_saves_the_buyer_selected_meeting_point(): void
    {
        [$buyer, $seller, $product] = $this->createCheckoutFixture();
        $this->createVerifiedTransfer($buyer, $seller);

        $this->actingAs($buyer, 'web')
            ->post(route('checkout.store'), [
                'metode_pembayaran' => 'cod',
                'metode_penyerahan' => 'kampus',
                'lokasi_penyerahan' => 'Parkiran Gedung U USU',
                'latitude_penyerahan' => '3.5613218',
                'longitude_penyerahan' => '98.6568033',
            ])
            ->assertRedirect(route('orders.buyer'));

        $this->assertDatabaseHas('orders', [
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'metode_pembayaran' => 'cod',
            'metode_penyerahan' => 'kampus',
            'lokasi_penyerahan' => 'Parkiran Gedung U USU',
            'latitude_penyerahan' => '3.5613218',
            'longitude_penyerahan' => '98.6568033',
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stok' => 1,
        ]);
    }

    public function test_cod_checkout_rejects_external_delivery(): void
    {
        $buyer = $this->createUser('buyer@example.test');

        $this->actingAs($buyer, 'web')
            ->from(route('checkout.index'))
            ->post(route('checkout.store'), [
                'metode_pembayaran' => 'cod',
                'metode_penyerahan' => 'pengiriman',
            ])
            ->assertRedirect(route('checkout.index'))
            ->assertSessionHasErrors('metode_penyerahan');
    }

    public function test_cod_checkout_rejects_a_meeting_point_outside_the_campus_area(): void
    {
        $buyer = $this->createUser('buyer@example.test');

        $this->actingAs($buyer, 'web')
            ->from(route('checkout.index'))
            ->post(route('checkout.store'), [
                'metode_pembayaran' => 'cod',
                'metode_penyerahan' => 'kampus',
                'lokasi_penyerahan' => 'Tempat lain',
                'latitude_penyerahan' => '3.6000000',
                'longitude_penyerahan' => '98.7000000',
            ])
            ->assertRedirect(route('checkout.index'))
            ->assertSessionHasErrors([
                'latitude_penyerahan',
                'longitude_penyerahan',
            ]);
    }

    public function test_checkout_displays_the_meeting_map_and_location_suggestions(): void
    {
        [$buyer] = $this->createCheckoutFixture();

        $this->actingAs($buyer, 'web')
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('meeting-point-map', false)
            ->assertSee('Gedung U')
            ->assertSee('Gerbang 3')
            ->assertSee('Parkiran');
    }

    private function createCheckoutFixture(): array
    {
        $buyer = $this->createUser('buyer@example.test');
        $seller = $this->createUser('seller@example.test');
        $category = Category::create(['nama' => 'Perlengkapan']);
        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'nama_produk' => 'Produk Uji COD',
            'deskripsi' => 'Produk untuk menguji titik temu COD.',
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

        return [$buyer, $seller, $product];
    }

    private function createVerifiedTransfer(User $buyer, User $seller): void
    {
        Order::create([
            'kode_order' => 'ORD-VERIFIED',
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'metode_pembayaran' => 'transfer',
            'metode_penyerahan' => 'kampus',
            'status_pembayaran' => 'dibayar',
            'escrow_status' => 'dana_ditahan',
            'total_harga' => 10000,
        ]);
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
