@extends('layouts.app')
@section('title', 'Favorit Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 lg:px-8 py-8">
    <h1 class="text-3xl font-extrabold mb-6">❤️ Favorit Saya</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($items as $w)
            @php $p = $w->product; $img = $p->images->where('is_primary', true)->first() ?? $p->images->first(); @endphp
            <div class="bg-white border border-baby-100 rounded-2xl overflow-hidden">
                <a href="{{ route('catalog.show', $p->id) }}">
                    @if($img)
                        <img src="{{ Storage::url($img->path_foto) }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-baby-50 flex items-center justify-center text-5xl text-baby-300">📦</div>
                    @endif
                </a>
                <div class="p-4">
                    <h3 class="font-bold text-sm line-clamp-2">{{ $p->nama_produk }}</h3>
                    <p class="text-baby-700 font-extrabold mt-2">Rp {{ number_format($p->harga_awal, 0, ',', '.') }}</p>
                    <div class="flex gap-2 mt-3">
                        <a href="{{ route('catalog.show', $p->id) }}" class="flex-1 text-center baby-gradient-btn text-white font-bold py-2 rounded-xl text-sm">Detail</a>
                        <form method="POST" action="{{ route('wishlist.toggle', $p->id) }}" class="flex-1">
                            @csrf
                            <button class="w-full border border-red-200 text-red-500 font-bold py-2 rounded-xl text-sm hover:bg-red-50">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-baby-100">
                <div class="text-6xl mb-3">💔</div>
                <h3 class="font-extrabold text-xl">Belum ada favorit</h3>
                <p class="text-slate-500 mt-1">Tandai produk dengan tombol ❤️ untuk menyimpannya di sini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection