@extends('layouts.app')
@section('title', 'Pesan Saya')

@section('content')
<div class="max-w-3xl mx-auto px-4 lg:px-8 py-8">
    <div class="bg-white p-6 rounded-2xl border border-baby-100 shadow-xs">
        <div class="mb-5">
            <h2 class="text-xl font-extrabold text-slate-900">Pesan Saya</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftar percakapan Anda dengan pembeli maupun penjual di KampusMart.</p>
        </div>

        <div class="divide-y divide-baby-100">
            @forelse($chats as $c)
                @php
                    $lawan = (auth('web')->id() === $c->buyer_id) ? $c->seller : $c->buyer;
                    $unread = $c->messages()->where('sender_id', '!=', auth('web')->id())->where('is_read', false)->count();
                @endphp
                <a href="{{ route('chat.show', $c->id) }}" class="flex items-center justify-between gap-4 py-4 px-3 rounded-xl hover:bg-baby-50/70 transition group">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-11 h-11 rounded-full bg-baby-100 text-baby-700 font-extrabold flex items-center justify-center shrink-0 text-sm group-hover:bg-baby-600 group-hover:text-white transition">
                            {{ strtoupper(substr($lawan->nama_lengkap, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-900 text-sm group-hover:text-baby-700 transition">{{ $lawan->nama_lengkap }}</p>
                            <p class="text-xs text-baby-600 font-semibold mt-0.5">Produk: {{ $c->product->nama_produk ?? 'Umum' }}</p>
                            <p class="text-xs text-slate-500 truncate max-w-sm mt-1">{{ $c->lastMessage->isi_pesan ?? 'Belum ada pesan' }}</p>
                        </div>
                    </div>

                    @if($unread > 0)
                        <span class="bg-baby-600 text-white text-xs font-bold px-2.5 py-1 rounded-full shrink-0 shadow-2xs">
                            {{ $unread }}
                        </span>
                    @endif
                </a>
            @empty
                <div class="text-center py-12">
                    <p class="text-slate-500 text-sm">Belum ada obrolan.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection