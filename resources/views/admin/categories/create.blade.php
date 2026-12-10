@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
<div class="mx-auto max-w-2xl space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Tambah Kategori</h2>
        <p class="mt-1 text-sm text-gray-500">Buat kategori utama atau subkategori baru.</p>
    </div>

    <div class="rounded-2xl border border-sky-100 bg-white p-6 shadow-sm">
        @include('admin.categories._form')
    </div>
</div>
@endsection
