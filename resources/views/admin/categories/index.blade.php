@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Kelola Kategori</h2>
            <p class="mt-1 text-sm text-gray-500">Atur kategori utama dan subkategori produk.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-sky-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-[620px] w-full text-left text-sm">
                <thead class="bg-sky-600 text-xs uppercase text-white">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Kategori</th>
                        <th class="px-5 py-3 font-semibold">Jenis</th>
                        <th class="px-5 py-3 font-semibold">Produk</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($categories as $parent)
                        @include('admin.categories._row', ['category' => $parent, 'isSubcategory' => false])
                        @foreach($parent->children as $child)
                            @include('admin.categories._row', ['category' => $child, 'isSubcategory' => true])
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-gray-500">
                                Belum ada kategori. Tambahkan kategori pertama untuk mulai mengelola katalog.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
