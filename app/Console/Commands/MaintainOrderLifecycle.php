<?php

namespace App\Console\Commands;

use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\Refund;
use App\Services\OrderCompletionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MaintainOrderLifecycle extends Command
{
    protected $signature = 'orders:maintain-lifecycle';

    protected $description = 'Expire unpaid orders and complete overdue deliveries';

    public function handle(OrderCompletionService $completion): int
    {
        $expiredCount = 0;
        $completedCount = 0;

        Order::query()
            ->where('metode_pembayaran', 'transfer')
            ->where('status_pesanan', 'diproses')
            ->whereIn('status_pembayaran', ['belum_bayar', 'ditolak'])
            ->where('escrow_status', 'belum_ada_dana')
            ->whereNotNull('batas_bayar')
            ->where('batas_bayar', '<=', now())
            ->orderBy('id')
            ->chunkById(100, function ($orders) use (&$expiredCount): void {
                foreach ($orders as $candidate) {
                    $expired = DB::transaction(function () use ($candidate): bool {
                        $order = Order::lockForUpdate()->find($candidate->id);

                        if (
                            ! $order ||
                            $order->metode_pembayaran !== 'transfer' ||
                            $order->status_pesanan !== 'diproses' ||
                            ! in_array($order->status_pembayaran, ['belum_bayar', 'ditolak']) ||
                            $order->escrow_status !== 'belum_ada_dana' ||
                            ! $order->batas_bayar ||
                            $order->batas_bayar->isFuture()
                        ) {
                            return false;
                        }

                        $order->load('items');

                        foreach ($order->items as $item) {
                            $product = Product::whereKey($item->product_id)
                                ->lockForUpdate()
                                ->first();

                            if (! $product) {
                                continue;
                            }

                            $product->increment('stok', $item->qty);

                            if ($product->status === 'dipesan') {
                                $product->update(['status' => 'tersedia']);
                            }
                        }

                        $order->update(['status_pesanan' => 'kedaluwarsa']);

                        foreach ([$order->buyer_id, $order->seller_id] as $userId) {
                            Notification::create([
                                'user_id' => $userId,
                                'tipe' => 'pesanan_kedaluwarsa',
                                'judul' => 'Pesanan Kedaluwarsa',
                                'pesan' => 'Pesanan #'.$order->kode_order.' kedaluwarsa karena pembayaran tidak diselesaikan. Stok telah dikembalikan.',
                                'ref_id' => $order->id,
                            ]);
                        }

                        return true;
                    });

                    if ($expired) {
                        $expiredCount++;
                    }
                }
            });

        Order::query()
            ->where('metode_pembayaran', 'transfer')
            ->where('status_pesanan', 'dikirim')
            ->where('escrow_status', 'dana_ditahan')
            ->whereNotNull('auto_complete_at')
            ->where('auto_complete_at', '<=', now())
            ->whereDoesntHave('refund', function ($query): void {
                $query->whereIn('status', ['diajukan', 'disetujui', 'ditransfer']);
            })
            ->orderBy('id')
            ->chunkById(100, function ($orders) use ($completion, &$completedCount): void {
                foreach ($orders as $candidate) {
                    $completed = DB::transaction(function () use ($candidate, $completion): bool {
                        $order = Order::lockForUpdate()->find($candidate->id);

                        if (
                            ! $order ||
                            $order->metode_pembayaran !== 'transfer' ||
                            $order->status_pesanan !== 'dikirim' ||
                            $order->escrow_status !== 'dana_ditahan' ||
                            ! $order->auto_complete_at ||
                            $order->auto_complete_at->isFuture()
                        ) {
                            return false;
                        }

                        if (Refund::where('order_id', $order->id)
                            ->whereIn('status', ['diajukan', 'disetujui', 'ditransfer'])
                            ->exists()) {
                            return false;
                        }

                        $completion->completeTransfer($order, automatic: true);

                        return true;
                    });

                    if ($completed) {
                        $completedCount++;
                    }
                }
            });

        $this->info("Pesanan kedaluwarsa: {$expiredCount}; selesai otomatis: {$completedCount}.");

        return self::SUCCESS;
    }
}
