@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

{{-- 1. HERO BANNER BIRU LANGIT --}}
<section class="max-w-7xl mx-auto px-4 lg:px-8 pt-6">
    <div class="hero-gradient rounded-3xl overflow-hidden relative shadow-lg">
        <div class="hero-orb w-96 h-96 -top-24 -right-16"></div>
        <div class="hero-orb w-72 h-72 -bottom-24 left-1/3"></div>

        <div class="grid lg:grid-cols-2 items-center relative z-10">
            <div class="p-8 md:p-14 text-white">
                <span class="inline-block text-xs font-bold uppercase tracking-widest text-sky-100 bg-white/15 px-3.5 py-1.5 rounded-full mb-4">
                    POLMED & UMUM • ESCROW AMAN
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold leading-tight mb-4">
                    Belanja Preloved Kampus Lebih Hemat & Aman.
                </h1>
                <p class="text-sky-100 text-sm md:text-base leading-relaxed mb-7 max-w-lg">
                    Temukan laptop, buku kuliah, perlengkapan praktikum, hingga fashion secondhand berkualitas dengan sistem pembayaran terjamin.
                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('catalog.index') }}" class="bg-white text-baby-700 hover:bg-sky-50 font-bold text-sm px-6 py-3 rounded-full shadow-md transition">
                        Belanja Sekarang →
                    </a>
                    <a href="#kategori" class="bg-white/15 hover:bg-white/25 text-white border border-white/30 font-semibold text-sm px-6 py-3 rounded-full transition">
                        Lihat Kategori
                    </a>
                </div>
            </div>

            <div class="p-8 md:p-12 hidden lg:flex justify-end">
                <div class="relative w-full max-w-md">
                    <div class="bg-white/15 backdrop-blur-md border border-white/30 rounded-3xl p-4 shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?w=900" alt="Produk KampusMart" class="w-full h-72 object-cover rounded-2xl">
                        <div class="mt-3 bg-white rounded-2xl p-4 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-bold text-baby-600 uppercase">Terverifikasi Admin</p>
                                <p class="text-sm font-extrabold text-slate-900">Kualitas Barang Terjamin</p>
                            </div>
                            <span class="bg-baby-100 text-baby-700 font-extrabold text-xs px-3 py-1.5 rounded-full">100% Aman</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. STRIP 4 KEUNGGULAN (Gaya TechNova) --}}
<section class="max-w-7xl mx-auto px-4 lg:px-8 mt-6">
    <div data-scroll-reveal class="bg-white border border-sky-100 rounded-2xl p-5 shadow-2xs grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-baby-50 text-baby-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-sm text-slate-900">COD Area Kampus</h3>
                <p class="text-xs text-slate-500">Ketemuan langsung di Polmed</p>
            </div>
        </div>

        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-baby-50 text-baby-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-sm text-slate-900">Pembayaran Escrow</h3>
                <p class="text-xs text-slate-500">Dana aman ditahan admin</p>
            </div>
        </div>

        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-baby-50 text-baby-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-sm text-slate-900">Chat & Nego Langsung</h3>
                <p class="text-xs text-slate-500">Tanya kondisi barang ke penjual</p>
            </div>
        </div>

        <div class="flex items-center gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-baby-50 text-baby-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-sm text-slate-900">Garansi Refund</h3>
                <p class="text-xs text-slate-500">Dana kembali jika tidak sesuai</p>
            </div>
        </div>
    </div>
</section>

{{-- 3. PRODUK POPULER / TERBARU (4 KOLOM KARTU BERSIH) --}}
<section id="produk" class="max-w-7xl mx-auto px-4 lg:px-8 pt-12">
    <div data-scroll-reveal class="flex justify-between items-end mb-6">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900">Produk Terbaru</h2>
            <p class="text-xs text-slate-500 mt-1">Barang pilihan dari penjual KampusMart. Produk contoh ditandai dan tidak dapat dibeli.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="text-xs font-bold text-baby-600 hover:text-baby-800 flex items-center gap-1">
            Lihat Semua <span>→</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($products ?? [] as $p)
            @php $img = $p->images->where('is_primary', true)->first() ?? $p->images->first(); @endphp
            <div data-scroll-reveal data-reveal-delay="{{ ($loop->index % 4) * 80 }}" class="bg-white border border-sky-100 rounded-2xl p-4 hover:shadow-md hover:border-sky-200 transition flex flex-col justify-between group">
                <div>
                    <!-- Gambar & Badge -->
                    <div class="relative bg-baby-50 rounded-xl overflow-hidden mb-3.5">
                        <a href="{{ route('catalog.show', $p->id) }}">
                            @if($img)
                                <img src="{{ Storage::url($img->path_foto) }}" alt="{{ $p->nama_produk }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-48 flex items-center justify-center text-baby-300 text-4xl">{{ $p->catalogPlaceholderIcon() }}</div>
                            @endif
                        </a>
                        <span class="absolute top-2.5 left-2.5 bg-baby-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-md shadow-2xs">
                            {{ $p->category->nama ?? 'Tersedia' }}
                        </span>
                        @auth
                            <form method="POST" action="{{ route('wishlist.toggle', $p->id) }}" class="absolute top-2.5 right-2.5">
                                @csrf
                                <button type="submit" title="Simpan ke Favorit" class="w-8 h-8 rounded-full bg-white/90 hover:bg-white text-slate-500 hover:text-rose-500 flex items-center justify-center shadow-2xs transition">
                                    ♡
                                </button>
                            </form>
                        @endauth
                    </div>

                    <!-- Info Produk -->
                    <a href="{{ route('catalog.show', $p->id) }}">
                        <h3 class="font-bold text-slate-900 text-sm line-clamp-1 group-hover:text-baby-600 transition">
                            {{ $p->nama_produk }}
                        </h3>
                    </a>
                    @if($p->is_demo)
                        <span class="mt-1 inline-block rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-amber-800">Contoh</span>
                    @endif
                    <p class="text-[11px] text-slate-400 mt-0.5 capitalize">
                        {{ str_replace('_', ' ', $p->kondisi ?? 'Bekas Baik') }}
                        @if(!$p->is_demo) • Stok {{ $p->stok }} @endif
                    </p>
                    <p class="text-base font-extrabold text-slate-900 mt-2">
                        Rp {{ number_format($p->harga_awal, 0, ',', '.') }}
                    </p>
                </div>

                <!-- Tombol Aksi Biru Langit -->
                <a href="{{ route('catalog.show', $p->id) }}" class="mt-4 w-full block text-center baby-gradient-btn text-white text-xs font-bold py-2.5 rounded-xl shadow-2xs transition">
                    Lihat Detail
                </a>
            </div>
        @empty
            <div class="col-span-full bg-white border border-sky-100 rounded-2xl p-12 text-center">
                <p class="font-bold text-slate-700">Belum Ada Produk</p>
                <p class="text-xs text-slate-500 mt-1">Produk yang disetujui admin akan tampil di sini.</p>
            </div>
        @endforelse
    </div>
</section>

{{-- 4. BANNER PROMO TENGAH BIRU LANGIT (Gaya Limited Time Offer) --}}
<section class="max-w-7xl mx-auto px-4 lg:px-8 pt-12">
    <div data-scroll-reveal class="hero-gradient rounded-3xl p-8 md:p-10 text-white relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6 shadow-md">
        <div class="hero-orb w-64 h-64 -right-12 -bottom-16"></div>
        <div class="relative z-10 max-w-xl">
            <span class="text-xs font-bold uppercase tracking-widest text-sky-100">Mulai Berjualan Sekarang</span>
            <h2 class="text-2xl md:text-3xl font-extrabold mt-1.5">Punya Barang Kuliah Tidak Terpakai?</h2>
            <p class="text-sky-100 text-xs md:text-sm mt-2 leading-relaxed">
                Ubah jadi uang tunai! Mahasiswa Polmed gratis biaya pendaftaran, pengguna umum hanya Rp 5.000 sekali seumur hidup.
            </p>
        </div>
        <div class="relative z-10 shrink-0">
            @auth
                <a href="{{ route('seller.products.create') }}" class="bg-white text-baby-700 hover:bg-sky-50 font-bold text-xs md:text-sm px-6 py-3 rounded-full shadow transition inline-block">
                    + Jual Barang Sekarang
                </a>
            @else
                <a href="{{ route('register') }}" class="bg-white text-baby-700 hover:bg-sky-50 font-bold text-xs md:text-sm px-6 py-3 rounded-full shadow transition inline-block">
                    Daftar Seller Gratis →
                </a>
            @endauth
        </div>
    </div>
</section>

{{-- 5. JELAJAHI KATEGORI (Gaya Shop by Brand - Kartu Putih Minimalis) --}}
<section id="kategori" class="max-w-7xl mx-auto px-4 lg:px-8 pt-12">
    <div class="flex justify-between items-end mb-6">
        <div data-scroll-reveal>
            <h2 class="text-2xl font-extrabold text-slate-900">Jelajahi Kategori</h2>
            <p class="text-xs text-slate-500 mt-1">Pilih kategori barang sesuai kebutuhan kuliah dan harianmu.</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="text-xs font-bold text-baby-600 hover:text-baby-800">Semua Kategori →</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
        @forelse($categories ?? [] as $cat)
            <a data-scroll-reveal data-reveal-delay="{{ ($loop->index % 6) * 60 }}" href="{{ route('catalog.index', ['category_id' => $cat->id]) }}" class="bg-white border border-sky-100 hover:border-baby-400 rounded-2xl p-5 text-center transition shadow-2xs group">
                <div class="w-12 h-12 mx-auto rounded-xl bg-baby-50 text-baby-600 group-hover:bg-baby-600 group-hover:text-white flex items-center justify-center text-xl font-bold transition mb-3">
                    ◈
                </div>
                <p class="font-bold text-xs text-slate-800 group-hover:text-baby-600 transition line-clamp-1">{{ $cat->nama }}</p>
            </a>
        @empty
            <div class="col-span-full bg-white border border-sky-100 rounded-2xl p-6 text-center text-xs text-slate-500">
                Kategori belum tersedia.
            </div>
        @endforelse
    </div>
</section>

{{-- 6. PENCARIAN CEPAT / STAY CONNECTED BANNER --}}
<section class="max-w-7xl mx-auto px-4 lg:px-8 pt-12">
    <div data-scroll-reveal class="bg-[#0369A1] rounded-3xl p-8 md:p-10 text-white flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <h3 class="text-xl md:text-2xl font-extrabold">Cari Barang Spesifik?</h3>
            <p class="text-sky-100 text-xs md:text-sm mt-1">Ketik nama buku, alat praktikum, atau elektronik yang sedang kamu cari.</p>
        </div>
        <form action="{{ route('catalog.index') }}" method="GET" class="w-full md:w-auto flex items-center bg-white/15 border border-white/25 rounded-full p-1.5 backdrop-blur-xs">
            <input type="text" name="search" placeholder="Cari kalkulator, jas lab, laptop..." class="bg-transparent text-white placeholder-sky-100 text-xs md:text-sm px-4 py-2 focus:outline-none w-full md:w-72">
            <button type="submit" class="w-9 h-9 rounded-full bg-baby-500 hover:bg-baby-400 text-white flex items-center justify-center shrink-0 transition">
                →
            </button>
        </form>
    </div>
</section>

@endsection