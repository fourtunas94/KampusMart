<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::guard('web')->user();
        $bank = $user->bankAccount;
        return view('profile.show', compact('user', 'bank'));
    }

    public function update(Request $request)
    {
        $user = Auth::guard('web')->user();

        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'nomor_hp'     => 'required|string|max:20',
            'foto_profil'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $data['foto_profil'] = $request->file('foto_profil')->store('foto-profil', 'public');
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required|string',
            'password_baru' => 'required|string|min:6|confirmed',
        ], [
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = Auth::guard('web')->user();

        if (! Hash::check($request->password_lama, $user->password)) {
            return back()->with('error', 'Password lama salah.');
        }

        $user->update(['password' => Hash::make($request->password_baru)]);

        return back()->with('success', 'Password berhasil diubah.');
    }

    public function updateBank(Request $request)
    {
        $user = Auth::guard('web')->user();

        $data = $request->validate([
            'nama_bank' => 'nullable|string|max:50|required_with:nama_pemilik,nomor_rekening',
            'nama_pemilik' => 'nullable|string|max:100|required_with:nama_bank,nomor_rekening',
            'nomor_rekening' => 'nullable|string|max:30|required_with:nama_bank,nama_pemilik',
            'nama_pemilik_dana' => 'nullable|string|max:100|required_with:nomor_dana',
            'nomor_dana' => 'nullable|string|max:30|required_with:nama_pemilik_dana',
        ]);

        $hasBankAccount = !empty($data['nama_bank']) &&
            !empty($data['nama_pemilik']) &&
            !empty($data['nomor_rekening']);
        $hasDanaAccount = !empty($data['nama_pemilik_dana']) &&
            !empty($data['nomor_dana']);

        if (!$hasBankAccount && !$hasDanaAccount) {
            return back()->withInput()->withErrors([
                'nomor_rekening' => 'Lengkapi rekening bank atau nomor DANA agar admin dapat mencairkan dana.',
            ]);
        }

        $data['nama_bank'] = $data['nama_bank'] ?? '';
        $data['nama_pemilik'] = $data['nama_pemilik'] ?? '';
        $data['nomor_rekening'] = $data['nomor_rekening'] ?? '';

        BankAccount::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        return back()->with('success', 'Rekening bank disimpan.');
    }
}