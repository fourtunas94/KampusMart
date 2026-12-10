<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Product;
use App\Models\Refund;
use RuntimeException;

class OrderCompletionService
{
    public function completeTransfer(Order $order, ?string $proof = null, bool $automatic = false): void
    {
        if ($order->metode_pembayaran !== 'transfer' || $order->status_pesanan !== 'dikirim') {
            throw new RuntimeException('Pesanan tidak dapat diselesaikan.');
        }

        if ($order->escrow_status !== 'dana_ditahan') {
            throw new RuntimeException('Dana tidak tersedia untuk pencairan.');
        }

        if (Refund::where('order_id', $order->id)
            ->whereIn('status', ['diajukan', 'disetujui', 'ditransfer'])
            ->exists()) {
            throw new RuntimeException('Pesanan sedang dalam proses komplain atau refund.');
        }

        $order->loadMissing(['items', 'seller.bankAccount']);

        $order->update([
            'status_pesanan' => 'diterima',
            'diterima_at' => now(),
            'auto_complete_at' => null,
            'bukti_terima_buyer' => $proof,
        ]);

        foreach ($order->items as $item) {
            $product = Product::whereKey($item->product_id)
                ->lockForUpdate()
                ->first();

            if ($product && (int) $product->stok <= 0 && $product->status === 'dipesan') {
                $product->update(['status' => 'terjual']);
            }
        }

        $bankAccount = $order->seller->bankAccount;

        Payout::firstOrCreate(
            ['order_id' => $order->id],
            [
                'seller_id' => $order->seller_id,
                'nominal' => $order->nominal_ke_seller,
                'bank_tujuan' => optional($bankAccount)->nama_bank,
                'nomor_rekening_tujuan' => optional($bankAccount)->nomor_rekening,
                'nama_pemilik_tujuan' => optional($bankAccount)->nama_pemilik,
                'status' => 'pending',
            ]
        );

        Notification::create([
            'user_id' => $order->seller_id,
            'tipe' => 'payout_menunggu',
            'judul' => 'Pencairan Dana Menunggu',
            'pesan' => $automatic
                ? 'Pesanan #'.$order->kode_order.' selesai otomatis setelah batas konfirmasi. Admin akan mencairkan dana.'
                : 'Buyer konfirmasi terima barang order #'.$order->kode_order.'. Admin akan mencairkan dana.',
            'ref_id' => $order->id,
        ]);

        Notification::notifyAdmins(
            'payout_siap_dicairkan',
            'Payout Seller Siap',
            $automatic
                ? 'Pesanan #'.$order->kode_order.' selesai otomatis dan menunggu pencairan dana.'
                : 'Pesanan #'.$order->kode_order.' telah diterima pembeli dan menunggu pencairan dana.',
            $order->id
        );

        if ($automatic) {
            Notification::create([
                'user_id' => $order->buyer_id,
                'tipe' => 'pesanan_diterima_otomatis',
                'judul' => 'Pesanan Selesai Otomatis',
                'pesan' => 'Batas konfirmasi pesanan #'.$order->kode_order.' telah lewat. Pesanan dikonfirmasi otomatis dan dana menunggu pencairan admin.',
                'ref_id' => $order->id,
            ]);
        }
    }
}
