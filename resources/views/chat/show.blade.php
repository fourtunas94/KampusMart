@extends('layouts.app')
@section('title', 'Ruang Chat')

@section('content')
@php $lawan = (auth('web')->id() === $chat->buyer_id) ? $chat->seller : $chat->buyer; @endphp

<div class="max-w-4xl mx-auto px-4 lg:px-8 py-6">
    <div class="bg-white rounded-2xl border border-baby-100 shadow-xs flex flex-col overflow-hidden">
        
        <!-- HEADER RUANG CHAT -->
        <div class="p-4 md:px-6 border-b border-baby-100 bg-baby-50/50 flex flex-wrap justify-between items-center gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('chat.index') }}" class="w-8 h-8 rounded-full bg-white border border-baby-200 text-baby-700 hover:bg-baby-100 flex items-center justify-center text-sm font-bold transition" title="Kembali">
                    ←
                </a>
                <div class="w-10 h-10 rounded-full bg-baby-600 text-white font-extrabold flex items-center justify-center text-sm">
                    {{ strtoupper(substr($lawan->nama_lengkap, 0, 1)) }}
                </div>
                <div>
                    <h2 class="font-extrabold text-base text-slate-900">{{ $lawan->nama_lengkap }}</h2>
                    <p class="text-xs text-slate-500">Terkait: <span class="font-semibold text-baby-700">{{ $chat->product->nama_produk ?? 'Umum' }}</span></p>
                </div>
            </div>

            @if($chat->product)
                <a href="{{ route('catalog.show', $chat->product->id) }}" class="bg-white border border-baby-200 hover:bg-baby-50 text-baby-700 text-xs font-bold px-3.5 py-2 rounded-xl transition">
                    Lihat Produk →
                </a>
            @endif
        </div>

        <!-- AREA PESAN -->
        <div class="flex-1 p-5 overflow-y-auto space-y-3 bg-[#F8FAFC] flex flex-col" style="min-height: 45vh; max-height: 60vh;">
            @forelse($chat->messages as $msg)
                @if($msg->sender_id === auth('web')->id())
                    <div class="self-end baby-gradient-btn text-white px-4 py-2.5 rounded-2xl rounded-br-sm max-w-[85%] sm:max-w-xs md:max-w-md shadow-2xs">
                        <p class="break-words text-sm leading-relaxed">{{ $msg->isi_pesan }}</p>
                        <span class="text-[11px] text-sky-100 block text-right mt-1">{{ $msg->created_at->format('H:i') }}</span>
                    </div>
                @else
                    <div class="self-start bg-white border border-baby-100 text-slate-800 px-4 py-2.5 rounded-2xl rounded-bl-sm max-w-[85%] sm:max-w-xs md:max-w-md shadow-2xs">
                        <p class="break-words text-sm leading-relaxed">{{ $msg->isi_pesan }}</p>
                        <span class="text-[11px] text-slate-400 block text-right mt-1">{{ $msg->created_at->format('H:i') }}</span>
                    </div>
                @endif
            @empty
                <div class="my-auto text-center text-xs text-slate-400">
                    Belum ada pesan. Mulai percakapan sekarang!
                </div>
            @endforelse
        </div>

        <!-- FORM KIRIM PESAN -->
        <div class="p-4 border-t border-baby-100 bg-white">
            <form method="POST" action="{{ route('chat.message', $chat->id) }}" class="flex gap-2.5">
                @csrf
                <input type="text" name="isi_pesan" required placeholder="Ketik pesan..." autocomplete="off"
                       class="min-w-0 flex-1 border border-baby-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-baby-400 bg-baby-50/30">
                <button type="submit" class="shrink-0 baby-gradient-btn text-white px-4 sm:px-6 py-2.5 rounded-xl font-bold text-sm shadow-2xs transition">
                    Kirim
                </button>
            </form>
        </div>

    </div>
</div>
@endsection