<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\PlatformSetting;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_a_repeatable_catalog_with_at_least_ten_examples(): void
    {
        $this->seed(DatabaseSeeder::class);
        $initialDemoCount = Product::where('is_demo', true)->count();

        $this->seed(DatabaseSeeder::class);

        $this->assertGreaterThanOrEqual(10, $initialDemoCount);
        $this->assertSame($initialDemoCount, Product::where('is_demo', true)->count());
        $this->assertSame(7, Category::whereNull('parent_id')->count());
        $this->assertGreaterThanOrEqual(30, Category::whereNotNull('parent_id')->count());
        $this->assertSame(
            $initialDemoCount,
            Product::where('is_demo', true)->where('status', 'tersedia')->count()
        );
        $this->assertDatabaseCount('admins', 1);
    }

    public function test_demo_products_are_listed_but_cannot_be_purchased(): void
    {
        $this->seed(DemoCatalogSeeder::class);
        $product = Product::where('is_demo', true)->firstOrFail();
        $buyer = $this->createUser('buyer@example.test');
        $cart = Cart::create(['buyer_id' => $buyer->id]);
        PlatformSetting::create([
            'key' => 'incoming_bank_account_number',
            'value' => '1234567890',
        ]);

        $this->actingAs($buyer, 'web')
            ->post(route('cart.add', $product->id))
            ->assertRedirect()
            ->assertSessionHas('error', 'Produk contoh hanya untuk pratinjau dan tidak dapat dibeli.');

        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'qty' => 1,
        ]);

        $this->actingAs($buyer, 'web')
            ->from(route('checkout.index'))
            ->post(route('checkout.store'), [
                'metode_pembayaran' => 'transfer',
                'metode_penyerahan' => 'kampus',
            ])
            ->assertRedirect(route('checkout.index'))
            ->assertSessionHas('error', 'Produk contoh hanya untuk pratinjau dan tidak dapat dibeli.');

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(2, $product->fresh()->stok);
    }

    public function test_parent_category_filter_includes_its_subcategory_products(): void
    {
        $this->seed(DemoCatalogSeeder::class);
        $parent = Category::whereNull('parent_id')
            ->where('nama', 'Perlengkapan Kuliah')
            ->firstOrFail();

        $this->get(route('catalog.index', ['category_id' => $parent->id]))
            ->assertOk()
            ->assertSee('Buku Dasar Pemrograman')
            ->assertSee('Modul Matematika Teknik')
            ->assertSee('Kalkulator Ilmiah');
    }

    private function createUser(string $email): User
    {
        return User::create([
            'nama_lengkap' => 'Test Buyer',
            'email' => $email,
            'nomor_hp' => '08123456789',
            'password' => Hash::make('password'),
            'status_akun' => 'disetujui',
        ]);
    }
}
