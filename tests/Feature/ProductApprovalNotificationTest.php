<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Notification;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductApprovalNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_product_submission_notifies_admins(): void
    {
        $admin = Admin::create([
            'nama' => 'Test Admin',
            'email' => 'product-admin@example.test',
            'password' => Hash::make('password'),
        ]);
        $seller = User::create([
            'nama_lengkap' => 'Test Seller',
            'email' => 'product-seller@example.test',
            'nomor_hp' => '08123456789',
            'password' => Hash::make('password'),
            'status_akun' => 'disetujui',
            'has_paid_registration_fee' => true,
        ]);
        $parent = Category::create(['nama' => 'Pakaian']);
        $category = Category::create([
            'nama' => 'Aksesoris',
            'parent_id' => $parent->id,
        ]);
        Storage::fake('public');

        $this->actingAs($seller, 'web')
            ->post(route('seller.products.store'), [
                'nama_produk' => 'Topi Uji',
                'deskripsi' => 'Produk untuk menguji notifikasi admin.',
                'category_id' => $category->id,
                'kondisi' => 'baru',
                'harga_awal' => 25000,
                'stok' => 1,
                'metode_penyerahan' => 'keduanya',
                'foto_utama' => UploadedFile::fake()->createWithContent(
                    'produk.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jXioAAAAASUVORK5CYII=')
                ),
            ])
            ->assertRedirect(route('seller.products.index'));

        $product = Product::where('nama_produk', 'Topi Uji')->firstOrFail();
        $this->assertDatabaseHas('notifications', [
            'admin_id' => $admin->id,
            'tipe' => 'produk_menunggu_persetujuan',
            'ref_id' => $product->id,
            'is_read' => false,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $seller->id,
            'tipe' => 'produk_diajukan',
            'ref_id' => $product->id,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'status' => 'menunggu_persetujuan',
        ]);
    }
}
