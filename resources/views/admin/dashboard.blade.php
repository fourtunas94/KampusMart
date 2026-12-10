@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
            <!-- Judul Halaman -->
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Ringkasan Marketplace</h2>
                <p class="text-xs text-gray-500 mt-0.5">Selamat datang kembali, {{ auth('admin')->user()->nama }}. Kelola verifikasi, produk, dan dana escrow KampusMart.</p>
            </div>

            <!-- 5 KARTU METRIK UTAMA -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <!-- Card 1 -->
                <a href="{{ route('admin.users.index') }}" class="bg-[#0369A1] hover:opacity-95 transition text-white p-5 rounded-xl shadow-sm flex flex-col justify-between">
                    <span class="text-xs font-medium text-sky-100">Verifikasi Akun</span>
                    <div class="mt-3">
                        <div class="text-2xl font-bold">{{ $pendingUsersCount }}</div>
                        <span class="text-[11px] text-sky-200">Polmed & Seller Umum</span>
                    </div>
                </a>

                <!-- Card 2 -->
                <a href="{{ route('admin.products.index') }}" class="bg-[#0284C7] hover:opacity-95 transition text-white p-5 rounded-xl shadow-sm flex flex-col justify-between">
                    <span class="text-xs font-medium text-sky-100">Persetujuan Produk</span>
                    <div class="mt-3">
                        <div class="text-2xl font-bold">{{ $pendingProductsCount }}</div>
                        <span class="text-[11px] text-sky-200">Menunggu tinjauan</span>
                    </div>
                </a>

                <!-- Card 3 -->
                <a href="{{ route('admin.transactions.index') }}" class="bg-[#0EA5E9] hover:opacity-95 transition text-white p-5 rounded-xl shadow-sm flex flex-col justify-between">
                    <span class="text-xs font-medium text-sky-50">Verifikasi Transfer</span>
                    <div class="mt-3">
                        <div class="text-2xl font-bold">{{ $pendingTransactionsCount }}</div>
                        <span class="text-[11px] text-sky-100">Bukti bayar escrow</span>
                    </div>
                </a>

                <!-- Card 4 -->
                <a href="{{ route('admin.refunds.index') }}" class="bg-[#F59E0B] hover:opacity-95 transition text-white p-5 rounded-xl shadow-sm flex flex-col justify-between">
                    <span class="text-xs font-medium text-amber-50">Komplain & Refund</span>
                    <div class="mt-3">
                        <div class="text-2xl font-bold">{{ $pendingRefundsCount }}</div>
                        <span class="text-[11px] text-amber-100">Perlu keputusan admin</span>
                    </div>
                </a>

                <!-- Card 5 -->
                <a href="{{ route('admin.payouts.index') }}" class="bg-[#0D9488] hover:opacity-95 transition text-white p-5 rounded-xl shadow-sm flex flex-col justify-between">
                    <span class="text-xs font-medium text-teal-50">Siap Payout Seller</span>
                    <div class="mt-3">
                        <div class="text-2xl font-bold">Rp {{ number_format($totalEscrow, 0, ',', '.') }}</div>
                        <span class="text-[11px] text-teal-100">Dana escrow siap cair</span>
                    </div>
                </a>
            </div>

            <!-- BAGIAN AKSI CEPAT / KATEGORI MODUL -->
            <div class="bg-white p-6 rounded-2xl border border-sky-100 shadow-xs space-y-5">
                <div class="flex flex-wrap justify-between items-center gap-3">
                    <div class="flex items-center gap-2">
                        <span class="bg-[#0EA5E9] text-white text-xs font-medium px-3.5 py-1.5 rounded-lg">Semua Modul Admin</span>
                        <span class="bg-sky-50 text-[#0284C7] text-xs font-medium px-3.5 py-1.5 rounded-lg">Escrow System</span>
                    </div>
                    <div class="text-xs text-gray-400">Pilih menu di bawah untuk mengelola operasional</div>
                </div>

                <!-- 5 Kartu Modul Detail -->
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    <a href="{{ route('admin.users.index') }}" class="bg-[#F8FAFC] hover:bg-sky-50/70 p-4 rounded-xl border border-sky-100 transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-gray-800">Verifikasi Akun & Biaya</span>
                                <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                            </div>
                            <p class="text-[11px] text-gray-500 leading-relaxed">Setujui pendaftaran Polmed & verifikasi biaya seller umum.</p>
                        </div>
                        <div class="mt-4 pt-2 border-t border-sky-100 text-xs font-semibold text-[#0284C7]">Kelola Akun →</div>
                    </a>

                    <a href="{{ route('admin.products.index') }}" class="bg-[#F8FAFC] hover:bg-sky-50/70 p-4 rounded-xl border border-sky-100 transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-gray-800">Persetujuan Produk</span>
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            </div>
                            <p class="text-[11px] text-gray-500 leading-relaxed">Periksa kelayakan produk yang diunggah oleh penjual.</p>
                        </div>
                        <div class="mt-4 pt-2 border-t border-sky-100 text-xs font-semibold text-[#0284C7]">Cek Produk →</div>
                    </a>

                    <a href="{{ route('admin.transactions.index') }}" class="bg-[#F8FAFC] hover:bg-sky-50/70 p-4 rounded-xl border border-sky-100 transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-gray-800">Transaksi & Transfer</span>
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            </div>
                            <p class="text-[11px] text-gray-500 leading-relaxed">Pantau pesanan dan verifikasi bukti transfer escrow.</p>
                        </div>
                        <div class="mt-4 pt-2 border-t border-sky-100 text-xs font-semibold text-[#0284C7]">Cek Transaksi →</div>
                    </a>

                    <a href="{{ route('admin.payouts.index') }}" class="bg-[#F8FAFC] hover:bg-sky-50/70 p-4 rounded-xl border border-sky-100 transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-gray-800">Payout ke Seller</span>
                                <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                            </div>
                            <p class="text-[11px] text-gray-500 leading-relaxed">Cairkan dana escrow ke rekening penjual setelah diterima.</p>
                        </div>
                        <div class="mt-4 pt-2 border-t border-sky-100 text-xs font-semibold text-[#0284C7]">Proses Payout →</div>
                    </a>

                    <a href="{{ route('admin.refunds.index') }}" class="bg-[#F8FAFC] hover:bg-sky-50/70 p-4 rounded-xl border border-sky-100 transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-gray-800">Refund ke Buyer</span>
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            </div>
                            <p class="text-[11px] text-gray-500 leading-relaxed">Tinjau komplain dan proses pengembalian dana pembeli.</p>
                        </div>
                        <div class="mt-4 pt-2 border-t border-sky-100 text-xs font-semibold text-[#0284C7]">Tinjau Refund →</div>
                    </a>
                </div>

                <!-- GRID BAWAH: TABEL AKTIVITAS TERBARU (KIRI) & ANTREAN VERIFIKASI (KANAN) -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pt-2">
                    
                    <!-- Kolom Kiri (2/3): Tabel Transaksi / Produk Terbaru -->
                    <div class="min-w-0 lg:col-span-2 border border-sky-100 rounded-xl p-4 sm:p-5">
                        <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                            <h3 class="font-bold text-gray-800 text-sm">Pesanan Terbaru</h3>
                            <a href="{{ route('admin.transactions.index') }}" class="text-xs text-[#0284C7] font-semibold hover:underline">Lihat Semua</a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-[620px] w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#0EA5E9] text-white text-xs">
                                        <th class="py-2.5 px-3 rounded-l-lg font-medium">Kode Order</th>
                                        <th class="py-2.5 px-3 font-medium">Pembeli & Penjual</th>
                                        <th class="py-2.5 px-3 font-medium">Status</th>
                                        <th class="py-2.5 px-3 font-medium">Nominal</th>
                                        <th class="py-2.5 px-3 rounded-r-lg font-medium text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 text-xs">
                                    @forelse($recentOrders as $order)
                                        <tr class="hover:bg-sky-50/40">
                                            <td class="py-3 px-3 font-semibold text-[#0284C7]">#{{ $order->kode_order }}</td>
                                            <td class="py-3 px-3 text-gray-600">
                                                <div class="font-medium text-gray-800">{{ $order->buyer->nama_lengkap ?? '-' }}</div>
                                                <div class="text-[11px]">Penjual: {{ $order->seller->nama_lengkap ?? '-' }}</div>
                                            </td>
                                            <td class="py-3 px-3">
                                                <span class="inline-block rounded bg-sky-100 px-2 py-0.5 font-medium capitalize text-sky-700">{{ str_replace('_', ' ', $order->status_pesanan) }}</span>
                                                <div class="mt-1 text-[11px] capitalize text-gray-500">{{ str_replace('_', ' ', $order->status_pembayaran) }}</div>
                                            </td>
                                            <td class="py-3 px-3 font-semibold text-gray-800">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                            <td class="py-3 px-3 text-right">
                                                <a href="{{ route('admin.transactions.index') }}" class="inline-block rounded bg-[#0EA5E9] px-2.5 py-1 text-[11px] text-white hover:opacity-90">Tinjau</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-8 px-3 text-center text-gray-500">Belum ada pesanan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kolom Kanan (1/3): Antrean Prioritas -->
                    <div class="border border-sky-100 rounded-xl p-4 sm:p-5 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-gray-800 text-sm mb-4">Perlu Tindakan Segera</h3>
                            <div class="space-y-3">
                                @if($pendingUsersCount > 0)
                                    <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between gap-3 rounded-lg bg-sky-50/60 p-3 transition hover:bg-sky-100/70">
                                        <span class="min-w-0">
                                            <span class="block text-xs font-bold text-gray-800">Verifikasi Akun</span>
                                            <span class="block text-[11px] text-gray-500">Akun menunggu pemeriksaan</span>
                                        </span>
                                        <span class="shrink-0 rounded-md bg-white px-2.5 py-1 text-xs font-bold text-[#0284C7] shadow-2xs">{{ $pendingUsersCount }}</span>
                                    </a>
                                @endif
                                @if($pendingProductsCount > 0)
                                    <a href="{{ route('admin.products.index') }}" class="flex items-center justify-between gap-3 rounded-lg bg-sky-50/60 p-3 transition hover:bg-sky-100/70">
                                        <span class="min-w-0">
                                            <span class="block text-xs font-bold text-gray-800">Persetujuan Produk</span>
                                            <span class="block text-[11px] text-gray-500">Produk baru perlu ditinjau</span>
                                        </span>
                                        <span class="shrink-0 rounded-md bg-white px-2.5 py-1 text-xs font-bold text-amber-600 shadow-2xs">{{ $pendingProductsCount }}</span>
                                    </a>
                                @endif
                                @if($pendingTransactionsCount > 0)
                                    <a href="{{ route('admin.transactions.index') }}" class="flex items-center justify-between gap-3 rounded-lg bg-sky-50/60 p-3 transition hover:bg-sky-100/70">
                                        <span class="min-w-0">
                                            <span class="block text-xs font-bold text-gray-800">Verifikasi Transfer</span>
                                            <span class="block text-[11px] text-gray-500">Bukti pembayaran masuk</span>
                                        </span>
                                        <span class="shrink-0 rounded-md bg-white px-2.5 py-1 text-xs font-bold text-[#0284C7] shadow-2xs">{{ $pendingTransactionsCount }}</span>
                                    </a>
                                @endif
                                @if($pendingRefundsCount > 0)
                                    <a href="{{ route('admin.refunds.index') }}" class="flex items-center justify-between gap-3 rounded-lg bg-sky-50/60 p-3 transition hover:bg-sky-100/70">
                                        <span class="min-w-0">
                                            <span class="block text-xs font-bold text-gray-800">Komplain & Refund</span>
                                            <span class="block text-[11px] text-gray-500">Menunggu keputusan admin</span>
                                        </span>
                                        <span class="shrink-0 rounded-md bg-white px-2.5 py-1 text-xs font-bold text-rose-600 shadow-2xs">{{ $pendingRefundsCount }}</span>
                                    </a>
                                @endif
                                @if($pendingUsersCount + $pendingProductsCount + $pendingTransactionsCount + $pendingRefundsCount === 0)
                                    <p class="rounded-lg bg-emerald-50 p-3 text-xs text-emerald-700">Tidak ada antrean yang memerlukan tindakan saat ini.</p>
                                @endif
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-sky-100 text-right">
                            <a href="{{ route('admin.transactions.index') }}" class="text-xs font-semibold text-gray-600 hover:text-[#0284C7]">Lihat Semua Antrean &gt;</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
@endsection
