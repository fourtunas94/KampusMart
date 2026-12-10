@extends('layouts.app')
@section('title', 'Tambah Produk')

@section('content')
<div class="max-w-3xl mx-auto px-4 lg:px-8 py-8">
    <div class="bg-white p-4 sm:p-6 md:p-8 rounded-2xl border border-baby-100 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">Tambah Produk Baru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Lengkapi detail barang yang ingin Anda jual di KampusMart.</p>
            </div>
            <a href="{{ route('seller.products.index') }}" class="text-xs font-bold text-baby-700 hover:underline">← Kembali</a>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-3.5 rounded-xl mb-4 text-sm">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                </ul>
            </div>
        @endif

        @unless($hasPayoutDestination)
            <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900" role="status">
                <p class="text-sm font-bold">Lengkapi tujuan pencairan dana</p>
                <p class="mt-1 text-xs leading-relaxed">
                    Tambahkan rekening bank atau nomor DANA di profil agar hasil penjualan dapat dicairkan. Anda tetap bisa mengajukan produk sekarang.
                </p>
                <a href="{{ route('profile.show') }}" class="mt-3 inline-flex text-xs font-bold underline underline-offset-2">
                    Atur rekening bank atau DANA
                </a>
            </div>
        @endunless

        <form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-bold mb-1">Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" required class="w-full border border-baby-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-baby-400">
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">Kategori</label>
                <select name="category_id" required class="w-full border border-baby-200 rounded-xl px-4 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-baby-400">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->parent->nama }} -> {{ $cat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">Deskripsi</label>
                <textarea name="deskripsi" rows="4" required class="w-full border border-baby-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-baby-400">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">Kondisi Barang</label>
                <select name="kondisi" required class="w-full border border-baby-200 rounded-xl px-4 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-baby-400">
                    <option value="baru">Baru (belum pernah digunakan)</option>
                    <option value="seperti_baru">Seperti baru</option>
                    <option value="bekas_sangat_baik">Bekas – sangat baik</option>
                    <option value="bekas_baik">Bekas – baik</option>
                    <option value="bekas_cukup_baik">Bekas – cukup baik</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold mb-1">Harga (Rp)</label>
                    <input type="number" name="harga_awal" value="{{ old('harga_awal') }}" required min="0" class="w-full border border-baby-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-baby-400">
                </div>
                <div>
                    <label class="block text-sm font-bold mb-1">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', 1) }}" required min="1" class="w-full border border-baby-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-baby-400">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">Metode Penyerahan</label>
                <select name="metode_penyerahan" required class="w-full border border-baby-200 rounded-xl px-4 py-2.5 bg-white focus:outline-none focus:ring-2 focus:ring-baby-400">
                    <option value="kampus">Bertemu di Kampus</option>
                    <option value="pengiriman">Pengiriman (Kesepakatan)</option>
                    <option value="keduanya">Keduanya</option>
                </select>
            </div>

            <div>
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="is_negotiable" class="mr-2 rounded text-baby-600">
                    <span class="text-sm font-medium text-slate-700">Harga dapat dinegosiasikan</span>
                </label>
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">Foto Utama</label>
                <input type="file" name="foto_utama" accept="image/*" required class="w-full border border-baby-200 rounded-xl px-4 py-2.5 bg-baby-50/30">
            </div>

            <div>
                <label class="block text-sm font-bold mb-1">Foto Tambahan (Opsional, bisa lebih dari 1)</label>
                <input type="file" name="foto_tambahan[]" accept="image/*" multiple class="w-full border border-baby-200 rounded-xl px-4 py-2.5 bg-baby-50/30">
            </div>

            <div class="p-4 bg-baby-50 border border-baby-200 rounded-xl">
                <label class="flex items-start cursor-pointer">
                    <input type="checkbox" name="pernyataan_jujur" required class="mr-2.5 mt-1">
                    <span class="text-xs text-slate-700 leading-relaxed">
                        Saya menyatakan bahwa deskripsi dan foto produk ini sesuai dengan keadaan sebenarnya, termasuk kekurangan atau kerusakan yang ada.
                    </span>
                </label>
            </div>

            <button type="submit" class="baby-gradient-btn text-white font-bold px-6 py-3 rounded-xl shadow-sm">
                Simpan & Ajukan
            </button>
        </form>
    </div>
</div>
@endsection