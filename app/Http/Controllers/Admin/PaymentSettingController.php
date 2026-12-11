<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentSettingController extends Controller
{
    public function edit()
    {
        $paymentDestinations = PlatformSetting::getPaymentDestinations();
        $qrisImage = PlatformSetting::getValue('qris_image_path');

        return view('admin.payment-settings.edit', compact('paymentDestinations', 'qrisImage'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'bank_name' => ['nullable', 'string', 'max:100', 'required_with:bank_account_name,bank_account_number'],
            'bank_account_name' => ['nullable', 'string', 'max:100', 'required_with:bank_name,bank_account_number'],
            'bank_account_number' => ['nullable', 'string', 'max:50', 'required_with:bank_name,bank_account_name'],
            'dana_account_name' => ['nullable', 'string', 'max:100', 'required_with:dana_number'],
            'dana_number' => ['nullable', 'string', 'max:30', 'required_with:dana_account_name'],
            'qris_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'bank_name.required_with' => 'Isi seluruh detail rekening bank atau kosongkan semuanya.',
            'bank_account_name.required_with' => 'Isi seluruh detail rekening bank atau kosongkan semuanya.',
            'bank_account_number.required_with' => 'Isi seluruh detail rekening bank atau kosongkan semuanya.',
            'dana_account_name.required_with' => 'Isi nama pemilik dan nomor DANA atau kosongkan keduanya.',
            'dana_number.required_with' => 'Isi nama pemilik dan nomor DANA atau kosongkan keduanya.',
            'qris_image.image' => 'File QRIS harus berupa gambar.',
            'qris_image.mimes' => 'Format gambar QRIS harus JPG, JPEG, atau PNG.',
            'qris_image.max' => 'Ukuran gambar QRIS maksimal 2 MB.',
        ]);

        $oldQrisImage = PlatformSetting::getValue('qris_image_path');
        $newQrisImage = null;

        if ($request->hasFile('qris_image')) {
            $newQrisImage = $request->file('qris_image')->store('payment-settings', 'public');

            if (! $newQrisImage) {
                return back()->withErrors(['qris_image' => 'Gambar QRIS gagal disimpan.'])->withInput();
            }
        }

        $settings = [
            'incoming_bank_name' => ['bank_name', 'Nama bank untuk pembayaran pembeli'],
            'incoming_bank_account_name' => ['bank_account_name', 'Nama pemilik rekening pembayaran pembeli'],
            'incoming_bank_account_number' => ['bank_account_number', 'Nomor rekening pembayaran pembeli'],
            'incoming_dana_account_name' => ['dana_account_name', 'Nama pemilik akun DANA pembayaran pembeli'],
            'incoming_dana_number' => ['dana_number', 'Nomor DANA pembayaran pembeli'],
        ];

        DB::transaction(function () use ($validated, $settings, $newQrisImage) {
            foreach ($settings as $key => [$field, $description]) {
                PlatformSetting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $validated[$field] ?? '',
                        'description' => $description,
                    ]
                );
            }

            if ($newQrisImage) {
                PlatformSetting::updateOrCreate(
                    ['key' => 'qris_image_path'],
                    [
                        'value' => $newQrisImage,
                        'description' => 'Gambar QRIS biaya pendaftaran seller',
                    ]
                );
            }
        });

        if (
            $newQrisImage
            && $oldQrisImage
            && $oldQrisImage !== $newQrisImage
            && str_starts_with($oldQrisImage, 'payment-settings/')
        ) {
            Storage::disk('public')->delete($oldQrisImage);
        }

        return redirect()->route('admin.payment-settings.edit')
            ->with('success', 'Pengaturan pembayaran berhasil diperbarui.');
    }
}
