@extends('layouts.app')
@section('title', $product->nama_produk)

@section('content')
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-8">

    {{-- Breadcrumb --}}
    <nav class="break-words text-sm text-slate-500 mb-4">
        <a href="{{ route('home') }}" class="hover:text-baby-700">Beranda</a>
        <span class="mx-2">/</span>
        <a href="{{ route('catalog.index') }}" class="hover:text-baby-700">Katalog</a>
        <span class="mx-2">/</span>
        <span class="text-slate-700 font-semibold">{{ $product->nama_produk }}</span>
    </nav>

    <div class="grid md:grid-cols-2 gap-8">
        {{-- GAMBAR --}}
        <div>
            @php $main = $product->images->where('is_primary', true)->first() ?? $product->images->first(); @endphp
            <div class="bg-white border border-baby-100 rounded-2xl overflow-hidden">
                @if($main)
                    <img src="{{ Storage::url($main->path_foto) }}" alt="{{ $product->nama_produk }}" class="w-full h-96 object-contain bg-baby-50">
                @else
                    <div class="w-full h-96 flex items-center justify-center text-baby-300 text-7xl">{{ $product->catalogPlaceholderIcon() }}</div>
                @endif
            </div>
            @if($product->images->count() > 1)
                <div class="grid grid-cols-5 gap-2 mt-3">
                    @foreach($product->images as $im)
                        <img src="{{ Storage::url($im->path_foto) }}" class="w-full h-16 object-cover rounded-lg border border-baby-100">
                    @endforeach
                </div>
            @endif
        </div>

        {{-- INFO --}}
        <div>
            <p class="text-xs text-baby-600 font-bold uppercase tracking-widest">{{ optional($product->category)->nama ?? 'Lainnya' }}</p>
            <h1 class="text-3xl font-extrabold mt-1">{{ $product->nama_produk }}</h1>

            <div class="flex items-center gap-3 mt-3 text-sm text-slate-500">
                <span class="bg-baby-100 text-baby-700 px-3 py-1 rounded-lg font-bold">{{ str_replace('_',' ', $product->kondisi) }}</span>
                @if($product->is_demo)
                    <span class="rounded-lg bg-amber-100 px-3 py-1 font-bold text-amber-800">Produk contoh</span>
                @else
                    <span>Stok: {{ $product->stok }}</span>
                @endif
            </div>

            <p class="text-4xl font-extrabold text-baby-700 mt-4">Rp {{ number_format($product->harga_awal, 0, ',', '.') }}</p>

            {{-- Penjual --}}
            <a href="{{ route('toko.show', $product->seller_id) }}" class="mt-4 flex items-center gap-3 bg-white border border-baby-100 rounded-2xl p-3 hover:border-baby-300 transition">
                <div class="w-10 h-10 rounded-full baby-gradient-btn flex items-center justify-center text-white font-extrabold">
                    {{ strtoupper(substr($product->seller->nama_lengkap ?? 'U', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-sm truncate">{{ $product->seller->nama_lengkap ?? '-' }}</p>
                    <p class="text-xs text-slate-500">
                        @if($product->is_demo) Akun contoh katalog
                        @elseif($product->seller->isPolmed()) Mahasiswa Polmed ✓
                        @else Seller Terverifikasi
                        @endif
                    </p>
                </div>
                <span class="text-baby-600 text-sm font-bold">Lihat Toko →</span>
            </a>

            {{-- Deskripsi --}}
            <div class="mt-5 bg-white border border-baby-100 rounded-2xl p-5">
                <h3 class="font-bold mb-2">Deskripsi</h3>
                <p class="text-sm text-slate-700 whitespace-pre-line">{{ $product->deskripsi }}</p>
            </div>

            {{-- Aksi --}}
            <div class="mt-5 space-y-2">
                @if($product->is_demo)
                    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900" role="status">
                        Produk contoh untuk pratinjau katalog. Produk ini tidak dapat dibeli.
                    </div>
                @else
                @auth('web')
                    @php $isOwner = auth('web')->id() === $product->seller_id; @endphp

                    @if($isOwner)
                        <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl text-sm">
                            Ini produk Anda sendiri.
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('chat.start', $product->id) }}" class="text-center border-2 border-baby-400 text-baby-700 py-3 rounded-xl font-bold hover:bg-baby-50 transition">
                                💬 Hubungi Penjual
                            </a>
                            <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                @csrf
                                <button type="submit" class="w-full baby-gradient-btn text-white py-3 rounded-xl font-bold shadow">
                                    🛒 Masukkan Keranjang
                                </button>
                            </form>
                        </div>

                        <form method="POST" action="{{ route('wishlist.toggle', $product->id) }}">
                            @csrf
                            <button type="submit" class="w-full border border-baby-200 text-slate-600 py-2.5 rounded-xl font-bold text-sm hover:bg-baby-50 transition">
                                {{ $isWishlisted ? '💔 Hapus dari Favorit' : '❤️ Tambah ke Favorit' }}
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block text-center baby-gradient-btn text-white py-3 rounded-xl font-bold">
                        Login untuk Membeli
                    </a>
                @endauth
                @endif
            </div>
        </div>
    </div>

    {{-- Terkait --}}
    @if($related->count())
        <div class="mt-12">
            <h2 class="text-2xl font-extrabold mb-5">Produk Serupa</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($related as $r)
                    <a href="{{ route('catalog.show', $r->id) }}" class="bg-white border border-baby-100 rounded-2xl overflow-hidden hover:shadow-lg transition">
                        @php $img = $r->images->where('is_primary', true)->first() ?? $r->images->first(); @endphp
                        @if($img)
                            <img src="{{ Storage::url($img->path_foto) }}" class="w-full h-40 object-cover">
                        @else
                            <div class="w-full h-40 bg-baby-50 flex items-center justify-center text-4xl text-baby-300">📦</div>
                        @endif
                        <div class="p-3">
                            <h4 class="font-bold text-sm line-clamp-2">{{ $r->nama_produk }}</h4>
                            <p class="text-baby-700 font-extrabold mt-1">Rp {{ number_format($r->harga_awal, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection