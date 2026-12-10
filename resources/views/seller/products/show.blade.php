@extends('layouts.app')
@section('title', 'Detail Produk')

@section('content')
<div class="max-w-4xl mx-auto px-4 lg:px-8 py-8">
    <div class="bg-white p-6 md:p-8 rounded-2xl border border-baby-100 shadow-xs">
        <div class="mb-4">
            <a href="{{ route('seller.products.index') }}" class="text-xs font-bold text-baby-700 hover:underline">← Kembali ke Produk Saya</a>
        </div>

        <div class="flex flex-wrap justify-between items-start gap-3 mb-6 pb-4 border-b border-baby-100">
            <div>
                <h2 class="text-2xl font-extrabold text-slate-900">{{ $product->nama_produk }}</h2>
                <p class="text-slate-500 text-sm mt-0.5">
                    Kategori: {{ $product->category->parent->nama ?? '-' }} -> {{ $product->category->nama }}
                </p>
            </div>
            <div>
                @if($product->status === 'menunggu_persetujuan')
                    <span class="bg-amber-100 text-amber-700 px-3 py-1 rounded-lg text-xs font-bold">Menunggu Persetujuan</span>
                @elseif($product->status === 'tersedia')
                    <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-lg text-xs font-bold">Tersedia</span>
                @elseif($product->status === 'ditolak')
                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-lg text-xs font-bold">Ditolak</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="space-y-2 text-sm">
                <p class="text-xs text-slate-500 uppercase font-bold">Harga Awal</p>
                <p class="text-2xl font-extrabold text-baby-700">Rp {{ number_format($product->harga_awal, 0, ',', '.') }}</p>
                <p class="inline-block bg-baby-50 text-baby-700 px-2.5 py-1 rounded-md text-xs font-semibold">{{ $product->is_negotiable ? 'Bisa Nego' : 'Harga Tetap' }}</p>
                <div class="pt-3 space-y-1.5 text-slate-700">
                    <p><span class="text-slate-500">Stok:</span> <strong>{{ $product->stok }}</strong></p>
                    <p><span class="text-slate-500">Kondisi:</span> <strong class="capitalize">{{ str_replace('_', ' ', $product->kondisi) }}</strong></p>
                    <p><span class="text-slate-500">Penyerahan:</span> <strong class="capitalize">{{ $product->metode_penyerahan }}</strong></p>
                </div>
            </div>
            <div>
                <p class="text-xs text-slate-500 uppercase font-bold mb-2">Foto Produk</p>
                <div class="grid grid-cols-2 gap-2.5">
                    @foreach($product->images as $img)
                        <img src="{{ Storage::url($img->path_foto) }}" class="rounded-xl border border-baby-100 object-cover h-36 w-full">
                    @endforeach
                </div>
            </div>
        </div>

        <div class="bg-baby-50/40 p-4 rounded-xl border border-baby-100">
            <p class="text-xs text-slate-500 uppercase font-bold mb-1.5">Deskripsi</p>
            <p class="text-slate-700 text-sm whitespace-pre-line leading-relaxed">{{ $product->deskripsi }}</p>
        </div>

        @if($product->status === 'ditolak')
            <div class="mt-6 bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-sm">
                <strong>Alasan Ditolak:</strong> {{ $product->alasan_penolakan }}
            </div>
        @endif
    </div>
</div>
@endsection