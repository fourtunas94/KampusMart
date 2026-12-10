@extends('layouts.admin')

@section('title', 'Refund dan Komplain')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Refund ke Buyer</h2>
        <p class="mt-1 text-sm text-gray-500">Tinjau komplain dan proses pengembalian dana escrow kepada pembeli.</p>
    </div>

    @if(session('success'))
        <div class="flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            <svg class="h-5 w-5 shrink-0 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <svg class="h-5 w-5 shrink-0 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('admin.refunds.index') }}" class="rounded-2xl border border-sky-100 bg-white p-4 shadow-sm">
        <div class="grid gap-3 lg:grid-cols-[minmax(0,1fr)_220px_auto]">
            <label class="block text-xs font-semibold text-slate-600">
                Cari pengajuan
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Nomor order, nama, atau email buyer"
                       class="mt-1.5 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm font-normal text-slate-800 placeholder:text-slate-400 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
            </label>
            <label class="block text-xs font-semibold text-slate-600">
                Status
                <select name="status" class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm font-normal text-slate-800 focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    <option value="all" @selected(request('status', 'all') === 'all')>Semua status</option>
                    <option value="diajukan" @selected(request('status') === 'diajukan')>Diajukan</option>
                    <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
                    <option value="ditransfer" @selected(request('status') === 'ditransfer')>Ditransfer</option>
                    <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
                </select>
            </label>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700 lg:flex-none">
                    Cari
                </button>
                <a href="{{ route('admin.refunds.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </div>
    </form>

    @if($refunds->total() > 0)
        <p class="text-xs text-slate-500">
            Menampilkan {{ $refunds->firstItem() }}-{{ $refunds->lastItem() }} dari {{ $refunds->total() }} pengajuan
        </p>
    @endif

    <div class="space-y-4">
        @forelse($refunds as $r)
            @php
                $buyerBank = optional($r->buyer)->bankAccount;
                $buyerBankName = optional($buyerBank)->nama_bank;
                $buyerBankNumber = optional($buyerBank)->nomor_rekening;
                $buyerBankHolder = optional($buyerBank)->nama_pemilik;
                $hasBuyerBankDestination = filled($buyerBankName) && filled($buyerBankNumber) && filled($buyerBankHolder);
                $buyerDanaNumber = optional($buyerBank)->nomor_dana;
                $buyerDanaHolder = optional($buyerBank)->nama_pemilik_dana;
                $hasBuyerDanaDestination = filled($buyerDanaNumber) && filled($buyerDanaHolder);
                $hasBuyerDestination = $hasBuyerBankDestination || $hasBuyerDanaDestination;
            @endphp

            <article class="overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-sm">
                <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/70 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Order</p>
                        <h3 class="mt-0.5 break-words text-base font-bold text-sky-700">#{{ $r->order->kode_order ?? '-' }}</h3>
                        <p class="mt-1 text-sm text-slate-600">
                            Pembeli: <span class="font-medium text-slate-800">{{ $r->buyer->nama_lengkap ?? '-' }}</span>
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                        <span class="rounded-lg bg-sky-100 px-3 py-1.5 text-sm font-bold text-sky-800">
                            Rp {{ number_format($r->nominal, 0, ',', '.') }}
                        </span>
                        @if($r->status === 'diajukan')
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">Diajukan</span>
                        @elseif(in_array($r->status, ['ditolak', 'rejected']))
                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Ditolak</span>
                        @elseif(in_array($r->status, ['ditransfer', 'disetujui', 'selesai', 'approved']))
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">{{ ucfirst($r->status) }}</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ ucfirst($r->status) }}</span>
                        @endif
                    </div>
                </div>

                <div class="grid gap-3 p-4 sm:grid-cols-2 sm:p-5 xl:grid-cols-3">
                    <section class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                        <h4 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tujuan Refund</h4>
                        <div class="mt-2 space-y-3 text-sm">
                            @if($r->metode_transfer_balik)
                                <div>
                                    <p class="font-semibold text-slate-800">
                                        {{ $r->metode_transfer_balik === 'dana' ? 'DANA' : 'Transfer Bank — ' . ($r->bank_tujuan_balik ?? '-') }}
                                    </p>
                                    <p class="mt-0.5 break-all font-mono text-slate-700">{{ $r->nomor_rekening_tujuan_balik ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">a.n. {{ $r->nama_pemilik_tujuan_balik ?? '-' }}</p>
                                </div>
                            @elseif($r->status === 'diajukan')
                                @if($hasBuyerBankDestination)
                                    <div>
                                        <p class="font-semibold text-slate-800">Transfer Bank — {{ $buyerBankName }}</p>
                                        <p class="mt-0.5 break-all font-mono text-slate-700">{{ $buyerBankNumber }}</p>
                                        <p class="text-xs text-slate-500">a.n. {{ $buyerBankHolder }}</p>
                                    </div>
                                @endif
                                @if($hasBuyerDanaDestination)
                                    <div>
                                        <p class="font-semibold text-slate-800">DANA</p>
                                        <p class="mt-0.5 break-all font-mono text-slate-700">{{ $buyerDanaNumber }}</p>
                                        <p class="text-xs text-slate-500">a.n. {{ $buyerDanaHolder }}</p>
                                    </div>
                                @endif
                                @unless($hasBuyerDestination)
                                    <p class="text-sm leading-relaxed text-amber-700">Buyer belum mengisi rekening bank atau DANA di Profil.</p>
                                @endunless
                            @else
                                <p class="text-sm text-slate-400">Belum ada tujuan transfer.</p>
                            @endif
                        </div>
                    </section>

                    <section class="rounded-xl border border-slate-200 p-3.5">
                        <h4 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Detail Komplain</h4>
                        <p class="mt-2 text-sm font-semibold capitalize text-slate-800">{{ str_replace('_', ' ', $r->alasan) }}</p>
                        <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $r->deskripsi_alasan ?: 'Tidak ada keterangan tambahan.' }}</p>
                        <div class="mt-3">
                            @if($r->complaint && $r->complaint->bukti)
                                <a href="{{ Storage::url($r->complaint->bukti) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-lg border border-sky-200 bg-sky-50 px-3 py-2 text-xs font-semibold text-sky-700 transition hover:bg-sky-100">
                                    <span>Lihat Bukti Komplain</span>
                                    <span aria-hidden="true">↗</span>
                                </a>
                            @else
                                <span class="text-xs text-slate-400">Tidak ada bukti komplain.</span>
                            @endif
                        </div>
                    </section>

                    @if($r->metode_transfer_balik || $r->bukti_transfer_balik)
                        <section class="rounded-xl border border-emerald-100 bg-emerald-50/50 p-3.5">
                            <h4 class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Bukti Pengembalian</h4>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">Periksa bukti transfer refund yang dicatat admin.</p>
                            @if($r->bukti_transfer_balik)
                                <a href="{{ Storage::url($r->bukti_transfer_balik) }}" target="_blank" rel="noopener" class="mt-3 inline-flex items-center gap-2 rounded-lg border border-emerald-200 bg-white px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50">
                                    Lihat Bukti Transfer
                                    <span aria-hidden="true">↗</span>
                                </a>
                            @endif
                        </section>
                    @endif
                </div>

                @if($r->status === 'diajukan')
                    <div class="border-t border-slate-100 px-4 py-4 sm:px-5">
                        <h4 class="mb-3 text-sm font-semibold text-slate-800">Tinjau Pengajuan</h4>
                        @if($r->catatan_admin)
                            <p class="mb-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs leading-relaxed text-amber-800">
                                Catatan penolakan sebelumnya: {{ $r->catatan_admin }}
                            </p>
                        @endif
                        <div class="grid gap-3 lg:grid-cols-2">
                            <section class="rounded-xl border border-sky-100 bg-sky-50/50 p-3.5 sm:p-4">
                                <h5 class="mb-3 text-sm font-semibold text-sky-900">Setujui dan transfer</h5>
                                <form action="{{ route('admin.refunds.approve', $r->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                    @csrf
                                    @if($hasBuyerBankDestination && $hasBuyerDanaDestination)
                                        <label class="block text-xs font-medium text-slate-700">
                                            Metode transfer
                                            <select name="metode_transfer_balik" required class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                                                <option value="bank_transfer">Transfer Bank</option>
                                                <option value="dana">DANA</option>
                                            </select>
                                        </label>
                                    @elseif($hasBuyerDanaDestination)
                                        <input type="hidden" name="metode_transfer_balik" value="dana">
                                        <p class="text-xs font-medium text-slate-600">Metode: DANA</p>
                                    @elseif($hasBuyerBankDestination)
                                        <input type="hidden" name="metode_transfer_balik" value="bank_transfer">
                                        <p class="text-xs font-medium text-slate-600">Metode: Transfer Bank</p>
                                    @endif

                                    @if($hasBuyerDestination)
                                        <label class="block text-xs font-medium text-slate-700">
                                            Bukti transfer
                                            <input type="file" name="bukti_transfer_balik" accept="image/*" required class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white p-2 text-xs text-slate-600 file:mr-3 file:rounded-md file:border-0 file:bg-sky-100 file:px-3 file:py-1.5 file:font-semibold file:text-sky-800">
                                        </label>
                                        <input type="text" name="catatan_admin" placeholder="Catatan (opsional)" class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
                                        <button type="submit" class="w-full rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700">
                                            Setujui & Transfer
                                        </button>
                                    @else
                                        <p class="rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs leading-relaxed text-amber-800">
                                            Buyer harus mengisi rekening bank atau DANA di Profil sebelum refund dapat ditransfer.
                                        </p>
                                    @endif
                                </form>
                            </section>

                            <section class="rounded-xl border border-red-100 bg-red-50/40 p-3.5 sm:p-4">
                                <h5 class="mb-3 text-sm font-semibold text-red-900">Tolak pengajuan</h5>
                                <form action="{{ route('admin.refunds.reject', $r->id) }}" method="POST" class="space-y-3">
                                    @csrf
                                    <label class="block text-xs font-medium text-slate-700">
                                        Alasan penolakan
                                        <input type="text" name="catatan_admin" placeholder="Jelaskan alasan (min. 5 karakter)" minlength="5" required class="mt-1.5 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-100">
                                    </label>
                                    <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                                        Tolak Refund
                                    </button>
                                </form>
                            </section>
                        </div>
                    </div>
                @else
                    <div class="flex flex-col gap-3 border-t border-slate-100 px-4 py-4 sm:flex-row sm:items-start sm:justify-between sm:px-5">
                        <div class="min-w-0 flex-1">
                            <h4 class="text-xs font-semibold uppercase tracking-wide text-slate-500">Catatan Admin</h4>
                            <p class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $r->catatan_admin ?: 'Tidak ada catatan.' }}</p>
                        </div>

                        @if($r->status === 'ditolak')
                            <div class="w-full space-y-2 sm:w-64 sm:shrink-0">
                                @if($r->complaint && $r->complaint->status !== 'selesai')
                                    <form action="{{ route('admin.refunds.reject', $r->id) }}" method="POST" class="space-y-2 rounded-xl border border-amber-200 bg-amber-50 p-3">
                                        @csrf
                                        <p class="text-xs font-medium text-amber-800">Status komplain belum selesai.</p>
                                        <input type="text" name="catatan_admin" value="{{ old('catatan_admin', $r->catatan_admin) }}" minlength="5" required class="block w-full rounded-lg border border-amber-200 bg-white px-3 py-2 text-xs focus:border-amber-500 focus:outline-none">
                                        <button type="submit" class="w-full rounded-lg bg-amber-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-amber-700">
                                            Selesaikan Komplain
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.refunds.reopen', $r->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Buka kembali pengajuan refund ini untuk ditinjau admin?')" class="w-full rounded-lg border border-sky-200 bg-sky-50 px-3 py-2.5 text-sm font-semibold text-sky-700 transition hover:bg-sky-100">
                                        Tinjau Ulang Refund
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endif
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-sky-200 bg-white px-6 py-12 text-center">
                @if(request('q') || request('status', 'all') !== 'all')
                    <p class="text-sm font-semibold text-slate-700">Tidak ada refund yang cocok</p>
                    <p class="mt-1 text-xs text-slate-500">Coba ubah kata pencarian atau filter status.</p>
                @else
                    <p class="text-sm font-semibold text-slate-700">Belum ada pengajuan refund</p>
                    <p class="mt-1 text-xs text-slate-500">Pengajuan komplain dan refund dari pembeli akan muncul di sini.</p>
                @endif
            </div>
        @endforelse
    </div>

    @if($refunds->hasPages())
        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
            {{ $refunds->links() }}
        </div>
    @endif
</div>
@endsection
