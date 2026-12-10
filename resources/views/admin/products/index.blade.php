@extends('layouts.admin')

@section('title', 'Persetujuan Produk')

@section('content')
<div class="space-y-6">
            <!-- Judul Halaman -->
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Persetujuan Produk</h2>
                <p class="text-xs text-gray-500 mt-0.5">Periksa kelayakan dan setujui produk yang diunggah oleh penjual sebelum tampil di katalog.</p>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Card Tabel -->
            <div class="bg-white p-3 sm:p-6 rounded-2xl border border-sky-100 shadow-xs">
                <div class="overflow-x-auto">
                    <table class="min-w-[720px] w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="bg-[#0EA5E9] text-white text-xs uppercase">
                                <th class="px-4 py-3 rounded-l-lg font-medium">Produk</th>
                                <th class="px-4 py-3 font-medium">Penjual</th>
                                <th class="px-4 py-3 font-medium">Harga</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                                <th class="px-4 py-3 rounded-r-lg font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($products as $p)
                            <tr class="hover:bg-sky-50/40 transition">
                                <td class="px-4 py-3.5">
                                    <div class="font-semibold text-gray-800">{{ $p->nama_produk }}</div>
                                    <div class="text-gray-500 text-xs">{{ $p->category->nama ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3.5 font-medium text-gray-700">{{ $p->seller->nama_lengkap }}</td>
                                <td class="px-4 py-3.5 font-bold text-gray-900">Rp {{ number_format($p->harga_awal, 0, ',', '.') }}</td>
                                <td class="px-4 py-3.5">
                                    @if($p->status === 'menunggu_persetujuan')
                                        <span class="bg-amber-100 text-amber-700 px-2.5 py-1 rounded-md text-xs font-medium">Menunggu</span>
                                    @elseif($p->status === 'tersedia')
                                        <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-md text-xs font-medium">Tersedia</span>
                                    @elseif($p->status === 'ditolak')
                                        <span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-md text-xs font-medium">Ditolak</span>
                                    @else
                                        <span class="bg-gray-200 text-gray-700 px-2.5 py-1 rounded-md text-xs font-medium capitalize">{{ $p->status }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <a href="{{ route('admin.products.show', $p->id) }}" class="inline-block bg-[#0EA5E9] hover:bg-[#0284C7] text-white px-3.5 py-1.5 rounded-lg text-xs font-medium transition">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-gray-500 text-sm">Belum ada produk yang diunggah.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
@endsection
