@extends('layouts.app')
@section('title', 'Checkout')
@push('head')
    @vite('resources/js/app.js')
@endpush

@section('content')
<div class="max-w-5xl mx-auto px-4 lg:px-8 py-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold mb-6">Checkout Pesanan</h1>

    @if(session('success'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
            {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
            <ul class="list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @unless($hasPayoutDestination)
        <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900" role="status">
            <p class="text-sm font-bold">Lengkapi tujuan pengembalian dana</p>
            <p class="mt-1 text-xs leading-relaxed">
                Jika transaksi memenuhi syarat untuk refund, dana akan dikirim ke rekening bank atau DANA di profil Anda. Isi tujuan pencairan agar proses pengembalian tidak tertunda.
            </p>
            <a href="{{ route('profile.show') }}" class="mt-3 inline-flex text-xs font-bold underline underline-offset-2">
                Atur rekening bank atau DANA
            </a>
        </div>
    @endunless

    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <div class="grid lg:grid-cols-3 gap-6">

            {{-- ITEM --}}
            <div class="lg:col-span-2 space-y-4">
                @foreach($itemsBySeller as $sellerId => $items)
                    @php
                        $seller = $items->first()->product->seller;
                        $subtotal = 0;
                        foreach($items as $i) $subtotal += $i->product->harga_awal * $i->qty;
                    @endphp
                    <div class="bg-white border border-baby-100 rounded-2xl p-4 sm:p-5">
                        <div class="flex items-center gap-2 mb-3 pb-3 border-b border-baby-100">
                            <div class="w-8 h-8 rounded-full baby-gradient-btn text-white flex items-center justify-center font-extrabold text-sm">
                                {{ strtoupper(substr($seller->nama_lengkap, 0, 1)) }}
                            </div>
                            <span class="font-bold">{{ $seller->nama_lengkap }}</span>
                        </div>
                        @foreach($items as $it)
                            <div class="flex justify-between gap-3 py-2 text-sm">
                                <span class="min-w-0 break-words">{{ $it->product->nama_produk }} <span class="text-slate-500">× {{ $it->qty }}</span></span>
                                <span class="shrink-0 font-bold">Rp {{ number_format($it->product->harga_awal * $it->qty, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        <div class="text-right border-t border-baby-100 pt-3 mt-3 text-sm">
                            Subtotal: <span class="font-extrabold text-baby-700">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach

                {{-- METODE --}}
                <div class="bg-white border border-baby-100 rounded-2xl p-4 sm:p-5">
                    <h3 class="font-extrabold mb-4">Metode Pembayaran</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-5">
                        @if($bankAvailable)
                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="transfer" class="peer sr-only" {{ old('metode_pembayaran', $defaultPaymentMethod) === 'transfer' ? 'checked' : '' }} required>
                                <div class="h-full border-2 border-baby-200 rounded-xl p-4 text-center peer-checked:border-baby-500 peer-checked:bg-baby-50">
                                    <div class="text-2xl mb-1">🏦</div>
                                    <p class="font-bold text-sm">Transfer Bank</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $paymentDestinations['bank_name'] }}</p>
                                    <p class="mt-1 font-mono text-xs font-semibold text-slate-700">{{ $paymentDestinations['bank_account_number'] }}</p>
                                    <p class="text-[11px] text-slate-500">a.n. {{ $paymentDestinations['bank_account_name'] }}</p>
                                    <p class="text-[11px] text-slate-500 mt-1">Dana ditahan admin</p>
                                </div>
                            </label>
                        @endif
                        @if($danaAvailable)
                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="dana" class="peer sr-only" {{ old('metode_pembayaran', $defaultPaymentMethod) === 'dana' ? 'checked' : '' }} required>
                                <div class="h-full border-2 border-baby-200 rounded-xl p-4 text-center peer-checked:border-baby-500 peer-checked:bg-baby-50">
                                    <div class="text-2xl mb-1">📱</div>
                                    <p class="font-bold text-sm">DANA</p>
                                    <p class="mt-1 font-mono text-xs font-semibold text-slate-700">{{ $paymentDestinations['dana_number'] }}</p>
                                    <p class="text-[11px] text-slate-500">a.n. {{ $paymentDestinations['dana_account_name'] }}</p>
                                    <p class="text-[11px] text-slate-500 mt-1">Manual, unggah bukti</p>
                                </div>
                            </label>
                        @endif
                        <label class="{{ $codAvailable ? 'cursor-pointer' : 'cursor-not-allowed opacity-50' }}">
                            <input type="radio" name="metode_pembayaran" value="cod" class="peer sr-only" {{ $codAvailable ? '' : 'disabled' }} {{ old('metode_pembayaran', $defaultPaymentMethod) === 'cod' ? 'checked' : '' }} required>
                            <div class="border-2 border-baby-200 rounded-xl p-4 text-center peer-checked:border-baby-500 peer-checked:bg-baby-50">
                                <div class="text-2xl mb-1">💵</div>
                                <p class="font-bold text-sm">COD</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Bayar saat terima</p>
                            </div>
                        </label>
                    </div>
                    @unless($checkoutAvailable)
                        <p class="mb-5 rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-700">
                            Belum ada metode pembayaran yang tersedia. Minta admin mengatur rekening bank atau nomor DANA terlebih dahulu.
                        </p>
                    @endunless
                    @unless($codAvailable)
                        <p class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-800">
                            COD tersedia setelah setiap penjual pada keranjang ini memiliki pembayaran Transfer Bank atau DANA yang sudah diverifikasi admin.
                        </p>
                    @endunless
                    <p class="mb-5 rounded-xl bg-slate-50 p-3 text-xs text-slate-600">
                        Transfer Bank/DANA dikirim ke tujuan admin yang tertera di atas. Tunggu penjual menerima pesanan, lalu bayar dan unggah bukti melalui menu Pesanan Saya. COD dibayar langsung kepada penjual saat bertemu di kampus, tanpa biaya admin.
                    </p>

                    <h3 class="font-extrabold mb-4">Metode Penyerahan</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="metode_penyerahan" value="kampus" class="peer sr-only" {{ old('metode_penyerahan', 'kampus') === 'kampus' ? 'checked' : '' }} required>
                            <div class="border-2 border-baby-200 rounded-xl p-4 text-center peer-checked:border-baby-500 peer-checked:bg-baby-50">
                                <div class="text-2xl mb-1">🎓</div>
                                <p class="font-bold text-sm">Di Kampus</p>
                            </div>
                        </label>
                        <label class="cursor-pointer" data-delivery-option="pengiriman">
                            <input type="radio" name="metode_penyerahan" value="pengiriman" class="peer sr-only" {{ old('metode_penyerahan') === 'pengiriman' ? 'checked' : '' }} required>
                            <div class="border-2 border-baby-200 rounded-xl p-4 text-center peer-checked:border-baby-500 peer-checked:bg-baby-50">
                                <div class="text-2xl mb-1">📦</div>
                                <p class="font-bold text-sm">Pengiriman</p>
                            </div>
                        </label>
                    </div>

                    <section id="cod-meeting-point" class="hidden mt-5 rounded-2xl border border-baby-200 bg-baby-50/50 p-4" aria-labelledby="meeting-point-title">
                        <div class="mb-4">
                            <h4 id="meeting-point-title" class="font-extrabold text-slate-900">Pilih titik temu COD</h4>
                            <p class="mt-1 text-xs leading-relaxed text-slate-600">
                                Pilih label tempat, lalu klik peta atau geser pin ke titik pertemuan yang disepakati. Pastikan memilih tempat umum dan aman di sekitar POLMED atau USU.
                            </p>
                        </div>

                        <label for="lokasi-penyerahan" class="mb-2 block text-xs font-bold text-slate-700">Saran nama titik temu</label>
                        <div class="mb-3 flex flex-wrap gap-2">
                            @foreach(['Gedung U', 'Gerbang 3', 'Parkiran'] as $meetingSuggestion)
                                <button type="button" data-meeting-suggestion="{{ $meetingSuggestion }}" class="rounded-full border border-baby-200 bg-white px-3 py-1.5 text-xs font-semibold text-baby-800 hover:bg-baby-100">
                                    {{ $meetingSuggestion }}
                                </button>
                            @endforeach
                        </div>
                        <input id="lokasi-penyerahan" name="lokasi_penyerahan" type="text" maxlength="255" value="{{ old('lokasi_penyerahan') }}" class="mb-4 w-full rounded-xl border border-baby-200 bg-white px-3 py-2.5 text-sm focus:border-baby-500 focus:outline-none focus:ring-2 focus:ring-baby-200" placeholder="Contoh: Parkiran sisi timur USU">

                        <div class="mb-2 flex flex-wrap gap-2">
                            <button type="button" data-map-focus="polmed" class="rounded-lg border border-baby-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 hover:bg-baby-100">Fokus area POLMED</button>
                            <button type="button" data-map-focus="usu" class="rounded-lg border border-baby-200 bg-white px-3 py-2 text-xs font-bold text-slate-700 hover:bg-baby-100">Fokus area USU</button>
                        </div>
                        <div id="meeting-point-map" class="h-72 w-full overflow-hidden rounded-xl border border-baby-200 bg-slate-100 sm:h-80" aria-label="Peta untuk memilih titik temu COD"></div>
                        <p id="meeting-point-coordinates" class="mt-2 text-xs text-slate-600" aria-live="polite"></p>
                        <input id="latitude-penyerahan" type="hidden" name="latitude_penyerahan" value="{{ old('latitude_penyerahan') }}">
                        <input id="longitude-penyerahan" type="hidden" name="longitude_penyerahan" value="{{ old('longitude_penyerahan') }}">
                        <noscript>
                            <p class="mt-3 rounded-lg bg-amber-50 p-3 text-xs text-amber-800">Aktifkan JavaScript untuk memilih titik COD pada peta.</p>
                        </noscript>
                    </section>
                </div>
            </div>

            {{-- RINGKASAN --}}
            <div class="bg-white border border-baby-100 rounded-2xl p-4 sm:p-5 h-fit">
                <h3 class="font-extrabold mb-3">Ringkasan</h3>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-slate-500">Total</span>
                    <span class="font-extrabold text-baby-700 text-lg">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                </div>
                <p class="text-xs text-slate-500 mt-3 mb-4">Transfer Bank/DANA ditahan admin hingga pesanan selesai. Pembayaran COD diberikan langsung kepada penjual.</p>
                <button type="submit" {{ $checkoutAvailable ? '' : 'disabled' }} class="w-full baby-gradient-btn text-white font-extrabold py-3.5 rounded-xl shadow disabled:cursor-not-allowed disabled:opacity-50">
                    Buat Pesanan →
                </button>
            </div>
        </div>
    </form>
</div>
@endsection