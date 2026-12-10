<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;

class UserVerificationController extends Controller
{
    // Daftar akun (Polmed menunggu verifikasi di atas)
    public function index()
    {
        // Ganti FIELD(...) → CASE WHEN (kompatibel MySQL & SQLite)
        $users = User::orderByRaw("
                CASE status_akun
                    WHEN 'menunggu_verifikasi' THEN 1
                    WHEN 'disetujui' THEN 2
                    WHEN 'ditolak' THEN 3
                    WHEN 'ditangguhkan' THEN 4
                    ELSE 5
                END
            ")
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    // Setujui akun
    public function approve($id)
    {
        $user = User::findOrFail($id);

        $data = [
            'status_akun' => 'disetujui',
            'alasan_penolakan' => null,
        ];

        // Kalau Polmed → tandai terverifikasi
        if ($user->jenis_pengguna === 'polmed') {
            $data['is_polmed'] = true;
            $data['polmed_verified_at'] = now();
        }

        $user->update($data);

        Notification::create([
            'user_id' => $user->id,
            'tipe'    => 'akun_disetujui',
            'judul'   => 'Akun Disetujui',
            'pesan'   => 'Selamat! Akun Anda telah disetujui. Anda sekarang dapat login.',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun ' . $user->nama_lengkap . ' berhasil disetujui.');
    }

    // Tolak akun
    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string'
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'status_akun' => 'ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
            'is_polmed' => false,
            'polmed_verified_at' => null,
        ]);

        Notification::create([
            'user_id' => $user->id,
            'tipe'    => 'akun_ditolak',
            'judul'   => 'Pendaftaran Ditolak',
            'pesan'   => 'Pendaftaran Anda ditolak. Alasan: ' . $request->alasan_penolakan,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pendaftaran ' . $user->nama_lengkap . ' ditolak.');
    }

    // Setujui bukti bayar Rp5.000 (non-Polmed)
    public function approveRegistrationFee($id)
    {
        $user = User::findOrFail($id);

        if ($user->isPolmed()) {
            return back()->with('error', 'User ini Polmed, tidak perlu bayar biaya pendaftaran.');
        }

        if (! $user->registration_fee_proof) {
            return back()->with('error', 'User belum upload bukti pembayaran.');
        }

        $user->update([
            'has_paid_registration_fee' => true,
            'registration_fee_paid_at'  => now(),
        ]);

        Notification::create([
            'user_id' => $user->id,
            'tipe'    => 'biaya_pendaftaran_disetujui',
            'judul'   => 'Biaya Pendaftaran Disetujui',
            'pesan'   => 'Pembayaran biaya pendaftaran Anda telah diverifikasi. Anda sekarang bisa berjualan.',
        ]);

        return redirect()->route('admin.users.show', $user->id)
            ->with('success', 'Biaya pendaftaran ' . $user->nama_lengkap . ' dikonfirmasi.');
    }
}