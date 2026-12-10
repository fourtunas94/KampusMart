<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentSettingController extends Controller
{
    public function edit()
    {
        $paymentDestinations = PlatformSetting::getPaymentDestinations();

        return view('admin.payment-settings.edit', compact('paymentDestinations'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'bank_name' => ['nullable', 'string', 'max:100', 'required_with:bank_account_name,bank_account_number'],
            'bank_account_name' => ['nullable', 'string', 'max:100', 'required_with:bank_name,bank_account_number'],
            'bank_account_number' => ['nullable', 'string', 'max:50', 'required_with:bank_name,bank_account_name'],
            'dana_account_name' => ['nullable', 'string', 'max:100', 'required_with:dana_number'],
            'dana_number' => ['nullable', 'string', 'max:30', 'required_with:dana_account_name'],
        ], [
            'bank_name.required_with' => 'Isi seluruh detail rekening bank atau kosongkan semuanya.',
            'bank_account_name.required_with' => 'Isi seluruh detail rekening bank atau kosongkan semuanya.',
            'bank_account_number.required_with' => 'Isi seluruh detail rekening bank atau kosongkan semuanya.',
            'dana_account_name.required_with' => 'Isi nama pemilik dan nomor DANA atau kosongkan keduanya.',
            'dana_number.required_with' => 'Isi nama pemilik dan nomor DANA atau kosongkan keduanya.',
        ]);

        $settings = [
            'incoming_bank_name' => ['bank_name', 'Nama bank untuk pembayaran pembeli'],
            'incoming_bank_account_name' => ['bank_account_name', 'Nama pemilik rekening pembayaran pembeli'],
            'incoming_bank_account_number' => ['bank_account_number', 'Nomor rekening pembayaran pembeli'],
            'incoming_dana_account_name' => ['dana_account_name', 'Nama pemilik akun DANA pembayaran pembeli'],
            'incoming_dana_number' => ['dana_number', 'Nomor DANA pembayaran pembeli'],
        ];

        DB::transaction(function () use ($validated, $settings) {
            foreach ($settings as $key => [$field, $description]) {
                PlatformSetting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $validated[$field] ?? '',
                        'description' => $description,
                    ]
                );
            }
        });

        return redirect()->route('admin.payment-settings.edit')
            ->with('success', 'Tujuan pembayaran berhasil diperbarui.');
    }
}
