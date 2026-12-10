<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPaymentSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = Admin::create([
            'nama' => 'Test Admin',
            'email' => 'payment-admin@example.test',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($admin, 'admin');
    }

    public function test_admin_can_save_and_view_buyer_payment_destinations(): void
    {
        $this->put(route('admin.payment-settings.update'), [
            'bank_name' => 'BCA',
            'bank_account_name' => 'KampusMart',
            'bank_account_number' => '1234567890',
            'dana_account_name' => 'KampusMart',
            'dana_number' => '081234567890',
        ])->assertRedirect(route('admin.payment-settings.edit'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('platform_settings', [
            'key' => 'incoming_bank_account_number',
            'value' => '1234567890',
        ]);
        $this->assertDatabaseHas('platform_settings', [
            'key' => 'incoming_dana_number',
            'value' => '081234567890',
        ]);

        $this->get(route('admin.payment-settings.edit'))
            ->assertOk()
            ->assertSee('Tujuan Pembayaran Pembeli')
            ->assertSee('1234567890')
            ->assertSee('081234567890');
    }

    public function test_admin_must_complete_each_payment_destination_group(): void
    {
        $this->put(route('admin.payment-settings.update'), [
            'bank_name' => 'BCA',
            'bank_account_name' => '',
            'bank_account_number' => '',
            'dana_account_name' => '',
            'dana_number' => '',
        ])->assertSessionHasErrors(['bank_account_name', 'bank_account_number']);

        $this->assertDatabaseMissing('platform_settings', [
            'key' => 'incoming_bank_account_number',
        ]);
    }
}
