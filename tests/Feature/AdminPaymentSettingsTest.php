<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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
            ->assertSee('Pengaturan Pembayaran')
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

    public function test_admin_can_upload_and_replace_the_seller_registration_qris(): void
    {
        Storage::fake('public');
        $pngContents = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGNgYAAAAAMAASsJTYQAAAAASUVORK5CYII=');

        $this->put(route('admin.payment-settings.update'), [
            'qris_image' => UploadedFile::fake()->createWithContent('qris.png', $pngContents),
        ])->assertRedirect(route('admin.payment-settings.edit'))
            ->assertSessionHas('success');

        $oldQrisPath = DB::table('platform_settings')
            ->where('key', 'qris_image_path')
            ->value('value');

        $this->assertNotEmpty($oldQrisPath);
        Storage::disk('public')->assertExists($oldQrisPath);

        $this->get(route('admin.payment-settings.edit'))
            ->assertOk()
            ->assertSee(Storage::url($oldQrisPath));

        $this->put(route('admin.payment-settings.update'), [
            'qris_image' => UploadedFile::fake()->createWithContent('replacement.png', $pngContents),
        ])->assertRedirect(route('admin.payment-settings.edit'))
            ->assertSessionHas('success');

        $newQrisPath = DB::table('platform_settings')
            ->where('key', 'qris_image_path')
            ->value('value');

        $this->assertNotSame($oldQrisPath, $newQrisPath);
        Storage::disk('public')->assertMissing($oldQrisPath);
        Storage::disk('public')->assertExists($newQrisPath);
    }

    public function test_admin_cannot_upload_a_non_image_as_qris(): void
    {
        Storage::fake('public');

        $this->put(route('admin.payment-settings.update'), [
            'qris_image' => UploadedFile::fake()->create('qris.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('qris_image');

        $this->assertDatabaseMissing('platform_settings', [
            'key' => 'qris_image_path',
        ]);
        Storage::disk('public')->assertDirectoryEmpty('payment-settings');
    }
}
