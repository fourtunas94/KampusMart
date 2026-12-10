@extends('layouts.app')
@section('title', 'Pesanan Masuk')

@section('content')
<div class="max-w-5xl mx-auto px-4 lg:px-8 py-8">
    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-baby-100 shadow-xs">
        <div class="mb-5">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">Pesanan Masuk (Sebagai Penjual)</h2>
            <p class="text-xs text-slate-500 mt-0.5">Konfirmasi pesanan masuk, kirim barang, dan pantau status pencairan dana Anda.</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-3.5 rounded-xl mb-4 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 p-3.5 rounded-xl mb-4 text-sm">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-3.5 rounded-xl mb-4 text-sm space-y-1">
                @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
            </div>
        @endif

        <div class="space-y-4">
            @forelse($orders as $order)
                <div class="border border-baby-100 bg-baby-50/30 rounded-xl p-4 sm:p-5 hover:border-baby-200 transition">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 mb-3 border-b border-baby-100 pb-3">
                        <div>
                            <p class="font-bold text-baby-700 text-base">#{{ $order->kode_order }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Pembeli: <span class="font-medium text-slate-700">{{ $order->buyer->nama_lengkap }}</span> |
                                Metode: <span class="uppercase font-semibold text-baby-700">{{ $order->payment?->kanal_pembayaran === 'dana' ? 'DANA' : $order->metode_pembayaran }}</span>
                                ({{ $order->metode_penyerahan }})
                            </p>
                        </div>
                        <div class="text-left sm:text-right">
                            @if($order->status_pesanan === 'menunggu_konfirmasi_penjual')
                                <span class="bg-amber-100 text-amber-700 px-2.5 py-1 rounded-md text-xs font-medium">Perlu Konfirmasi</span>
                            @elseif($order->status_pesanan === 'diproses')
                                <span class="bg-baby-100 text-baby-700 px-2.5 py-1 rounded-md text-xs font-medium">Diproses</span>
                            @elseif($order->status_pesanan === 'dikirim')
                                <span class="bg-indigo-100 text-indigo-700 px-2.5 py-1 rounded-md text-xs font-medium">Dikirim</span>
                            @elseif($order->status_pesanan === 'diterima')
                                <span class="bg-teal-100 text-teal-700 px-2.5 py-1 rounded-md text-xs font-medium">Diterima Pembeli</span>
                            @elseif($order->status_pesanan === 'selesai')
                                <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-md text-xs font-medium">Selesai</span>
                            @elseif($order->status_pesanan === 'dibatalkan')
                                <span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-md text-xs font-medium">Dibatalkan</span>
                            @elseif($order->status_pesanan === 'kedaluwarsa')
                                <span class="bg-gray-100 text-gray-700 px-2.5 py-1 rounded-md text-xs font-medium">Kedaluwarsa</span>
                            @endif
                        </div>
                    </div>

                    @if(in_array($order->status_pesanan, ['diproses', 'dikirim', 'diterima', 'selesai']))
                        <div class="mb-3 flex justify-end">
                            <a href="{{ route('orders.chat', $order->id) }}" class="inline-flex items-center gap-2 rounded-lg bg-baby-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-baby-700">
                                💬 Chat Pembeli
                            </a>
                        </div>
                    @endif

                    @if($order->metode_pembayaran === 'cod' && $order->lokasi_penyerahan)
                        <div class="mb-3 rounded-xl border border-baby-200 bg-white p-3 text-sm">
                            <p class="font-bold text-slate-800">Titik temu COD: {{ $order->lokasi_penyerahan }}</p>
                            @if($order->latitude_penyerahan && $order->longitude_penyerahan)
                                <a href="https://www.openstreetmap.org/?mlat={{ $order->latitude_penyerahan }}&mlon={{ $order->longitude_penyerahan }}#map=17/{{ $order->latitude_penyerahan }}/{{ $order->longitude_penyerahan }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-block text-xs font-semibold text-baby-700 underline underline-offset-2">Buka titik di peta →</a>
                            @endif
                        </div>
                    @endif

                    <div class="text-sm text-slate-700 mb-3 space-y-1">
                        @foreach($order->items as $item)
                            <p>• <span class="font-medium">{{ $item->product->nama_produk ?? 'Produk' }}</span> ({{ $item->qty }}x): <span class="font-semibold text-slate-900">Rp {{ number_format($item->harga_transaksi, 0, ',', '.') }}</span></p>
                        @endforeach
                    </div>

                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mt-3 pt-3 border-t border-baby-100">
                        <p class="font-bold text-slate-900">Total: <span class="text-baby-700">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span></p>

                        @if($order->status_pesanan === 'menunggu_konfirmasi_penjual')
                            <div class="flex flex-col sm:flex-row gap-2">
                                <form method="POST" action="{{ route('orders.accept', $order->id) }}">
                                    @csrf
                                    <button type="submit" class="w-full sm:w-auto bg-emerald-600 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-emerald-700">Terima Pesanan</button>
                                </form>
                                <form method="POST" action="{{ route('orders.reject', $order->id) }}" onsubmit="return confirm('Yakin ingin menolak pesanan ini?')">
                                    @csrf
                                    <button type="submit" class="w-full sm:w-auto bg-red-600 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-red-700">Tolak</button>
                                </form>
                            </div>
                        @endif
                    </div>

                    {{-- ALUR TRANSFER --}}
                    @if($order->metode_pembayaran === 'transfer' && in_array($order->status_pesanan, ['diproses', 'dikirim', 'diterima', 'selesai']))
                        <div class="mt-3 p-3.5 bg-white rounded-xl border border-baby-100 text-sm w-full space-y-2">
                            <p class="font-semibold text-xs text-slate-700">
                                Status Pembayaran: <span class="capitalize text-baby-700">{{ str_replace('_', ' ', $order->status_pembayaran) }}</span>
                                | Escrow: <span class="capitalize text-indigo-700">{{ str_replace('_', ' ', $order->escrow_status) }}</span>
                            </p>

                            @if($order->status_pesanan === 'diproses')
                                @if($order->status_pembayaran === 'belum_bayar')
                                    <p class="text-slate-500 text-xs">Menunggu pembeli mengunggah bukti transfer.</p>
                                @elseif($order->status_pembayaran === 'menunggu_verifikasi')
                                    <p class="text-amber-700 text-xs font-medium">Pembeli telah mengunggah bukti transfer. Menunggu verifikasi Admin.</p>
                                @elseif($order->status_pembayaran === 'ditolak')
                                    <p class="text-red-600 text-xs">Bukti transfer ditolak Admin. Menunggu pembeli mengunggah ulang.</p>
                                @elseif($order->status_pembayaran === 'dibayar' && $order->escrow_status === 'dana_ditahan')
                                    <div class="p-3 bg-baby-50 border border-baby-200 rounded-xl">
                                        <p class="text-xs font-semibold text-baby-800 mb-2">Dana sudah ditahan Admin. Silakan kirim barang dan unggah bukti pengiriman:</p>
                                        <form method="POST" action="{{ route('orders.ship', $order->id) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2 items-start sm:items-center">
                                            @csrf
                                            <input type="file" name="bukti_kirim_seller" accept="image/*" required class="text-xs border border-baby-200 rounded-lg p-1.5 bg-white">
                                            <button type="submit" class="baby-gradient-btn text-white px-4 py-2 rounded-lg text-xs font-semibold">Tandai Barang Dikirim</button>
                                        </form>
                                    </div>
                                @endif
                            @elseif($order->status_pesanan === 'dikirim')
                                <p class="text-indigo-700 text-xs font-medium">Barang sudah dikirim. Menunggu konfirmasi penerimaan dari pembeli.</p>
                            @elseif($order->status_pesanan === 'diterima')
                                <p class="text-teal-700 text-xs font-medium">
                                    Pembeli sudah mengonfirmasi penerimaan.
                                    @if($order->payout) Status pencairan dana: <strong>{{ $order->payout->status }}</strong>. @endif
                                </p>
                            @elseif($order->status_pesanan === 'selesai' && $order->payout)
                                <p class="text-emerald-700 text-xs font-medium">
                                    Pencairan dana: <strong>{{ $order->payout->status }}</strong> (Rp {{ number_format($order->payout->nominal, 0, ',', '.') }}).
                                </p>
                            @endif
                        </div>
                    @endif

                    {{-- KONFIRMASI COD --}}
                    @if($order->status_pesanan === 'diproses' && $order->metode_pembayaran === 'cod')
                        <div class="mt-3 p-3.5 bg-amber-50 border border-amber-200 rounded-xl text-sm">
                            <p class="font-bold text-xs text-amber-800 mb-1.5">Pembayaran COD (Tunai)</p>
                            @if($order->payment?->cod_seller_confirmed_at)
                                <p class="text-emerald-700 text-xs font-medium">✓ Anda sudah mengonfirmasi bahwa uang telah diterima.</p>
                            @else
                                <p class="text-slate-600 text-xs mb-2">Konfirmasikan setelah bertemu pembeli dan menerima uang pembayaran.</p>
                                <form method="POST" action="{{ route('payments.cod.seller', $order->id) }}" onsubmit="return confirm('Apakah uang pembayaran COD sudah benar-benar diterima?')">
                                    @csrf
                                    <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-emerald-700">Konfirmasi Uang Diterima</button>
                                </form>
                            @endif
                            @if($order->payment?->cod_buyer_confirmed_at)
                                <p class="text-emerald-700 text-xs mt-2 font-medium">✓ Pembeli sudah mengonfirmasi barang diterima dan pembayaran diberikan.</p>
                            @else
                                <p class="text-slate-500 text-xs mt-2">Menunggu konfirmasi pembeli.</p>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-center text-slate-500 py-8 text-sm">Belum ada pesanan masuk.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection