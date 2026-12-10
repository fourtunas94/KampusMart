<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BankAccount;
use App\Models\Order;
use App\Models\Payout;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPayoutDestinationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = Admin::create([
            'nama' => 'Test Admin',
            'email' => 'payout-admin@example.test',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($admin, 'admin');
    }

    public function test_admin_can_see_sellers_current_bank_for_existing_pending_payout(): void
    {
        [$seller, $payout] = $this->createPayout();

        BankAccount::create([
            'user_id' => $seller->id,
            'nama_bank' => 'BCA',
            'nama_pemilik' => 'Nama Seller',
            'nomor_rekening' => '1234567890',
            'nama_pemilik_dana' => 'Nama Seller DANA',
            'nomor_dana' => '081234567890',
        ]);

        $this->get(route('admin.payouts.index'))
            ->assertOk()
            ->assertSee('BCA')
            ->assertSee('1234567890')
            ->assertSee('Nama Seller')
            ->assertSee('081234567890')
            ->assertSee('Nama Seller DANA')
            ->assertSee('value="dana"', false)
            ->assertSee('Tandai Ditransfer');

        $this->assertDatabaseHas('payouts', [
            'id' => $payout->id,
            'nomor_rekening_tujuan' => null,
        ]);
    }

    private function createPayout(): array
    {
        $seller = User::create([
            'nama_lengkap' => 'Test Seller',
            'email' => 'payout-seller@example.test',
            'nomor_hp' => '08123456789',
            'password' => Hash::make('password'),
            'status_akun' => 'disetujui',
        ]);
        $buyer = User::create([
            'nama_lengkap' => 'Test Buyer',
            'email' => 'payout-buyer@example.test',
            'nomor_hp' => '08123456788',
            'password' => Hash::make('password'),
            'status_akun' => 'disetujui',
        ]);

        $order = Order::create([
            'kode_order' => 'ORD-PAYOUT-TEST',
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
            'metode_pembayaran' => 'transfer',
            'metode_penyerahan' => 'kampus',
            'status_pembayaran' => 'dibayar',
            'escrow_status' => 'dana_ditahan',
            'total_harga' => 10000,
            'nominal_ke_seller' => 10000,
        ]);

        $payout = Payout::create([
            'order_id' => $order->id,
            'seller_id' => $seller->id,
            'nominal' => 10000,
            'status' => 'pending',
        ]);

        return [$seller, $payout];
    }
}
