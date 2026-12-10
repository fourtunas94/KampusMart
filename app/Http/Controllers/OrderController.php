<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Notification;
use App\Models\Product;
use App\Models\Payout;
use App\Models\Refund;
use App\Models\Complaint;
use App\Models\PlatformSetting;
use App\Models\Review;
use App\Services\OrderCompletionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderController extends Controller
{
    // Daftar pesanan sebagai pembeli
    public function buyerOrders()
    {
        $buyerId = Auth::guard('web')->id();

        $orders = Order::with(['seller', 'items.product', 'payment', 'refund', 'payout', 'review'])
            ->where('buyer_id', $buyerId)
            ->latest()
            ->get();
        $paymentDestinations = PlatformSetting::getPaymentDestinations();

        return view('orders.buyer', compact('orders', 'paymentDestinations'));
    }

    // Daftar pesanan masuk sebagai penjual
    public function sellerOrders()
    {
        $sellerId = Auth::guard('web')->id();

        $orders = Order::with(['buyer', 'items.product', 'payment', 'payout'])
            ->where('seller_id', $sellerId)
            ->latest()
            ->get();

        return view('orders.seller', compact('orders'));
    }

    // Penjual menerima pesanan
    public function accept($id)
    {
        $sellerId = Auth::guard('web')->id();

        try {
            DB::transaction(function () use ($id, $sellerId) {
                $order = Order::where('seller_id', $sellerId)
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($order->status_pesanan !== 'menunggu_konfirmasi_penjual') {
                    throw new RuntimeException(
                        'Pesanan tidak dapat diterima karena statusnya sudah berubah.'
                    );
                }

                $deadline = $order->metode_pembayaran === 'transfer'
                    ? now()->addHours(24)
                    : null;

                $order->update([
                    'status_pesanan' => 'diproses',
                    'batas_bayar' => $deadline,
                ]);

                Notification::create([
                    'user_id' => $order->buyer_id,
                    'tipe'    => 'pesanan_diterima',
                    'judul'   => 'Pesanan Diterima Penjual',
                    'pesan'   => 'Pesanan #' . $order->kode_order . ' telah diterima penjual.' .
                        ($deadline ? ' Selesaikan pembayaran sebelum ' . $deadline->format('d/m/Y H:i') . '.' : ''),
                    'ref_id'  => $order->id,
                ]);
            });

            return back()->with('success', 'Pesanan berhasil diterima.');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // Penjual menolak pesanan dan mengembalikan stok
    public function reject(Request $request, $id)
    {
        $sellerId = Auth::guard('web')->id();

        try {
            DB::transaction(function () use ($id, $sellerId) {
                $order = Order::where('seller_id', $sellerId)
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($order->status_pesanan !== 'menunggu_konfirmasi_penjual') {
                    throw new RuntimeException(
                        'Pesanan tidak dapat ditolak karena statusnya sudah berubah.'
                    );
                }

                $order->load('items');

                foreach ($order->items as $item) {
                    $product = Product::whereKey($item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        continue;
                    }

                    $product->increment('stok', $item->qty);

                    if ($product->status === 'dipesan') {
                        $product->update(['status' => 'tersedia']);
                    }
                }

                $order->update([
                    'status_pesanan' => 'dibatalkan',
                ]);

                Notification::create([
                    'user_id' => $order->buyer_id,
                    'tipe'    => 'pesanan_ditolak',
                    'judul'   => 'Pesanan Ditolak',
                    'pesan'   => 'Pesanan #' . $order->kode_order .
                                 ' ditolak oleh penjual. Stok telah dikembalikan.',
                    'ref_id'  => $order->id,
                ]);
            });

            return back()->with(
                'success',
                'Pesanan ditolak dan stok berhasil dikembalikan.'
            );
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // SELLER tandai barang dikirim + upload bukti
    public function ship(Request $request, $id)
    {
        $sellerId = Auth::guard('web')->id();

        $request->validate([
            'bukti_kirim_seller' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::transaction(function () use ($id, $sellerId, $request) {
                $order = Order::where('seller_id', $sellerId)
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($order->escrow_status !== 'dana_ditahan') {
                    throw new RuntimeException(
                        'Dana belum ditahan admin. Tidak bisa kirim barang.'
                    );
                }

                if (!in_array($order->status_pesanan, ['diproses'])) {
                    throw new RuntimeException(
                        'Pesanan tidak dalam status yang dapat dikirim.'
                    );
                }

                $path = $request->file('bukti_kirim_seller')->store('bukti-kirim', 'public');
                $deadline = $order->metode_penyerahan === 'pengiriman'
                    ? null
                    : now()->addHours(24);

                $order->update([
                    'status_pesanan'     => 'dikirim',
                    'dikirim_at'         => now(),
                    'bukti_kirim_seller' => $path,
                    'auto_complete_at'   => $deadline,
                    'delivery_confirmed_at' => null,
                    'delivery_confirmed_by' => null,
                ]);

                Notification::create([
                    'user_id' => $order->buyer_id,
                    'tipe'    => 'barang_dikirim',
                    'judul'   => 'Barang Dikirim',
                    'pesan'   => 'Seller mengirim barang order #' . $order->kode_order .
                                 ($deadline
                                     ? '. Silakan konfirmasi penerimaan dalam 24 jam. Pesanan akan selesai otomatis pada ' .
                                         $deadline->format('d/m/Y H:i') . ' jika tidak ada konfirmasi atau komplain.'
                                     : '. Admin akan mengonfirmasi saat barang sampai. Setelah itu, Anda memiliki 24 jam untuk konfirmasi atau komplain.'),
                    'ref_id'  => $order->id,
                ]);

                if ($order->metode_penyerahan === 'pengiriman') {
                    Notification::notifyAdmins(
                        'pengiriman_menunggu_konfirmasi',
                        'Pengiriman Menunggu Konfirmasi',
                        'Pesanan #' . $order->kode_order . ' telah dikirim dan menunggu konfirmasi barang sampai.',
                        $order->id
                    );
                }
            });

            return back()->with('success', 'Barang ditandai dikirim.');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // BUYER konfirmasi terima barang SESUAI deskripsi → buat antrian payout
    public function confirmReceived(Request $request, OrderCompletionService $completion, $id)
    {
        $buyerId = Auth::guard('web')->id();

        $request->validate([
            'bukti_terima_buyer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::transaction(function () use ($id, $buyerId, $request, $completion) {
                $order = Order::where('buyer_id', $buyerId)
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($order->metode_pembayaran === 'cod') {
                    throw new RuntimeException(
                        'Pesanan COD harus dikonfirmasi oleh pembeli dan penjual melalui fitur konfirmasi COD.'
                    );
                }

                if ($order->escrow_status !== 'dana_ditahan') {
                    throw new RuntimeException('Dana belum ditahan admin.');
                }

                if ($order->status_pesanan !== 'dikirim') {
                    throw new RuntimeException('Barang belum dikirim seller.');
                }

                if (Refund::where('order_id', $order->id)
                    ->whereIn('status', ['diajukan', 'disetujui', 'ditransfer'])
                    ->exists()) {
                    throw new RuntimeException('Pesanan sedang dalam proses komplain atau refund.');
                }

                $path = $request->file('bukti_terima_buyer')->store('bukti-terima', 'public');
                $completion->completeTransfer($order, $path);
            });

            return back()->with('success', 'Konfirmasi diterima. Dana akan dicairkan admin.');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function review(Request $request, $id)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'komentar' => 'nullable|string|max:1000',
        ]);
        $buyerId = Auth::guard('web')->id();

        try {
            DB::transaction(function () use ($id, $buyerId, $validated) {
                $order = Order::where('buyer_id', $buyerId)
                    ->lockForUpdate()
                    ->findOrFail($id);

                if (!in_array($order->status_pesanan, ['diterima', 'selesai'])) {
                    throw new RuntimeException('Ulasan hanya dapat diberikan setelah pesanan diterima.');
                }

                if (Refund::where('order_id', $order->id)->exists()) {
                    throw new RuntimeException('Pesanan yang memiliki pengajuan refund tidak dapat diulas.');
                }

                if (Review::where('order_id', $order->id)->exists()) {
                    throw new RuntimeException('Ulasan untuk pesanan ini sudah pernah dikirim.');
                }

                Review::create([
                    'order_id' => $order->id,
                    'reviewer_id' => $buyerId,
                    'seller_id' => $order->seller_id,
                    'rating' => $validated['rating'],
                    'komentar' => $validated['komentar'] ?? null,
                ]);
            });

            return back()->with('success', 'Ulasan berhasil dikirim. Terima kasih!');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    // BUYER ajukan komplain / refund
    public function dispute(Request $request, $id)
    {
        $buyerId = Auth::guard('web')->id();

        $request->validate([
            'alasan'    => 'required|in:tidak_sesuai,rusak,tidak_dikirim,lainnya',
            'deskripsi' => 'required|string|max:1000',
            'bukti'     => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::transaction(function () use ($id, $buyerId, $request) {
                $order = Order::where('buyer_id', $buyerId)
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($order->escrow_status !== 'dana_ditahan') {
                    throw new RuntimeException('Komplain hanya bisa saat dana ditahan admin.');
                }

                if (!in_array($order->status_pesanan, ['dikirim', 'diterima'])) {
                    throw new RuntimeException(
                        'Komplain hanya bisa setelah barang dikirim atau diterima.'
                    );
                }

                if (Payout::where('order_id', $order->id)->where('status', 'ditransfer')->exists()) {
                    throw new RuntimeException('Dana sudah dicairkan ke penjual. Komplain tidak dapat diajukan.');
                }

                if (Refund::where('order_id', $order->id)->exists()) {
                    throw new RuntimeException('Komplain/refund untuk pesanan ini sudah pernah diajukan.');
                }

                $path = $request->file('bukti')->store('bukti-komplain', 'public');

                $complaint = Complaint::create([
                    'order_id'   => $order->id,
                    'pelapor_id' => $order->buyer_id,
                    'deskripsi'  => $request->deskripsi,
                    'bukti'      => $path,
                    'status'     => 'baru',
                ]);

                Refund::create([
                    'order_id'         => $order->id,
                    'buyer_id'         => $order->buyer_id,
                    'complaint_id'     => $complaint->id,
                    'nominal'          => $order->nominal_escrow,
                    'alasan'           => $request->alasan,
                    'deskripsi_alasan' => $request->deskripsi,
                    'status'           => 'diajukan',
                ]);

                $order->update(['status_pesanan' => 'diterima']);

                Notification::create([
                    'user_id' => $order->seller_id,
                    'tipe'    => 'komplain_diajukan',
                    'judul'   => 'Komplain Diajukan Buyer',
                    'pesan'   => 'Buyer komplain order #' . $order->kode_order .
                                 '. Menunggu review admin.',
                    'ref_id'  => $order->id,
                ]);

                Notification::notifyAdmins(
                    'komplain_diajukan',
                    'Komplain Buyer Menunggu Tinjauan',
                    'Buyer mengajukan komplain untuk pesanan #' . $order->kode_order . '.',
                    $order->id
                );
            });

            return back()->with('success', 'Komplain diajukan. Menunggu review admin.');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}