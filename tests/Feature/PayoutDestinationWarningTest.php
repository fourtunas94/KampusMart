<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PayoutDestinationWarningTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_is_prompted_to_add_a_payout_destination_before_posting(): void
    {
        $seller = $this->createUser('seller@example.test', true);

        $this->actingAs($seller, 'web')
            ->get(route('seller.products.create'))
            ->assertOk()
            ->assertSee('Lengkapi tujuan pencairan dana')
            ->assertSee(route('profile.show'));

        BankAccount::create([
            'user_id' => $seller->id,
            'nama_bank' => 'Bank Uji',
            'nama_pemilik' => 'Test Seller',
            'nomor_rekening' => '1234567890',
        ]);

        $this->actingAs($seller->fresh(), 'web')
            ->get(route('seller.products.create'))
            ->assertOk()
            ->assertDontSee('Lengkapi tujuan pencairan dana');
    }

    public function test_buyer_is_prompted_to_add_a_refund_destination_at_checkout(): void
    {
        $buyer = $this->createUser('buyer@example.test');
        $seller = $this->createUser('seller@example.test', true);
        $category = Category::create(['nama' => 'Perlengkapan']);
        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'nama_produk' => 'Produk Uji',
            'deskripsi' => 'Produk untuk menguji peringatan checkout.',
            'kondisi' => 'baru',
            'harga_awal' => 10000,
            'stok' => 1,
            'metode_penyerahan' => 'keduanya',
            'status' => 'tersedia',
        ]);
        $cart = Cart::create(['buyer_id' => $buyer->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'qty' => 1,
        ]);

        $this->actingAs($buyer, 'web')
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Lengkapi tujuan pengembalian dana')
            ->assertSee(route('profile.show'));

        BankAccount::create([
            'user_id' => $buyer->id,
            'nama_bank' => '',
            'nama_pemilik' => '',
            'nomor_rekening' => '',
            'nama_pemilik_dana' => 'Test Buyer',
            'nomor_dana' => '08123456789',
        ]);

        $this->actingAs($buyer->fresh(), 'web')
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertDontSee('Lengkapi tujuan pengembalian dana');
    }

    private function createUser(string $email, bool $seller = false): User
    {
        return User::create([
            'nama_lengkap' => 'Test User',
            'email' => $email,
            'nomor_hp' => '08123456789',
            'password' => Hash::make('password'),
            'status_akun' => 'disetujui',
            'has_paid_registration_fee' => $seller,
        ]);
    }
}
