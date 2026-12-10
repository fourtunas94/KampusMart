@extends('layouts.app')
@section('title', 'Produk Saya')

@section('content')
<div class="max-w-5xl mx-auto px-4 lg:px-8 py-8">
    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-baby-100 shadow-xs">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">Produk Saya</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola daftar barang yang Anda jual di KampusMart.</p>
            </div>
            <a href="{{ route('seller.products.create') }}" class="baby-gradient-btn text-white font-bold px-5 py-2.5 rounded-xl text-sm shadow-xs">
                + Tambah Produk
            </a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-3.5 rounded-xl mb-4 text-sm">{{ session('success') }}</div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-[620px] w-full text-sm text-left border-collapse">
                <thead>
                    <tr class="bg-baby-600 text-white text-xs uppercase">
                        <th class="px-4 py-3 rounded-l-lg font-medium">Produk</th>
                        <th class="px-4 py-3 font-medium">Harga</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 rounded-r-lg font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-baby-100">
                    @forelse($products as $p)
                    <tr class="hover:bg-baby-50/40 transition">
                        <td class="px-4 py-3.5">
                            <div class="font-bold text-slate-800">{{ $p->nama_produk }}</div>
                            <div class="text-slate-500 text-xs">Stok: {{ $p->stok }}</div>
                        </td>
                        <td class="px-4 py-3.5 font-extrabold text-baby-700">Rp {{ number_format($p->harga_awal, 0, ',', '.') }}</td>
                        <td class="px-4 py-3.5">
                            @if($p->status === 'menunggu_persetujuan')
                                <span class="bg-amber-100 text-amber-700 px-2.5 py-1 rounded-md text-xs font-medium">Menunggu Persetujuan</span>
                            @elseif($p->status === 'tersedia')
                                <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-md text-xs font-medium">Tersedia</span>
                            @elseif($p->status === 'ditolak')
                                <span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-md text-xs font-medium">Ditolak</span>
                                <div class="text-xs text-red-500 mt-1">Alasan: {{ $p->alasan_penolakan }}</div>
                            @else
                                <span class="bg-gray-200 text-gray-700 px-2.5 py-1 rounded-md text-xs font-medium capitalize">{{ $p->status }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <a href="{{ route('seller.products.show', $p->id) }}" class="inline-block bg-baby-100 hover:bg-baby-200 text-baby-800 font-bold px-3.5 py-1.5 rounded-lg text-xs transition">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada produk. Silakan tambah produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection