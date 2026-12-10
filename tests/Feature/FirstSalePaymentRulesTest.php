<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class FirstSalePaymentRulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_a_verified_transfer_order_qualifies_a_seller_for_cod(): void
    {
        $seller = $this->createUser('seller@example.test');
        $buyer = $this->createUser('buyer@example.test');

        $codOrder = $this->createOrder($seller, $buyer, 'cod', 'dibayar', 'dana_ditahan');
        $this->assertFalse(Order::hasVerifiedTransferForSeller($seller->id));

        $refundedTransfer = $this->createOrder($seller, $buyer, 'transfer', 'dibayar', 'dana_dikembalikan');
        $this->assertTrue(Order::hasVerifiedTransferForSeller($seller->id));

        $sellerWithoutHistory = $this->createUser('seller-no-history@example.test');
        $unverifiedTransfer = $this->createOrder($sellerWithoutHistory, $buyer, 'transfer', 'menunggu_verifikasi', 'belum_ada_dana');
        $this->assertFalse(Order::hasVerifiedTransferForSeller($sellerWithoutHistory->id));

        $verifiedTransfer = $this->createOrder($sellerWithoutHistory, $buyer, 'transfer', 'dibayar', 'dana_ditahan');
        $this->assertTrue(Order::hasVerifiedTransferForSeller($sellerWithoutHistory->id));
        $this->assertFalse(Order::hasVerifiedTransferForSeller($sellerWithoutHistory->id, $verifiedTransfer->id));

        $this->assertDatabaseHas('orders', ['id' => $codOrder->id]);
        $this->assertDatabaseHas('orders', ['id' => $refundedTransfer->id]);
        $this->assertDatabaseHas('orders', ['id' => $unverifiedTransfer->id]);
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

    private function createOrder(
        User $seller,
        User $buyer,
        string $method,
        string $paymentStatus,
        string $escrowStatus
    ): Order {
        return Order::create([
            'kode_order' => 'ORD-' . strtoupper(bin2hex(random_bytes(4))),
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'metode_pembayaran' => $method,
            'metode_penyerahan' => 'kampus',
            'status_pembayaran' => $paymentStatus,
            'escrow_status' => $escrowStatus,
            'total_harga' => 10000,
        ]);
    }
}
