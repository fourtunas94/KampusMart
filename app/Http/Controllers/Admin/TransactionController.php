<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Refund;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TransactionController extends Controller
{
    public function index()
    {
        // Ambil semua transaksi, urutkan dari yang terbaru
        $orders = Order::with(['buyer', 'seller', 'items.product', 'payment', 'payout', 'refund'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.transactions.index', compact('orders'));
    }

    public function confirmDeliveryReceived($id)
    {
        $adminId = Auth::guard('admin')->id();
        abort_unless($adminId, 403);

        try {
            DB::transaction(function () use ($id, $adminId) {
                $order = Order::lockForUpdate()->findOrFail($id);

                if (
                    $order->metode_penyerahan !== 'pengiriman' ||
                    $order->metode_pembayaran !== 'transfer' ||
                    $order->status_pesanan !== 'dikirim' ||
                    $order->escrow_status !== 'dana_ditahan'
                ) {
                    throw new RuntimeException('Pesanan belum memenuhi syarat untuk konfirmasi barang sampai.');
                }

                if ($order->delivery_confirmed_at || $order->auto_complete_at) {
                    throw new RuntimeException('Barang sampai untuk pesanan ini sudah dikonfirmasi.');
                }

                if (Refund::where('order_id', $order->id)
                    ->whereIn('status', ['diajukan', 'disetujui', 'ditransfer'])
                    ->exists()) {
                    throw new RuntimeException('Pesanan sedang dalam proses komplain atau refund.');
                }

                $confirmedAt = now();
                $deadline = $confirmedAt->copy()->addHours(24);

                $order->update([
                    'delivery_confirmed_at' => $confirmedAt,
                    'delivery_confirmed_by' => $adminId,
                    'auto_complete_at' => $deadline,
                ]);
                Notification::where('tipe', 'pengiriman_menunggu_konfirmasi')
                    ->where('ref_id', $order->id)
                    ->update(['is_read' => true]);

                Notification::create([
                    'user_id' => $order->buyer_id,
                    'tipe' => 'barang_sampai_dikonfirmasi_admin',
                    'judul' => 'Barang Dikonfirmasi Sampai',
                    'pesan' => 'Admin mengonfirmasi barang pesanan #'.$order->kode_order.
                        ' telah sampai. Silakan konfirmasi penerimaan atau ajukan komplain sebelum '.
                        $deadline->format('d/m/Y H:i').'.',
                    'ref_id' => $order->id,
                ]);

                Notification::create([
                    'user_id' => $order->seller_id,
                    'tipe' => 'barang_sampai_dikonfirmasi_admin',
                    'judul' => 'Barang Dikonfirmasi Sampai',
                    'pesan' => 'Admin mengonfirmasi barang pesanan #'.$order->kode_order.
                        ' telah sampai. Pembeli memiliki waktu 24 jam untuk konfirmasi atau komplain.',
                    'ref_id' => $order->id,
                ]);
            });

            return back()->with('success', 'Barang sampai dikonfirmasi. Pembeli memiliki waktu 24 jam untuk merespons.');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
