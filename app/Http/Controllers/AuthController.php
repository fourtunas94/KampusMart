<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.index', ['activeForm' => 'register']);
    }

    public function register(Request $request)
    {
        $jenisPengguna = $request->input('jenis_pengguna');

        $validated = $request->validate([
            'jenis_pengguna' => [
                'required',
                Rule::in(['polmed', 'umum']),
            ],

            'nama_lengkap' => 'required|string|max:100',

            'nim' => [
                Rule::requiredIf($jenisPengguna === 'polmed'),
                'nullable',
                'string',
                'max:20',
                'unique:users,nim',
            ],

            'program_studi' => [
                Rule::requiredIf($jenisPengguna === 'polmed'),
                'nullable',
                'string',
                'max:100',
            ],

            'email' => 'required|email|max:150|unique:users,email',

            'nomor_hp' => 'required|string|max:20',

            'password' => 'required|string|min:6|confirmed',

            'foto_ktm' => [
                Rule::requiredIf($jenisPengguna === 'polmed'),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'jenis_pengguna.required' => 'Silakan pilih jenis pengguna.',
            'jenis_pengguna.in' => 'Jenis pengguna tidak valid.',
            'nim.required' => 'NIM wajib diisi untuk mahasiswa Polmed.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'program_studi.required' => 'Program studi wajib diisi untuk mahasiswa Polmed.',
            'foto_ktm.required' => 'Foto KTM wajib diunggah untuk mahasiswa Polmed.',
            'foto_ktm.image' => 'File KTM harus berupa gambar.',
            'foto_ktm.mimes' => 'Format foto KTM harus JPG, JPEG, atau PNG.',
            'foto_ktm.max' => 'Ukuran foto KTM maksimal 2 MB.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $pathKtm = null;

        if ($jenisPengguna === 'polmed') {
            $pathKtm = $request->file('foto_ktm')
                ->store('ktm', 'public');
        }

        $statusAkun = $jenisPengguna === 'polmed'
            ? 'menunggu_verifikasi'
            : 'disetujui';

        $isPolmed = $jenisPengguna === 'polmed';

        User::create([
            'jenis_pengguna' => $jenisPengguna,
            'is_polmed' => false, // Akan di-set true saat admin approve
            'nama_lengkap' => $validated['nama_lengkap'],
            'nim' => $isPolmed ? $validated['nim'] : null,
            'program_studi' => $isPolmed ? $validated['program_studi'] : null,
            'email' => $validated['email'],
            'nomor_hp' => $validated['nomor_hp'],
            'password' => Hash::make($validated['password']),
            'foto_ktm' => $pathKtm,
            'status_akun' => $statusAkun,
        ]);

        $pesan = $jenisPengguna === 'polmed'
            ? 'Registrasi berhasil. Akun mahasiswa Polmed menunggu verifikasi Admin.'
            : 'Registrasi berhasil. Akun Anda sudah aktif dan dapat digunakan untuk login.';

        return redirect()->route('login')->with('success', $pesan);
    }

    public function showLogin()
    {
        return view('auth.index', ['activeForm' => 'login']);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->with('error', 'Email atau password salah.')
                ->withInput();
        }

        if ($user->status_akun === 'menunggu_verifikasi') {
            return back()
                ->with('error', 'Akun mahasiswa Polmed Anda masih menunggu verifikasi Admin.')
                ->withInput();
        }

        if ($user->status_akun === 'ditolak') {
            return back()
                ->with('error', 'Pendaftaran Anda ditolak. Alasan: ' . ($user->alasan_penolakan ?? '-'))
                ->withInput();
        }

        if ($user->status_akun === 'ditangguhkan') {
            $alasan = $user->suspensions()
                ->where('status', 'aktif')
                ->latest()
                ->value('alasan') ?? '-';

            return back()
                ->with('error', 'Akun Anda ditangguhkan. Alasan: ' . $alasan)
                ->withInput();
        }

        Auth::guard('web')->login(
            $user,
            $request->boolean('remember')
        );

        $request->session()->regenerate();

        // REDIRECT KE HOME (Sesuai Konsep)
        return redirect()->route('home')->with('success', 'Selamat datang kembali, ' . $user->nama_lengkap . '!');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah logout.');
    }
}