@extends('layouts.admin')

@section('title', 'Pemantauan Transaksi')

@section('content')
<div class="space-y-6">
            <!-- Judul Halaman -->
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Pemantauan Transaksi & Verifikasi Pembayaran</h2>
                <p class="text-xs text-gray-500 mt-0.5">Pantau seluruh transaksi pesanan dan verifikasi bukti transfer escrow dari pembeli.</p>
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Card Tabel -->
            <div class="bg-white p-3 sm:p-6 rounded-2xl border border-sky-100 shadow-xs">
                <div class="overflow-x-auto">
                    <table class="min-w-[1080px] w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="bg-[#0EA5E9] text-white text-xs uppercase">
                                <th class="px-4 py-3 rounded-l-lg font-medium">Kode Order</th>
                                <th class="px-4 py-3 font-medium">Pembeli / Penjual</th>
                                <th class="px-4 py-3 font-medium">Total</th>
                                <th class="px-4 py-3 font-medium">Metode</th>
                                <th class="px-4 py-3 font-medium">Status Pesanan</th>
                                <th class="px-4 py-3 font-medium">Bayar / Escrow</th>
                                <th class="px-4 py-3 font-medium">Konfirmasi Pengiriman</th>
                                <th class="px-4 py-3 rounded-r-lg font-medium">Verifikasi Transfer</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($orders as $order)
                            <tr class="hover:bg-sky-50/40 transition align-top">
                                <td class="px-4 py-3.5 font-semibold text-[#0284C7]">
                                    #{{ $order->kode_order }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-medium text-gray-800">{{ $order->buyer->nama_lengkap }} <span class="text-[11px] text-gray-400">(Pembeli)</span></div>
                                    <div class="text-gray-500 text-xs">{{ $order->seller->nama_lengkap }} <span class="text-[11px] text-gray-400">(Penjual)</span></div>
                                </td>
                                <td class="px-4 py-3.5 font-bold text-gray-900">
                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="uppercase text-xs font-semibold bg-sky-50 text-[#0284C7] px-2.5 py-1 rounded-md">
                                        {{ $order->payment?->kanal_pembayaran === 'dana' ? 'DANA' : $order->metode_pembayaran }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="capitalize text-xs font-medium bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md">
                                        {{ str_replace('_', ' ', $order->status_pesanan) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="capitalize text-xs font-semibold text-gray-800">
                                        {{ str_replace('_', ' ', $order->status_pembayaran) }}
                                    </div>
                                    <div class="text-[11px] text-gray-500 capitalize mt-0.5">
                                        Escrow: <span class="font-medium text-gray-700">{{ str_replace('_', ' ', $order->escrow_status) }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($order->metode_penyerahan === 'pengiriman' && $order->status_pesanan === 'dikirim' && $order->escrow_status === 'dana_ditahan')
                                        @if($order->bukti_kirim_seller)
                                            <a href="{{ Storage::url($order->bukti_kirim_seller) }}" target="_blank" class="mb-2 inline-block text-xs font-medium text-sky-700 underline">
                                                Lihat Bukti Pengiriman
                                            </a>
                                        @endif
                                        @if($order->delivery_confirmed_at)
                                            <p class="text-xs font-medium text-emerald-700">Barang sampai dikonfirmasi admin</p>
                                            <p class="mt-1 text-[11px] text-gray-500">Tenggat respons: {{ $order->auto_complete_at?->format('d/m/Y H:i') }}</p>
                                        @elseif($order->refund)
                                            <span class="text-xs text-amber-700">Menunggu penyelesaian komplain</span>
                                        @else
                                            <form method="POST" action="{{ route('admin.orders.confirm-delivery', $order->id) }}">
                                                @csrf
                                                <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-emerald-700">
                                                    Konfirmasi Barang Sampai
                                                </button>
                                                <p class="mt-1 text-[11px] text-gray-500">Memulai tenggat respons pembeli 24 jam.</p>
                                            </form>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($order->metode_pembayaran === 'transfer' && $order->payment?->bukti_transfer)
                                        <a href="{{ Storage::url($order->payment->bukti_transfer) }}" target="_blank"
                                           class="inline-flex items-center gap-1.5 bg-sky-50 hover:bg-sky-100 text-[#0284C7] border border-sky-200 px-2.5 py-1 rounded-lg text-xs font-medium transition mb-2">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            <span>Lihat Bukti Transfer</span>
                                        </a>
                                    @endif

                                    @if(
                                        $order->metode_pembayaran === 'transfer' &&
                                        $order->status_pesanan === 'diproses' &&
                                        $order->status_pembayaran === 'menunggu_verifikasi'
                                    )
                                        <div class="space-y-2 mt-1">
                                            <form method="POST" action="{{ route('admin.payments.confirm', $order->id) }}">
                                                @csrf
                                                <button type="submit" class="w-full bg-[#0EA5E9] hover:bg-[#0284C7] text-white px-3 py-1.5 rounded-lg text-xs font-medium transition shadow-xs">
                                                    Verifikasi & Tahan Dana
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.payments.reject', $order->id) }}" class="flex gap-1.5">
                                                @csrf
                                                <input type="text" name="catatan_penolakan" required minlength="5"
                                                       placeholder="Alasan penolakan..."
                                                       class="border border-gray-300 rounded-lg px-2.5 py-1 text-xs w-40 focus:outline-none focus:border-red-500">
                                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg text-xs font-medium transition">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @elseif(!($order->metode_pembayaran === 'transfer' && $order->payment?->bukti_transfer))
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-gray-500 text-sm">Belum ada transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
@endsection
