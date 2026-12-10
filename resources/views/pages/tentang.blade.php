@extends('layouts.app')
@section('title', 'Tentang KampusMart')

@section('content')
<div class="max-w-4xl mx-auto px-4 lg:px-8 py-10">

    <div class="text-center mb-10">
        <div class="w-16 h-16 baby-gradient-btn rounded-2xl flex items-center justify-center text-white text-3xl font-extrabold mx-auto mb-4">K</div>
        <h1 class="text-4xl font-extrabold">Tentang KampusMart</h1>
        <p class="text-slate-500 mt-2 max-w-xl mx-auto">Marketplace barang secondhand untuk mahasiswa Polmed dan masyarakat umum, dengan sistem escrow yang aman.</p>
    </div>

    <div class="bg-white border border-baby-100 rounded-2xl p-8 mb-6">
        <h2 class="text-2xl font-extrabold mb-4">🔒 Cara Kerja Escrow</h2>
        <div class="space-y-4">
            @foreach([
                ['1', 'Pembeli Bayar ke Admin', 'Pembeli transfer dana ke rekening admin. Dana ditahan, tidak langsung ke penjual.'],
                ['2', 'Penjual Kirim Barang', 'Setelah dana ditahan, penjual wajib mengirim barang dan upload bukti kirim.'],
                ['3', 'Pembeli Konfirmasi', 'Barang diterima? Konfirmasi. Tidak sesuai? Ajukan komplain dengan bukti.'],
                ['4', 'Dana Dicairkan', 'Sesuai → dana ke penjual. Tidak sesuai → dana kembali ke pembeli.'],
            ] as [$no, $title, $desc])
                <div class="flex gap-4">
                    <div class="w-10 h-10 rounded-full baby-gradient-btn text-white font-extrabold flex items-center justify-center shrink-0">{{ $no }}</div>
                    <div>
                        <h3 class="font-extrabold">{{ $title }}</h3>
                        <p class="text-sm text-slate-600 mt-0.5">{{ $desc }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-4">
        <div class="bg-white border border-baby-100 rounded-2xl p-6">
            <div class="text-3xl mb-2">🎓</div>
            <h3 class="font-extrabold">Polmed Gratis</h3>
            <p class="text-sm text-slate-600 mt-1">Mahasiswa Polmed terverifikasi bebas berjualan tanpa biaya.</p>
        </div>
        <div class="bg-white border border-baby-100 rounded-2xl p-6">
            <div class="text-3xl mb-2">⭐</div>
            <h3 class="font-extrabold">Aktivasi Rp5.000</h3>
            <p class="text-sm text-slate-600 mt-1">Pengguna umum cukup bayar sekali untuk mulai berjualan.</p>
        </div>
        <div class="bg-white border border-baby-100 rounded-2xl p-6">
            <div class="text-3xl mb-2">🛡️</div>
            <h3 class="font-extrabold">Refund Aman</h3>
            <p class="text-sm text-slate-600 mt-1">Barang tidak sesuai? Dana dikembalikan dengan bukti.</p>
        </div>
    </div>

    <div class="text-center mt-10">
        <a href="{{ route('catalog.index') }}" class="inline-block baby-gradient-btn text-white font-extrabold px-8 py-4 rounded-xl shadow">Mulai Jelajahi →</a>
    </div>
</div>
@endsection