@extends('layouts.app')
@section('title', 'Notifikasi')

@section('content')
<div class="max-w-3xl mx-auto px-4 lg:px-8 py-10">
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-5">
        <h1 class="text-2xl font-extrabold">Notifikasi</h1>
        <form action="{{ route('notifications.read-all') }}" method="POST">
            @csrf
            <button class="text-sm font-bold text-baby-700 hover:underline">Tandai semua terbaca</button>
        </form>
    </div>

    <div class="space-y-3">
        @forelse($notifications as $n)
            <a href="{{ route('notifications.read', $n->id) }}" onclick="event.preventDefault(); this.querySelector('form')?.submit();"
               class="block bg-white border rounded-2xl p-4 transition hover:shadow {{ $n->is_read ? 'border-baby-100 opacity-70' : 'border-baby-300 shadow-sm' }}">
                <div class="flex justify-between items-start gap-3">
                    <div>
                        <p class="font-bold text-sm">{{ $n->judul }}</p>
                        <p class="text-sm text-slate-600 mt-1">{{ $n->pesan }}</p>
                        <p class="text-xs text-slate-400 mt-2">{{ $n->created_at->diffForHumans() }}</p>
                    </div>
                    @if(!$n->is_read)
                        <span class="w-2.5 h-2.5 rounded-full bg-baby-500 shrink-0 mt-1"></span>
                    @endif
                </div>
                <form action="{{ route('notifications.read', $n->id) }}" method="POST" class="hidden">@csrf</form>
            </a>
        @empty
            <div class="bg-white border border-baby-100 rounded-2xl p-10 text-center text-slate-500">
                Belum ada notifikasi.
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $notifications->links() }}</div>
</div>
@endsection