<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Payout;
use App\Models\Product;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_deadline_starts_when_seller_accepts_transfer_order(): void
    {
        [$buyer, $seller] = $this->createUsers();
        $order = $this->createOrder($buyer, $seller, [
            'status_pesanan' => 'menunggu_konfirmasi_penjual',
            'batas_bayar' => null,
        ]);

        $this->actingAs($seller, 'web')
            ->post(route('orders.accept', $order->id))
            ->assertSessionHas('success');

        $acceptedOrder = Order::findOrFail($order->id);
        $this->assertSame('diproses', $acceptedOrder->status_pesanan);
        $this->assertTrue($acceptedOrder->batas_bayar->isFuture());
        $this->assertTrue($acceptedOrder->batas_bayar->diffInHours(now()) <= 24);
    }

    public function test_unpaid_order_expires_and_restores_reserved_stock(): void
    {
        [$buyer, $seller] = $this->createUsers();
        $category = Category::create(['nama' => 'Perlengkapan']);
        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'nama_produk' => 'Produk Uji',
            'deskripsi' => 'Produk untuk menguji pengembalian stok.',
            'kondisi' => 'baru',
            'harga_awal' => 10000,
            'stok' => 0,
            'metode_penyerahan' => 'keduanya',
            'status' => 'dipesan',
        ]);
        $order = $this->createOrder($buyer, $seller, [
            'status_pesanan' => 'diproses',
            'status_pembayaran' => 'belum_bayar',
            'batas_bayar' => now()->subMinute(),
        ]);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'qty' => 1,
            'harga_awal' => 10000,
            'harga_transaksi' => 10000,
        ]);

        $this->artisan('orders:maintain-lifecycle')->assertSuccessful();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_pesanan' => 'kedaluwarsa',
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stok' => 1,
            'status' => 'tersedia',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $buyer->id,
            'tipe' => 'pesanan_kedaluwarsa',
            'ref_id' => $order->id,
        ]);
    }

    public function test_transfer_order_is_completed_once_after_buyer_deadline(): void
    {
        [$buyer, $seller] = $this->createUsers();
        $order = $this->createOrder($buyer, $seller, [
            'status_pesanan' => 'dikirim',
            'status_pembayaran' => 'dibayar',
            'escrow_status' => 'dana_ditahan',
            'nominal_ke_seller' => 9000,
            'auto_complete_at' => now()->subMinute(),
        ]);

        $this->artisan('orders:maintain-lifecycle')->assertSuccessful();
        $this->artisan('orders:maintain-lifecycle')->assertSuccessful();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_pesanan' => 'diterima',
        ]);
        $this->assertDatabaseHas('payouts', [
            'order_id' => $order->id,
            'seller_id' => $seller->id,
            'nominal' => 9000,
            'status' => 'pending',
        ]);
        $this->assertSame(1, Payout::where('order_id', $order->id)->count());
        $this->assertDatabaseHas('notifications', [
            'user_id' => $buyer->id,
            'tipe' => 'pesanan_diterima_otomatis',
            'ref_id' => $order->id,
        ]);
    }

    public function test_shipped_delivery_order_waits_for_admin_confirmation(): void
    {
        [$buyer, $seller] = $this->createUsers();
        $admin = Admin::create([
            'nama' => 'Test Admin',
            'email' => 'shipment-admin@example.test',
            'password' => Hash::make('password'),
        ]);
        $order = $this->createOrder($buyer, $seller, [
            'status_pesanan' => 'diproses',
            'status_pembayaran' => 'dibayar',
            'escrow_status' => 'dana_ditahan',
            'metode_penyerahan' => 'pengiriman',
        ]);
        Storage::fake('public');

        $this->actingAs($seller, 'web')
            ->post(route('orders.ship', $order->id), [
                'bukti_kirim_seller' => UploadedFile::fake()->createWithContent(
                    'bukti-kirim.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a0uUAAAAASUVORK5CYII=')
                ),
            ])
            ->assertSessionHas('success');

        $shippedOrder = Order::findOrFail($order->id);
        $this->assertSame('dikirim', $shippedOrder->status_pesanan);
        $this->assertNull($shippedOrder->auto_complete_at);
        $this->assertNull($shippedOrder->delivery_confirmed_at);

        $this->artisan('orders:maintain-lifecycle')->assertSuccessful();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_pesanan' => 'dikirim',
            'auto_complete_at' => null,
        ]);
        $this->assertDatabaseHas('notifications', [
            'admin_id' => $admin->id,
            'tipe' => 'pengiriman_menunggu_konfirmasi',
            'ref_id' => $order->id,
        ]);
        $this->actingAs($admin, 'admin')
            ->get(route('admin.transactions.index'))
            ->assertOk()
            ->assertSee('Konfirmasi Barang Sampai');
    }

    public function test_admin_confirmation_starts_24_hour_buyer_response_period(): void
    {
        [$buyer, $seller] = $this->createUsers();
        $admin = Admin::create([
            'nama' => 'Test Admin',
            'email' => 'delivery-admin@example.test',
            'password' => Hash::make('password'),
        ]);
        $order = $this->createOrder($buyer, $seller, [
            'status_pesanan' => 'dikirim',
            'status_pembayaran' => 'dibayar',
            'escrow_status' => 'dana_ditahan',
            'metode_penyerahan' => 'pengiriman',
        ]);
        $confirmedAt = now();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.transactions.index'))
            ->assertOk()
            ->assertSee('Konfirmasi Barang Sampai');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.orders.confirm-delivery', $order->id))
            ->assertSessionHas('success');

        $confirmedOrder = Order::findOrFail($order->id);
        $this->assertSame($admin->id, $confirmedOrder->delivery_confirmed_by);
        $this->assertNotNull($confirmedOrder->delivery_confirmed_at);
        $this->assertEqualsWithDelta(
            86400,
            $confirmedAt->diffInSeconds($confirmedOrder->auto_complete_at),
            2
        );
        $this->assertDatabaseHas('notifications', [
            'user_id' => $buyer->id,
            'tipe' => 'barang_sampai_dikonfirmasi_admin',
            'ref_id' => $order->id,
        ]);
        $this->get(route('admin.transactions.index'))
            ->assertOk()
            ->assertSee('Barang sampai dikonfirmasi admin');
    }

    public function test_scheduler_does_not_auto_complete_order_with_active_refund(): void
    {
        [$buyer, $seller] = $this->createUsers();
        $order = $this->createOrder($buyer, $seller, [
            'status_pesanan' => 'dikirim',
            'status_pembayaran' => 'dibayar',
            'escrow_status' => 'dana_ditahan',
            'auto_complete_at' => now()->subMinute(),
        ]);
        Refund::create([
            'order_id' => $order->id,
            'buyer_id' => $buyer->id,
            'nominal' => 10000,
            'alasan' => 'rusak',
            'status' => 'diajukan',
        ]);

        $this->artisan('orders:maintain-lifecycle')->assertSuccessful();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_pesanan' => 'dikirim',
        ]);
        $this->assertDatabaseMissing('payouts', ['order_id' => $order->id]);
    }

    public function test_buyer_cannot_upload_transfer_proof_after_deadline(): void
    {
        [$buyer, $seller] = $this->createUsers();
        $order = $this->createOrder($buyer, $seller, [
            'status_pesanan' => 'diproses',
            'status_pembayaran' => 'belum_bayar',
            'batas_bayar' => now()->subMinute(),
        ]);
        Payment::create([
            'order_id' => $order->id,
            'metode' => 'transfer',
        ]);
        Storage::fake('public');

        $this->actingAs($buyer, 'web')
            ->post(route('payments.upload', $order->id), [
                'bukti_transfer' => UploadedFile::fake()->createWithContent(
                    'bukti.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a0uUAAAAASUVORK5CYII=')
                ),
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_pembayaran' => 'belum_bayar',
        ]);
        $this->assertSame([], Storage::disk('public')->allFiles('bukti_transfer'));
    }

    public function test_buyer_confirmation_uses_shared_payout_completion_flow(): void
    {
        [$buyer, $seller] = $this->createUsers();
        $order = $this->createOrder($buyer, $seller, [
            'status_pesanan' => 'dikirim',
            'status_pembayaran' => 'dibayar',
            'escrow_status' => 'dana_ditahan',
            'nominal_ke_seller' => 9000,
            'auto_complete_at' => now()->addDay(),
        ]);
        Storage::fake('public');

        $this->actingAs($buyer, 'web')
            ->post(route('orders.confirm', $order->id), [
                'bukti_terima_buyer' => UploadedFile::fake()->createWithContent(
                    'bukti.png',
                    base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a0uUAAAAASUVORK5CYII=')
                ),
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status_pesanan' => 'diterima',
            'auto_complete_at' => null,
        ]);
        $this->assertDatabaseHas('payouts', [
            'order_id' => $order->id,
            'status' => 'pending',
        ]);
    }

    private function createUsers(): array
    {
        $buyer = $this->createUser('buyer-lifecycle@example.test');
        $seller = $this->createUser('seller-lifecycle@example.test');

        return [$buyer, $seller];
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

    private function createOrder(User $buyer, User $seller, array $attributes = []): Order
    {
        return Order::create(array_merge([
            'kode_order' => 'ORD-'.strtoupper(substr(md5($buyer->email.$seller->email.microtime()), 0, 8)),
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'metode_pembayaran' => 'transfer',
            'metode_penyerahan' => 'kampus',
            'status_pesanan' => 'diproses',
            'status_pembayaran' => 'belum_bayar',
            'total_harga' => 10000,
        ], $attributes));
    }
}
