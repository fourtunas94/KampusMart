@extends('layouts.admin')

@section('title', 'Pengaturan Pembayaran')

@section('content')
<div class="mx-auto max-w-3xl space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Pengaturan Pembayaran</h2>
        <p class="mt-1 text-sm text-gray-500">
            Isi rekening bank dan/atau akun DANA milik admin. Informasi ini ditampilkan kepada pembeli saat checkout dan di halaman pesanan.
            QRIS ditampilkan kepada seller untuk membayar biaya aktivasi.
        </p>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
            <ul class="list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.payment-settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <section class="space-y-4 rounded-2xl border border-sky-100 bg-white p-6 shadow-sm">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">QRIS Aktivasi Seller</h3>
                <p class="mt-1 text-xs text-gray-500">Unggah QRIS resmi untuk biaya aktivasi seller. Format JPG, JPEG, atau PNG; maksimal 2 MB.</p>
            </div>
            @if($qrisImage)
                <div>
                    <p class="mb-2 text-sm font-medium text-gray-700">QRIS saat ini</p>
                    <img src="{{ Storage::url($qrisImage) }}" alt="QRIS aktivasi seller" class="max-h-64 rounded-xl border border-gray-200">
                </div>
            @endif
            <div>
                <label for="qris_image" class="mb-1 block text-sm font-medium text-gray-700">
                    {{ $qrisImage ? 'Ganti gambar QRIS' : 'Pilih gambar QRIS' }}
                </label>
                <input id="qris_image" name="qris_image" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                @error('qris_image')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </section>

        <section class="space-y-4 rounded-2xl border border-sky-100 bg-white p-6 shadow-sm">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Transfer Bank</h3>
                <p class="mt-1 text-xs text-gray-500">Kosongkan semua kolom untuk menonaktifkan Transfer Bank.</p>
            </div>
            <div>
                <label for="bank_name" class="mb-1 block text-sm font-medium text-gray-700">Nama bank</label>
                <input id="bank_name" name="bank_name" type="text" maxlength="100" value="{{ old('bank_name', $paymentDestinations['bank_name']) }}" placeholder="Contoh: BCA" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
            </div>
            <div>
                <label for="bank_account_name" class="mb-1 block text-sm font-medium text-gray-700">Nama pemilik rekening</label>
                <input id="bank_account_name" name="bank_account_name" type="text" maxlength="100" value="{{ old('bank_account_name', $paymentDestinations['bank_account_name']) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
            </div>
            <div>
                <label for="bank_account_number" class="mb-1 block text-sm font-medium text-gray-700">Nomor rekening</label>
                <input id="bank_account_number" name="bank_account_number" type="text" maxlength="50" value="{{ old('bank_account_number', $paymentDestinations['bank_account_number']) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
            </div>
        </section>

        <section class="space-y-4 rounded-2xl border border-sky-100 bg-white p-6 shadow-sm">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">DANA</h3>
                <p class="mt-1 text-xs text-gray-500">Kosongkan kedua kolom untuk menonaktifkan DANA.</p>
            </div>
            <div>
                <label for="dana_account_name" class="mb-1 block text-sm font-medium text-gray-700">Nama pemilik akun DANA</label>
                <input id="dana_account_name" name="dana_account_name" type="text" maxlength="100" value="{{ old('dana_account_name', $paymentDestinations['dana_account_name']) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
            </div>
            <div>
                <label for="dana_number" class="mb-1 block text-sm font-medium text-gray-700">Nomor DANA</label>
                <input id="dana_number" name="dana_number" type="text" maxlength="30" value="{{ old('dana_number', $paymentDestinations['dana_number']) }}" placeholder="Contoh: 08xxxxxxxxxx" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-100">
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit" class="rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700">
                Simpan Pengaturan Pembayaran
            </button>
        </div>
    </form>
</div>
@endsection
