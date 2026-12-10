@extends('layouts.app')
@section('title', 'Syarat & Ketentuan')

@section('content')
<div class="max-w-4xl mx-auto px-4 lg:px-8 py-10">
    <h1 class="text-3xl font-extrabold mb-6">Syarat & Ketentuan</h1>

    <div class="bg-white border border-baby-100 rounded-2xl p-6 space-y-5 text-sm leading-relaxed text-slate-700">
        <div>
            <h2 class="font-bold text-lg mb-2">1. Ketentuan Umum</h2>
            <p>KampusMart adalah platform jual beli barang secondhand untuk mahasiswa Polmed dan pengguna umum. Dengan mendaftar, Anda menyetujui seluruh syarat dan ketentuan yang berlaku.</p>
        </div>
        <div>
            <h2 class="font-bold text-lg mb-2">2. Biaya Pendaftaran Seller</h2>
            <ul class="list-disc list-inside space-y-1">
                <li>Mahasiswa Polmed terverifikasi: <b>gratis</b>.</li>
                <li>Pengguna umum: biaya pendaftaran sekali <b>Rp5.000</b>. Setelah itu bebas berjualan tanpa biaya tambahan.</li>
            </ul>
        </div>
        <div>
            <h2 class="font-bold text-lg mb-2">3. Sistem Escrow</h2>
            <p>Dana pembayaran ditahan oleh admin. Dana baru diteruskan ke penjual setelah pembeli mengonfirmasi barang diterima sesuai deskripsi.</p>
        </div>
        <div>
            <h2 class="font-bold text-lg mb-2">4. Pengembalian & Refund</h2>
            <p>Jika barang tidak sesuai deskripsi, pembeli berhak mengajukan refund dengan menyertakan bukti. Admin akan memediasi dan mengembalikan dana ke pembeli.</p>
        </div>
        <div>
            <h2 class="font-bold text-lg mb-2">5. Fee Transaksi</h2>
            <p>Potongan admin berlaku sama untuk Transfer Bank dan DANA, dihitung dari total pesanan per penjual, dan dipotong dari bagian penjual. Total Rp10.000 ke bawah tidak dikenakan potongan. Total Rp10.001–20.000 dikenakan Rp1.000, lalu bertambah Rp1.000 setiap rentang Rp10.000. Untuk total Rp100.000 atau lebih, potongan tetap Rp12.000. Transaksi COD tidak dikenakan potongan admin.</p>
        </div>
        <div>
            <h2 class="font-bold text-lg mb-2">6. Larangan</h2>
            <ul class="list-disc list-inside space-y-1">
                <li>Menjual barang ilegal, palsu, atau melanggar hukum.</li>
                <li>Memberikan deskripsi palsu / menyesatkan.</li>
                <li>Melakukan penipuan dalam bentuk apa pun.</li>
            </ul>
        </div>
    </div>
</div>
@endsection