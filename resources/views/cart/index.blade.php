@extends('layouts.app')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="max-w-5xl mx-auto px-4 lg:px-8 py-8">

    <h1 class="text-2xl sm:text-3xl font-extrabold mb-6">Keranjang Belanja</h1>

    @if($cart->items->count() > 0)
        <div class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-3">
                @foreach($cart->items as $item)
                    <div class="bg-white border border-baby-100 rounded-2xl p-3 sm:p-4 flex flex-wrap sm:flex-nowrap gap-3 sm:gap-4">
                        @php $img = $item->product->images->where('is_primary', true)->first() ?? $item->product->images->first(); @endphp
                        @if($img)
                            <img src="{{ Storage::url($img->path_foto) }}" class="w-20 h-20 object-cover rounded-xl">
                        @else
                            <div class="w-20 h-20 rounded-xl bg-baby-50 flex items-center justify-center text-3xl text-baby-300">📦</div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="font-bold truncate">{{ $item->product->nama_produk }}</p>
                            <p class="text-xs text-slate-500">Penjual: {{ $item->product->seller->nama_lengkap }}</p>
                            <p class="text-baby-700 font-extrabold mt-1">Rp {{ number_format($item->product->harga_awal, 0, ',', '.') }}</p>
                        </div>
                        <div class="ml-auto flex w-full flex-row items-center justify-between sm:ml-0 sm:w-auto sm:flex-col sm:items-end">
                            <span class="text-sm font-bold">Qty: {{ $item->qty }}</span>
                            <form method="POST" action="{{ route('cart.remove', $item->id) }}">
                                @csrf @method('DELETE')
                                <button class="text-red-500 text-sm hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white border border-baby-100 rounded-2xl p-4 sm:p-5 h-fit">
                <h3 class="font-extrabold text-lg mb-3">Ringkasan</h3>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-slate-500">Subtotal</span>
                    <span class="font-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm mb-3">
                    <span class="text-slate-500">Biaya admin</span>
                    <span class="text-slate-500">Dihitung saat checkout</span>
                </div>
                <hr class="mb-3">
                <div class="flex justify-between items-center mb-4">
                    <span class="font-bold">Total</span>
                    <span class="text-xl font-extrabold text-baby-700">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('checkout.index') }}" class="block text-center baby-gradient-btn text-white font-bold py-3 rounded-xl shadow">Lanjut ke Checkout →</a>
            </div>
        </div>
    @else
        <div class="bg-white border border-baby-100 rounded-2xl p-8 sm:p-16 text-center">
            <div class="text-6xl mb-4">🛒</div>
            <h3 class="font-extrabold text-xl">Keranjang masih kosong</h3>
            <p class="text-slate-500 mt-2">Yuk, mulai belanja!</p>
            <a href="{{ route('catalog.index') }}" class="inline-block mt-5 baby-gradient-btn text-white font-bold px-6 py-3 rounded-xl">Mulai Belanja</a>
        </div>
    @endif
</div>
@endsection