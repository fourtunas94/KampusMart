@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<div class="max-w-5xl mx-auto px-4 lg:px-8 py-8">
    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-baby-100 shadow-xs">
        <div class="mb-5">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">Pesanan Saya (Sebagai Pembeli)</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pantau status pesanan, unggah bukti transfer, dan konfirmasi penerimaan barang Anda.</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-3.5 rounded-xl mb-4 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 p-3.5 rounded-xl mb-4 text-sm">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-3.5 rounded-xl mb-4 text-sm space-y-1">
                @foreach($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
            </div>
        @endif

        <div class="space-y-4">
            @forelse($orders as $order)
                <div class="border border-baby-100 bg-baby-50/30 rounded-xl p-4 sm:p-5 hover:border-baby-200 transition">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-2 mb-3 border-b border-baby-100 pb-3">
                        <div>
                            <p class="font-bold text-baby-700 text-base">#{{ $order->kode_order }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Penjual: <span class="font-medium text-slate-700">{{ $order->seller->nama_lengkap }}</span> |
                                Metode: <span class="uppercase font-semibold text-baby-700">{{ $order->payment?->kanal_pembayaran === 'dana' ? 'DANA' : $order->metode_pembayaran }}</span>
                                ({{ $order->metode_penyerahan }})
                            </p>
                        </div>
                        <div class="text-left sm:text-right">
                            @if($order->status_pesanan === 'menunggu_konfirmasi_penjual')
                                <span class="bg-amber-100 text-amber-700 px-2.5 py-1 rounded-md text-xs font-medium">Menunggu Konfirmasi</span>
                            @elseif($order->status_pesanan === 'diproses')
                                <span class="bg-baby-100 text-baby-700 px-2.5 py-1 rounded-md text-xs font-medium">Diproses</span>
                            @elseif($order->status_pesanan === 'dikirim')
                                <span class="bg-indigo-100 text-indigo-700 px-2.5 py-1 rounded-md text-xs font-medium">Dikirim</span>
                            @elseif($order->status_pesanan === 'diterima')
                                <span class="bg-teal-100 text-teal-700 px-2.5 py-1 rounded-md text-xs font-medium">Diterima</span>
                            @elseif($order->status_pesanan === 'selesai')
                                <span class="bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-md text-xs font-medium">Selesai</span>
                            @elseif($order->status_pesanan === 'dibatalkan')
                                <span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-md text-xs font-medium">Dibatalkan</span>
                            @elseif($order->status_pesanan === 'kedaluwarsa')
                                <span class="bg-gray-100 text-gray-700 px-2.5 py-1 rounded-md text-xs font-medium">Kedaluwarsa</span>
                            @endif
                        </div>
                    </div>

                    @if(in_array($order->status_pesanan, ['diproses', 'dikirim', 'diterima', 'selesai']))
                        <div class="mb-3 flex justify-end">
                            <a href="{{ route('orders.chat', $order->id) }}" class="inline-flex items-center gap-2 rounded-lg bg-baby-600 px-4 py-2 text-xs font-bold text-white transition hover:bg-baby-700">
                                💬 Chat Penjual
                            </a>
                        </div>
                    @endif

                    @if($order->metode_pembayaran === 'cod' && $order->lokasi_penyerahan)
                        <div class="mb-3 rounded-xl border border-baby-200 bg-white p-3 text-sm">
                            <p class="font-bold text-slate-800">Titik temu COD: {{ $order->lokasi_penyerahan }}</p>
                            @if($order->latitude_penyerahan && $order->longitude_penyerahan)
                                <a href="https://www.openstreetmap.org/?mlat={{ $order->latitude_penyerahan }}&mlon={{ $order->longitude_penyerahan }}#map=17/{{ $order->latitude_penyerahan }}/{{ $order->longitude_penyerahan }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-block text-xs font-semibold text-baby-700 underline underline-offset-2">Buka titik di peta →</a>
                            @endif
                        </div>
                    @endif

                    <div class="text-sm text-slate-700 mb-3 space-y-1">
                        @foreach($order->items as $item)
                            <p>• <span class="font-medium">{{ $item->product->nama_produk ?? 'Produk' }}</span> ({{ $item->qty }}x): <span class="font-semibold text-slate-900">Rp {{ number_format($item->harga_transaksi, 0, ',', '.') }}</span></p>
                        @endforeach
                    </div>

                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3 mt-3 pt-3 border-t border-baby-100">
                        <div>
                            <p class="font-bold text-slate-900">Total: <span class="text-baby-700">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span></p>
                            @if($order->status_pesanan === 'diproses' && $order->metode_pembayaran === 'transfer' && $order->batas_bayar)
                                <p class="text-xs text-slate-600 mt-1">
                                    Batas pembayaran: <span class="font-semibold">{{ $order->batas_bayar->format('d/m/Y H:i') }}</span>
                                </p>
                            @endif
                            @if($order->status_pesanan === 'dikirim' && $order->auto_complete_at)
                                <p class="text-xs text-amber-700 mt-1">
                                    Konfirmasi penerimaan atau ajukan komplain sebelum
                                    <span class="font-semibold">{{ $order->auto_complete_at->format('d/m/Y H:i') }}</span>.
                                    Pesanan selesai otomatis setelah batas waktu.
                                </p>
                            @elseif($order->status_pesanan === 'dikirim' && $order->metode_penyerahan === 'pengiriman')
                                <p class="text-xs text-slate-600 mt-1">
                                    Menunggu admin mengonfirmasi bahwa barang telah sampai. Tenggat respons 24 jam dimulai setelah konfirmasi admin.
                                </p>
                            @endif
                            @if($order->bukti_kirim_seller)
                                <a href="{{ Storage::url($order->bukti_kirim_seller) }}" target="_blank" class="text-xs text-baby-600 hover:text-baby-800 font-medium underline inline-block mt-1">Lihat Bukti Pengiriman Penjual →</a>
                            @endif
                        </div>

                        <div class="flex flex-col items-start sm:items-end gap-2 w-full sm:w-auto">
                            {{-- PEMBAYARAN TRANSFER --}}
                            @if($order->status_pesanan === 'diproses' && $order->metode_pembayaran === 'transfer')
                                @if($order->status_pembayaran === 'belum_bayar')
                                    <div class="w-full rounded-xl border border-sky-200 bg-sky-50 p-3 text-xs text-sky-900">
                                        <p class="font-bold">Tujuan pembayaran admin</p>
                                        @if($order->payment?->kanal_pembayaran === 'dana')
                                            @if(!empty($paymentDestinations['dana_number']))
                                                <p class="mt-1">DANA: <span class="font-mono font-semibold">{{ $paymentDestinations['dana_number'] }}</span></p>
                                                <p>Atas nama: {{ $paymentDestinations['dana_account_name'] }}</p>
                                            @else
                                                <p class="mt-1 text-red-700">Nomor DANA belum diatur. Hubungi admin sebelum membayar.</p>
                                            @endif
                                        @elseif(!empty($paymentDestinations['bank_account_number']))
                                            <p class="mt-1">{{ $paymentDestinations['bank_name'] }}: <span class="font-mono font-semibold">{{ $paymentDestinations['bank_account_number'] }}</span></p>
                                            <p>Atas nama: {{ $paymentDestinations['bank_account_name'] }}</p>
                                        @else
                                            <p class="mt-1 text-red-700">Rekening bank belum diatur. Hubungi admin sebelum membayar.</p>
                                        @endif
                                        <p class="mt-1 text-slate-600">Dana akan ditahan admin setelah pembayaran diverifikasi.</p>
                                    </div>
                                    @if($order->batas_bayar && now()->greaterThanOrEqualTo($order->batas_bayar))
                                        <p class="w-full rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-700">Batas pembayaran telah lewat. Pesanan akan dibatalkan otomatis.</p>
                                    @else
                                        <form method="POST" action="{{ route('payments.upload', $order->id) }}" enctype="multipart/form-data" class="flex flex-col items-start sm:items-end gap-2 bg-white p-3 rounded-xl border border-baby-100">
                                            @csrf
                                            <label class="text-xs font-semibold text-slate-700">Upload Bukti {{ $order->payment?->kanal_pembayaran === 'dana' ? 'DANA' : 'Transfer' }}:</label>
                                            <input type="file" name="bukti_transfer" accept="image/*" required class="text-xs border border-baby-200 rounded-lg p-1.5 bg-baby-50/40">
                                            <button type="submit" class="baby-gradient-btn text-white px-4 py-2 rounded-lg text-xs font-semibold">Kirim Bukti</button>
                                        </form>
                                    @endif
                                @elseif($order->status_pembayaran === 'menunggu_verifikasi')
                                    <span class="text-xs bg-amber-50 border border-amber-200 text-amber-700 px-3 py-1.5 rounded-lg font-semibold">Menunggu Verifikasi Pembayaran Admin</span>
                                @elseif($order->status_pembayaran === 'ditolak')
                                    <div class="text-red-600 bg-red-50 border border-red-200 px-3 py-2 rounded-lg text-xs">
                                        <strong>Bukti Ditolak:</strong> {{ $order->payment?->catatan_penolakan ?? 'Silakan upload ulang bukti pembayaran.' }}
                                    </div>
                                    @if($order->batas_bayar && now()->greaterThanOrEqualTo($order->batas_bayar))
                                        <p class="w-full rounded-xl border border-red-200 bg-red-50 p-3 text-xs text-red-700">Batas pembayaran telah lewat. Pesanan akan dibatalkan otomatis.</p>
                                    @else
                                        <form method="POST" action="{{ route('payments.upload', $order->id) }}" enctype="multipart/form-data" class="flex flex-col items-start sm:items-end gap-2 bg-white p-3 rounded-xl border border-baby-100">
                                            @csrf
                                            <label class="text-xs font-semibold text-slate-700">Upload Ulang Bukti {{ $order->payment?->kanal_pembayaran === 'dana' ? 'DANA' : 'Transfer' }}:</label>
                                            <input type="file" name="bukti_transfer" accept="image/*" required class="text-xs border border-baby-200 rounded-lg p-1.5 bg-baby-50/40">
                                            <button type="submit" class="baby-gradient-btn text-white px-4 py-2 rounded-lg text-xs font-semibold">Kirim Ulang</button>
                                        </form>
                                    @endif
                                @elseif($order->status_pembayaran === 'dibayar')
                                    <span class="text-xs bg-emerald-50 border border-emerald-200 text-emerald-700 px-3 py-1.5 rounded-lg font-semibold">Pembayaran Diverifikasi (Dana Ditahan Admin) — Menunggu Penjual Mengirim Barang</span>
                                @endif
                            @endif

                            {{-- PEMBAYARAN COD --}}
                            @if($order->status_pesanan === 'diproses' && $order->metode_pembayaran === 'cod')
                                <div class="w-full p-3.5 bg-amber-50 border border-amber-200 rounded-xl">
                                    <p class="text-xs font-bold text-amber-800">Pembayaran COD (Tunai)</p>
                                    @if($order->payment?->cod_buyer_confirmed_at)
                                        <p class="text-xs text-emerald-700 mt-1.5 font-medium">✓ Anda sudah mengonfirmasi pembayaran COD.</p>
                                    @else
                                        <p class="text-xs text-slate-600 mt-1.5">Konfirmasikan setelah barang diterima dan uang diserahkan kepada penjual.</p>
                                        <form method="POST" action="{{ route('payments.cod.buyer', $order->id) }}" onsubmit="return confirm('Apakah barang sudah diterima dan pembayaran COD sudah diberikan kepada penjual?')" class="mt-2.5">
                                            @csrf
                                            <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-emerald-700">Konfirmasi Barang dan Pembayaran COD</button>
                                        </form>
                                    @endif
                                    @if($order->payment?->cod_seller_confirmed_at)
                                        <p class="text-xs text-emerald-700 mt-1.5 font-medium">✓ Penjual sudah mengonfirmasi penerimaan uang.</p>
                                    @else
                                        <p class="text-xs text-slate-500 mt-1.5">Menunggu konfirmasi penjual.</p>
                                    @endif
                                </div>
                            @endif

                            {{-- KONFIRMASI PENERIMAAN TRANSFER --}}
                            @if($order->status_pesanan === 'dikirim' && $order->metode_pembayaran === 'transfer' && $order->escrow_status === 'dana_ditahan' && !$order->refund)
                                <form method="POST" action="{{ route('orders.confirm', $order->id) }}" enctype="multipart/form-data" onsubmit="return confirm('Apakah barang sudah Anda terima sesuai deskripsi?')" class="flex flex-col items-start sm:items-end gap-2 p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl w-full">
                                    @csrf
                                    <label class="text-xs font-semibold text-slate-700">Upload Bukti Barang Diterima:</label>
                                    <input type="file" name="bukti_terima_buyer" accept="image/*" required class="text-xs border border-gray-300 rounded-lg p-1.5 bg-white">
                                    <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-xs font-semibold hover:bg-emerald-700">Konfirmasi Barang Diterima</button>
                                </form>
                            @endif

                            {{-- KOMPLAIN / REFUND --}}
                            @if(in_array($order->status_pesanan, ['dikirim', 'diterima']) && $order->escrow_status === 'dana_ditahan' && !$order->refund && ($order->payout?->status !== 'ditransfer'))
                                <details class="w-full p-3.5 bg-red-50 border border-red-200 rounded-xl text-sm">
                                    <summary class="cursor-pointer font-semibold text-red-700 text-xs">Ajukan Komplain / Refund</summary>
                                    <form method="POST" action="{{ route('orders.dispute', $order->id) }}" enctype="multipart/form-data" class="mt-3 space-y-2.5">
                                        @csrf
                                        <div>
                                            <label class="block text-xs font-medium text-slate-700 mb-1">Alasan</label>
                                            <select name="alasan" required class="w-full border rounded-lg p-1.5 text-xs bg-white">
                                                <option value="tidak_sesuai">Barang Tidak Sesuai</option>
                                                <option value="rusak">Barang Rusak</option>
                                                <option value="tidak_dikirim">Barang Tidak Dikirim</option>
                                                <option value="lainnya">Lainnya</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi Keluhan</label>
                                            <textarea name="deskripsi" rows="2" required class="w-full border rounded-lg p-1.5 text-xs bg-white" placeholder="Jelaskan masalahnya..."></textarea>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-700 mb-1">Bukti Foto</label>
                                            <input type="file" name="bukti" accept="image/*" required class="text-xs border rounded-lg p-1 bg-white w-full">
                                        </div>
                                        <button type="submit" class="bg-red-600 text-white px-3.5 py-1.5 rounded-lg text-xs font-medium hover:bg-red-700">Kirim Komplain</button>
                                    </form>
                                </details>
                            @endif

                            {{-- STATUS REFUND / PAYOUT --}}
                            @if($order->refund)
                                <div class="text-xs px-3 py-2 rounded-lg border {{ $order->refund->status === 'ditolak' ? 'bg-red-50 border-red-200 text-red-700' : 'bg-amber-50 border-amber-200 text-amber-800' }}">
                                    <strong>Status Refund:</strong> {{ ucfirst($order->refund->status) }}
                                    @if($order->refund->catatan_admin)
                                        <span class="block mt-1">Catatan Admin: {{ $order->refund->catatan_admin }}</span>
                                    @endif
                                </div>
                            @elseif($order->status_pesanan === 'diterima' && $order->payout)
                                <span class="text-xs text-baby-700 font-medium">Barang telah dikonfirmasi. Status pencairan ke penjual: {{ $order->payout->status }}.</span>
                            @endif

                            @if(in_array($order->status_pesanan, ['diterima', 'selesai']) && !$order->refund)
                                @if($order->review)
                                    <div class="w-full text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">
                                        Ulasan Anda: {{ str_repeat('★', $order->review->rating) }}{{ str_repeat('☆', 5 - $order->review->rating) }}
                                        @if($order->review->komentar)<p class="mt-1 text-slate-600">{{ $order->review->komentar }}</p>@endif
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('orders.review', $order->id) }}" class="w-full p-3 bg-white border border-baby-100 rounded-xl space-y-2">
                                        @csrf
                                        <label for="rating-{{ $order->id }}" class="block text-xs font-semibold text-slate-700">Nilai pengalaman Anda</label>
                                        <select id="rating-{{ $order->id }}" name="rating" required class="w-full border border-baby-200 rounded-lg p-2 text-sm bg-white">
                                            <option value="">Pilih rating</option>
                                            @for($rating = 5; $rating >= 1; $rating--)
                                                <option value="{{ $rating }}">{{ $rating }} bintang</option>
                                            @endfor
                                        </select>
                                        <textarea name="komentar" rows="2" maxlength="1000" class="w-full border border-baby-200 rounded-lg p-2 text-xs" placeholder="Komentar (opsional)"></textarea>
                                        <button type="submit" class="baby-gradient-btn text-white px-4 py-2 rounded-lg text-xs font-semibold">Kirim Ulasan</button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-slate-500 py-8 text-sm">Belum ada pesanan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection