@extends('layouts.app')
@section('title', 'Katalog Produk')

@section('content')
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-8">

    {{-- Header --}}
    <div class="mb-6">
        <p class="text-baby-600 text-sm font-bold uppercase tracking-widest">Katalog</p>
        <h1 class="text-3xl font-extrabold mt-1">Semua Produk</h1>
        <p class="text-slate-500 mt-1">{{ $products->total() }} produk ditemukan</p>
    </div>

    {{-- Filter --}}
    <div class="bg-white border border-baby-100 rounded-2xl p-5 mb-6">
        <form method="GET" class="grid md:grid-cols-6 gap-3">
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-600 mb-1">Cari</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama produk..."
                       class="w-full border border-baby-200 rounded-xl px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Kategori</label>
                <select name="category_id" class="w-full border border-baby-200 rounded-xl px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->nama }} (semua)</option>
                        @foreach($category->children as $child)
                            <option value="{{ $child->id }}" {{ request('category_id') == $child->id ? 'selected' : '' }}>-- {{ $child->nama }}</option>
                        @endforeach
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Kondisi</label>
                <select name="kondisi" class="w-full border border-baby-200 rounded-xl px-3 py-2 text-sm">
                    <option value="">Semua</option>
                    @foreach(['baru','seperti_baru','bekas_sangat_baik','bekas_baik','bekas_cukup_baik'] as $k)
                        <option value="{{ $k }}" {{ request('kondisi') == $k ? 'selected' : '' }}>{{ str_replace('_',' ', ucfirst($k)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1">Sortir</label>
                <select name="sort" class="w-full border border-baby-200 rounded-xl px-3 py-2 text-sm">
                    <option value="">Terbaru</option>
                    <option value="termurah" {{ request('sort')=='termurah' ? 'selected' : '' }}>Termurah</option>
                    <option value="termahal" {{ request('sort')=='termahal' ? 'selected' : '' }}>Termahal</option>
                    <option value="terlama"  {{ request('sort')=='terlama'  ? 'selected' : '' }}>Terlama</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button class="baby-gradient-btn text-white font-bold px-4 py-2 rounded-xl text-sm w-full">Terapkan</button>
                <a href="{{ route('catalog.index') }}" class="border border-baby-200 text-slate-600 font-bold px-3 py-2 rounded-xl text-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($products as $p)
            <div class="product-card bg-white border border-baby-100 rounded-2xl overflow-hidden">
                @php $img = $p->images->where('is_primary', true)->first() ?? $p->images->first(); @endphp
                <a href="{{ route('catalog.show', $p->id) }}" class="block relative bg-baby-50">
                    @if($p->is_demo)
                        <span class="absolute left-2 top-2 z-10 rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wide text-amber-800">Contoh</span>
                    @endif
                    @if($img)
                        <img src="{{ Storage::url($img->path_foto) }}" alt="{{ $p->nama_produk }}" class="w-full h-52 object-cover">
                    @else
                        <div class="w-full h-52 flex items-center justify-center text-baby-300 text-5xl">{{ $p->catalogPlaceholderIcon() }}</div>
                    @endif
                </a>
                <div class="p-4">
                    <p class="text-xs text-baby-500 font-semibold mb-1">{{ optional($p->category)->nama ?? 'Lainnya' }}</p>
                    <a href="{{ route('catalog.show', $p->id) }}">
                        <h3 class="font-bold text-gray-800 text-sm line-clamp-2 min-h-10 hover:text-baby-700">{{ $p->nama_produk }}</h3>
                    </a>
                    <p class="text-xs text-slate-500 mt-1">{{ str_replace('_',' ', $p->kondisi) }}</p>
                    <p class="text-lg font-extrabold text-baby-700 mt-2">Rp {{ number_format($p->harga_awal, 0, ',', '.') }}</p>
                    <a href="{{ route('catalog.show', $p->id) }}" class="block text-center baby-gradient-btn text-white font-bold py-2.5 rounded-xl mt-3 text-sm">Lihat Detail</a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-white rounded-2xl border border-baby-100">
                <div class="text-5xl mb-3">🔍</div>
                <h3 class="font-bold text-lg">Tidak ada produk ditemukan</h3>
                <p class="text-slate-500 text-sm mt-2">Coba ubah filter atau kata kunci pencarian.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $products->links() }}</div>
</div>
@endsection