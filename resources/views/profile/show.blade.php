@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="max-w-5xl mx-auto px-4 lg:px-8 py-10">

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl text-sm mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm mb-4">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm mb-4">
            <ul class="list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid md:grid-cols-3 gap-6">

        {{-- KARTU PROFIL --}}
        <div class="bg-white border border-baby-100 rounded-2xl p-4 sm:p-6 text-center">
            @if($user->foto_profil)
                <img src="{{ Storage::url($user->foto_profil) }}" class="w-24 h-24 rounded-full object-cover mx-auto border-4 border-baby-200 shadow">
            @else
                <div class="w-24 h-24 rounded-full baby-gradient-btn text-white flex items-center justify-center text-4xl font-extrabold mx-auto">
                    {{ strtoupper(substr($user->nama_lengkap, 0, 1)) }}
                </div>
            @endif
            <h2 class="font-extrabold text-lg mt-4">{{ $user->nama_lengkap }}</h2>
            <p class="text-sm text-slate-500">{{ $user->email }}</p>
            <div class="mt-3 inline-block px-3 py-1 rounded-full text-xs font-bold
                {{ $user->isPolmed() ? 'bg-baby-100 text-baby-700' : ($user->has_paid_registration_fee ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700') }}">
                @if($user->isPolmed()) Polmed Terverifikasi
                @elseif($user->has_paid_registration_fee) Seller Aktif
                @else Pengguna Umum
                @endif
            </div>
            @if($user->nim)
                <p class="text-xs text-slate-400 mt-2">NIM: {{ $user->nim }}</p>
            @endif
        </div>

        <div class="md:col-span-2 space-y-6">

            {{-- EDIT PROFIL --}}
            <div class="bg-white border border-baby-100 rounded-2xl p-4 sm:p-6">
                <h3 class="font-extrabold text-lg mb-4">Edit Profil</h3>
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-sm font-bold mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" class="w-full border border-baby-200 rounded-xl px-4 py-2.5" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Nomor HP</label>
                        <input type="text" name="nomor_hp" value="{{ old('nomor_hp', $user->nomor_hp) }}" class="w-full border border-baby-200 rounded-xl px-4 py-2.5" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Foto Profil</label>
                        <input type="file" name="foto_profil" accept="image/*" class="w-full border border-baby-200 rounded-xl px-4 py-2.5">
                    </div>
                    <button class="baby-gradient-btn text-white font-bold px-6 py-2.5 rounded-xl">Simpan</button>
                </form>
            </div>

            {{-- TUJUAN PENCAIRAN --}}
            <div class="bg-white border border-baby-100 rounded-2xl p-4 sm:p-6">
                <h3 class="font-extrabold text-lg mb-1">Tujuan Pencairan Dana</h3>
                <p class="text-xs text-slate-500 mb-4">Isi rekening bank, DANA, atau keduanya. Admin dapat memilih salah satu metode saat mencairkan dana.</p>
                <form action="{{ route('profile.bank') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid md:grid-cols-3 gap-3">
                        <div class="md:col-span-3">
                            <h4 class="font-bold text-sm">Transfer Bank</h4>
                        </div>
                        <input type="text" name="nama_bank" value="{{ old('nama_bank', $bank->nama_bank ?? '') }}" placeholder="Nama bank, mis. BCA" class="border border-baby-200 rounded-xl px-4 py-2.5">
                        <input type="text" name="nama_pemilik" value="{{ old('nama_pemilik', $bank->nama_pemilik ?? '') }}" placeholder="Nama pemilik rekening" class="border border-baby-200 rounded-xl px-4 py-2.5">
                        <input type="text" name="nomor_rekening" value="{{ old('nomor_rekening', $bank->nomor_rekening ?? '') }}" placeholder="Nomor rekening" class="border border-baby-200 rounded-xl px-4 py-2.5">
                    </div>
                    <div class="grid md:grid-cols-2 gap-3">
                        <div class="md:col-span-2">
                            <h4 class="font-bold text-sm">DANA</h4>
                        </div>
                        <input type="text" name="nama_pemilik_dana" value="{{ old('nama_pemilik_dana', $bank->nama_pemilik_dana ?? '') }}" placeholder="Nama pemilik akun DANA" class="border border-baby-200 rounded-xl px-4 py-2.5">
                        <input type="text" name="nomor_dana" value="{{ old('nomor_dana', $bank->nomor_dana ?? '') }}" placeholder="Nomor DANA" class="border border-baby-200 rounded-xl px-4 py-2.5">
                    </div>
                    <button class="baby-gradient-btn text-white font-bold px-6 py-2.5 rounded-xl">Simpan Tujuan Pencairan</button>
                </form>
            </div>

            {{-- GANTI PASSWORD --}}
            <div class="bg-white border border-baby-100 rounded-2xl p-4 sm:p-6">
                <h3 class="font-extrabold text-lg mb-4">Ganti Password</h3>
                <form action="{{ route('profile.password') }}" method="POST" class="space-y-3">
                    @csrf @method('PUT')
                    <input type="password" name="password_lama" placeholder="Password lama" class="w-full border border-baby-200 rounded-xl px-4 py-2.5" required>
                    <input type="password" name="password_baru" placeholder="Password baru" class="w-full border border-baby-200 rounded-xl px-4 py-2.5" required>
                    <input type="password" name="password_baru_confirmation" placeholder="Konfirmasi password baru" class="w-full border border-baby-200 rounded-xl px-4 py-2.5" required>
                    <button class="baby-gradient-btn text-white font-bold px-6 py-2.5 rounded-xl">Ubah Password</button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection