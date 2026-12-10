@extends('layouts.admin')

@section('title', 'Detail Produk')

@section('content')
<div class="mx-auto max-w-4xl">
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-4">Detail Produk</h2>

        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">{{ session('error') }}</div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <p class="text-sm text-gray-500">Nama Produk</p>
                <p class="font-medium">{{ $product->nama_produk }}</p>

                <p class="text-sm text-gray-500 mt-3">Penjual</p>
                <p class="font-medium">{{ $product->seller->nama_lengkap }} ({{ $product->seller->nim ?? 'Umum' }})</p>

                <p class="text-sm text-gray-500 mt-3">Kategori</p>
                <p class="font-medium">{{ $product->category->parent->nama ?? '-' }} -> {{ $product->category->nama ?? '-' }}</p>

                <p class="text-sm text-gray-500 mt-3">Harga</p>
                <p class="font-medium">Rp {{ number_format($product->harga_awal, 0, ',', '.') }}</p>

                <p class="text-sm text-gray-500 mt-3">Stok</p>
                <p class="font-medium">{{ $product->stok }}</p>

                <p class="text-sm text-gray-500 mt-3">Kondisi</p>
                <p class="font-medium capitalize">{{ str_replace('_', ' ', $product->kondisi) }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Foto Produk</p>
                <div class="grid grid-cols-2 gap-2">
                    @foreach($product->images as $img)
                        <img src="{{ Storage::url($img->path_foto) }}" class="rounded border object-cover h-32 w-full">
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mb-6">
            <p class="text-sm text-gray-500 mb-1">Deskripsi</p>
            <p class="text-gray-700 whitespace-pre-line">{{ $product->deskripsi }}</p>
        </div>

        <hr class="my-4">

        {{-- Aksi --}}
        @if($product->status === 'menunggu_persetujuan')
            <div class="flex flex-col gap-4">
                <form method="POST" action="{{ route('admin.products.approve', $product->id) }}">
                    @csrf
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Setujui Produk
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.products.reject', $product->id) }}" class="border-t pt-4">
                    @csrf
                    <label class="block text-sm font-medium mb-1">Alasan Penolakan (Wajib)</label>
                    <textarea name="alasan_penolakan" rows="3" required class="w-full border rounded px-3 py-2 mb-2"></textarea>
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                        Tolak Produk
                    </button>
                </form>
            </div>
        @elseif($product->status === 'ditolak')
            <div class="bg-red-50 text-red-700 p-3 rounded">
                <strong>Ditolak:</strong> {{ $product->alasan_penolakan }}
            </div>
        @elseif($product->status === 'tersedia')
            <div class="bg-green-50 text-green-700 p-3 rounded">
                Produk ini sudah disetujui dan tampil di katalog.
            </div>
        @endif
    </div>
</div>
@endsection
