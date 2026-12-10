<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SellerPayoutProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_can_save_dana_as_a_payout_destination_without_a_bank_account(): void
    {
        $seller = User::create([
            'nama_lengkap' => 'Test Seller',
            'email' => 'dana-seller@example.test',
            'nomor_hp' => '08123456789',
            'password' => Hash::make('password'),
            'status_akun' => 'disetujui',
        ]);

        $this->actingAs($seller, 'web')
            ->post(route('profile.bank'), [
                'nama_bank' => '',
                'nama_pemilik' => '',
                'nomor_rekening' => '',
                'nama_pemilik_dana' => 'Test Seller',
                'nomor_dana' => '081234567890',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bank_accounts', [
            'user_id' => $seller->id,
            'nomor_rekening' => '',
            'nama_pemilik_dana' => 'Test Seller',
            'nomor_dana' => '081234567890',
        ]);
    }
}
