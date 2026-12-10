@extends('layouts.app')

@section('title', 'Biaya Pendaftaran Seller')

@section('content')
<div class="max-w-2xl mx-auto px-4 lg:px-8 py-8">
    <div class="bg-white border border-baby-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="baby-gradient px-6 py-4 border-b border-baby-100">
            <h1 class="text-xl font-extrabold text-baby-900">Aktivasi Akun Seller</h1>
        </div>

        <div class="p-6 space-y-4">
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if(auth('web')->user()->registration_fee_proof && !auth('web')->user()->has_paid_registration_fee)
                <div class="bg-baby-50 border border-baby-200 text-baby-900 px-4 py-4 rounded-xl text-sm">
                    <p class="font-bold">Bukti pembayaran sedang diverifikasi admin.</p>
                    <p class="mt-1 text-slate-600">Biasanya selesai dalam 1x24 jam. Anda akan bisa berjualan setelah disetujui.</p>
                </div>
                <a href="{{ route('home') }}" class="inline-block bg-slate-200 hover:bg-slate-300 text-slate-800 px-5 py-2.5 rounded-xl font-bold text-sm transition">
                    Kembali ke Beranda
                </a>
            @else
                <p class="text-sm text-slate-700">Untuk mulai berjualan di KampusMart, akun non-Polmed dikenakan biaya pendaftaran sekali sebesar:</p>

                <p class="text-3xl font-extrabold text-baby-700">Rp {{ number_format($nominal, 0, ',', '.') }}</p>

                <p class="text-xs text-slate-500">Pembayaran cukup sekali. Selanjutnya Anda bebas berjualan tanpa biaya tambahan.</p>

                <hr class="border-baby-100">

                <h2 class="font-bold text-slate-800">Scan QRIS berikut untuk membayar:</h2>

                @if($qrisImage)
                    <img src="{{ Storage::url($qrisImage) }}" alt="QRIS" class="rounded-xl border border-baby-100 max-w-xs my-2">
                @else
                    <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl text-sm">
                        QRIS belum diunggah admin. Hubungi admin untuk pembayaran manual.
                    </div>
                @endif

                <hr class="border-baby-100">

                <form action="{{ route('seller.registration-fee.pay') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label for="bukti_bayar" class="block text-sm font-bold text-slate-700 mb-1.5">Upload Bukti Pembayaran</label>
                        <input type="file" name="bukti_bayar" id="bukti_bayar" accept="image/*" required
                               class="w-full border border-baby-200 rounded-xl px-4 py-2.5 text-sm bg-white">
                        @error('bukti_bayar')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-slate-500 mt-1">Screenshot bukti transfer / QRIS. Maks 2 MB.</p>
                    </div>

                    <button type="submit" class="baby-gradient-btn text-white px-6 py-3 rounded-xl font-bold text-sm shadow">
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
