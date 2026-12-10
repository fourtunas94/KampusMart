<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OrderReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_buyer_can_review_a_completed_order_once(): void
    {
        [$buyer, $seller] = $this->createUsers();
        $order = Order::create([
            'kode_order' => 'ORD-REVIEW-001',
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'metode_pembayaran' => 'cod',
            'metode_penyerahan' => 'kampus',
            'status_pesanan' => 'selesai',
            'status_pembayaran' => 'dibayar',
            'escrow_status' => 'dana_dicairkan',
            'total_harga' => 10000,
        ]);

        $this->actingAs($buyer, 'web')
            ->post(route('orders.review', $order->id), [
                'rating' => 5,
                'komentar' => 'Transaksi berjalan lancar.',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('reviews', [
            'order_id' => $order->id,
            'reviewer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'rating' => 5,
            'komentar' => 'Transaksi berjalan lancar.',
        ]);
        $this->get(route('toko.show', $seller->id))
            ->assertOk()
            ->assertSee('5.0 rating');

        $this->post(route('orders.review', $order->id), [
            'rating' => 4,
        ])->assertSessionHas('error');

        $this->assertSame(1, Review::where('order_id', $order->id)->count());
    }

    public function test_review_is_rejected_before_order_is_received(): void
    {
        [$buyer, $seller] = $this->createUsers();
        $order = Order::create([
            'kode_order' => 'ORD-REVIEW-002',
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'metode_pembayaran' => 'transfer',
            'metode_penyerahan' => 'kampus',
            'status_pesanan' => 'dikirim',
            'status_pembayaran' => 'dibayar',
            'escrow_status' => 'dana_ditahan',
            'total_harga' => 10000,
        ]);

        $this->actingAs($buyer, 'web')
            ->post(route('orders.review', $order->id), [
                'rating' => 5,
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('reviews', ['order_id' => $order->id]);
    }

    private function createUsers(): array
    {
        return [
            $this->createUser('review-buyer@example.test'),
            $this->createUser('review-seller@example.test'),
        ];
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
