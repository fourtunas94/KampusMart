@extends('layouts.app')
@section('title', 'Toko ' . $seller->nama_lengkap)

@section('content')
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-8">

    {{-- Profil Toko --}}
    <div class="hero-gradient rounded-3xl p-8 text-white mb-8 relative overflow-hidden">
        <div class="hero-orb w-48 h-48 -top-10 -right-10"></div>
        <div class="relative flex items-center gap-4">
            <div class="w-20 h-20 rounded-full bg-white/30 backdrop-blur flex items-center justify-center text-4xl font-extrabold border-4 border-white/60">
                {{ strtoupper(substr($seller->nama_lengkap, 0, 1)) }}
            </div>
            <div>
                <h1 class="text-2xl font-extrabold">{{ $seller->nama_lengkap }}</h1>
                <p class="text-baby-100 text-sm mt-1">
                    @if($seller->isPolmed()) 🎓 Mahasiswa Polmed Terverifikasi
                    @else ✅ Seller Terverifikasi
                    @endif
                </p>
                <div class="flex gap-4 mt-2 text-sm">
                    <span>📦 {{ $totalProduk }} produk</span>
                    <span>⭐ {{ $rating ? number_format($rating, 1) : '-' }} rating</span>
                </div>
            </div>
        </div>
    </div>

    <h2 class="text-xl font-extrabold mb-4">Produk dari {{ $seller->nama_lengkap }}</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($products as $p)
            <a href="{{ route('catalog.show', $p->id) }}" class="product-card bg-white border border-baby-100 rounded-2xl overflow-hidden">
                @php $img = $p->images->where('is_primary', true)->first() ?? $p->images->first(); @endphp
                @if($img)
                    <img src="{{ Storage::url($img->path_foto) }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-baby-50 flex items-center justify-center text-5xl text-baby-300">📦</div>
                @endif
                <div class="p-4">
                    <h3 class="font-bold text-sm line-clamp-2">{{ $p->nama_produk }}</h3>
                    <p class="text-baby-700 font-extrabold mt-2">Rp {{ number_format($p->harga_awal, 0, ',', '.') }}</p>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-baby-100">
                <p class="text-slate-500">Toko ini belum memiliki produk tersedia.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
</div>
@endsection