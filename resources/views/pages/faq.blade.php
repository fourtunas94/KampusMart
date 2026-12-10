@extends('layouts.app')
@section('title', 'Bantuan / FAQ')

@section('content')
<div class="max-w-4xl mx-auto px-4 lg:px-8 py-10">
    <h1 class="text-3xl font-extrabold mb-6">Bantuan & FAQ</h1>

    <div class="space-y-3">
        @foreach([
            ['Bagaimana cara berjualan?', 'Klik menu Aktivasi Seller. Polmed gratis, pengguna umum bayar Rp5.000 sekali. Setelah aktif, unggah produk dari menu "Produk Saya".'],
            ['Apa itu escrow?', 'Dana pembeli ditahan admin, baru diteruskan ke penjual setelah pembeli konfirmasi barang diterima sesuai deskripsi.'],
            ['Bagaimana jika barang tidak sesuai?', 'Ajukan komplain dari halaman pesanan dengan bukti foto. Admin akan memediasi dan mengembalikan dana ke pembeli.'],
            ['Berapa potongan admin transaksi?', 'Potongan dihitung dari total pesanan per penjual: Rp10.000 ke bawah gratis; Rp10.001–20.000 dipotong Rp1.000, lalu naik Rp1.000 setiap rentang Rp10.000. Mulai Rp100.000, potongan tetap Rp12.000. Tarif Transfer Bank dan DANA sama, dipotong dari bagian penjual.'],
            ['Kapan COD tersedia?', 'Penjual harus memiliki minimal satu pembayaran Transfer Bank atau DANA yang sudah diverifikasi admin. Setelah itu, pembeli dapat memilih COD untuk transaksi berikutnya.'],
            ['Apakah COD dikenakan potongan admin?', 'Tidak. Pembayaran COD diserahkan langsung kepada penjual, sehingga tidak dikenakan potongan admin.'],
            ['Bagaimana cara mencairkan dana?', 'Setelah pembeli konfirmasi terima barang, admin akan mentransfer dana ke rekening yang kamu daftarkan di Profil.'],
        ] as [$q, $a])
            <details class="bg-white border border-baby-100 rounded-2xl p-5 group">
                <summary class="font-bold cursor-pointer flex justify-between items-center">
                    {{ $q }}
                    <span class="text-baby-500 group-open:rotate-180 transition">▾</span>
                </summary>
                <p class="text-sm text-slate-600 mt-3">{{ $a }}</p>
            </details>
        @endforeach
    </div>
</div>
@endsection