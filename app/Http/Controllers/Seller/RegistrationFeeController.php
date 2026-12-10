<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationFeeController extends Controller
{
    /**
     * Halaman instruksi bayar Rp5.000 (tampilkan QRIS statis).
     */
    public function show()
    {
        $user = Auth::guard('web')->user();

        // Polmed atau sudah bayar → tidak perlu ke sini
        if ($user->isPolmed() || $user->has_paid_registration_fee) {
            return redirect()->route('seller.products.index');
        }

        $nominal = (int) PlatformSetting::getValue(
            'registration_fee_non_polmed',
            $user->registration_fee_amount ?? 5000
        );

        $qrisImage = PlatformSetting::getValue('qris_image_path');

        return view('seller.registration-fee.show', compact('nominal', 'qrisImage'));
    }

    /**
     * Buyer upload bukti transfer Rp5.000.
     * Bukti akan diverifikasi admin.
     */
    public function pay(Request $request)
    {
        $user = Auth::guard('web')->user();

        if ($user->isPolmed() || $user->has_paid_registration_fee) {
            return redirect()->route('seller.products.index');
        }

        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'bukti_bayar.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti_bayar.image'    => 'File harus berupa gambar.',
            'bukti_bayar.mimes'    => 'Format harus JPG, JPEG, atau PNG.',
            'bukti_bayar.max'      => 'Ukuran maksimal 2 MB.',
        ]);

        $path = $request->file('bukti_bayar')->store('registration-fee-proof', 'public');

        $user->update([
            'registration_fee_proof' => $path,
            // has_paid_registration_fee masih false — menunggu verifikasi admin
        ]);

        return redirect()
            ->route('seller.registration-fee.show')
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin (maks 1x24 jam).');
    }
}