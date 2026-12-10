@extends('layouts.admin')

@section('title', 'Notifikasi Admin')

@section('content')
<div class="mx-auto max-w-4xl space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Notifikasi Admin</h2>
            <p class="mt-1 text-sm text-gray-500">Pemberitahuan proses yang memerlukan tinjauan atau tindakan admin.</p>
        </div>
        <form action="{{ route('admin.notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="text-sm font-semibold text-sky-700 hover:underline">Tandai semua terbaca</button>
        </form>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-3">
        @forelse($notifications as $notification)
            <article class="rounded-2xl border bg-white p-4 shadow-sm {{ $notification->is_read ? 'border-sky-100 opacity-75' : 'border-sky-300' }}">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-sm text-gray-900">{{ $notification->judul }}</h3>
                        <p class="mt-1 text-sm text-gray-600">{{ $notification->pesan }}</p>
                        <p class="mt-2 text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        @switch($notification->tipe)
                            @case('produk_menunggu_persetujuan')
                                <a href="{{ route('admin.products.show', $notification->ref_id) }}" class="rounded-lg bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-100">Tinjau Produk</a>
                                @break
                            @case('bukti_transfer_diunggah')
                                <a href="{{ route('admin.transactions.index') }}" class="rounded-lg bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-100">Tinjau Pembayaran</a>
                                @break
                            @case('komplain_diajukan')
                                <a href="{{ route('admin.refunds.index') }}" class="rounded-lg bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-100">Tinjau Komplain</a>
                                @break
                            @case('payout_siap_dicairkan')
                                <a href="{{ route('admin.payouts.index') }}" class="rounded-lg bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-100">Proses Payout</a>
                                @break
                            @case('pengiriman_menunggu_konfirmasi')
                                <a href="{{ route('admin.transactions.index') }}" class="rounded-lg bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-700 hover:bg-sky-100">Konfirmasi Pengiriman</a>
                                @break
                        @endswitch
                        @if(!$notification->is_read)
                            <form action="{{ route('admin.notifications.read', $notification->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-600 hover:bg-gray-50">Tandai dibaca</button>
                            </form>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-sky-100 bg-white p-10 text-center text-sm text-gray-500">
                Belum ada notifikasi admin.
            </div>
        @endforelse
    </div>

    <div>{{ $notifications->links() }}</div>
</div>
@endsection
