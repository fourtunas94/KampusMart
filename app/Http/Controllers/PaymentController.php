<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Notification;
use App\Models\EscrowLedger;
use App\Models\PlatformSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PaymentController extends Controller
{
    public function uploadProof(Request $request, $order_id)
    {
        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $buyerId = Auth::guard('web')->id();

        $order = Order::where('buyer_id', $buyerId)->findOrFail($order_id);

        if ($order->metode_pembayaran !== 'transfer') {
            return back()->with('error', 'Unggah bukti hanya berlaku untuk pembayaran transfer.');
        }

        if ($order->status_pesanan !== 'diproses') {
            return back()->with('error', 'Pesanan belum dapat menerima pembayaran.');
        }

        if (!in_array($order->status_pembayaran, ['belum_bayar', 'ditolak'])) {
            return back()->with('error', 'Pembayaran sudah diunggah atau sudah dikonfirmasi.');
        }

        if ($order->escrow_status !== 'belum_ada_dana') {
            return back()->with('error', 'Dana sudah ditahan admin. Tidak perlu upload lagi.');
        }

        if (!$order->batas_bayar || now()->greaterThanOrEqualTo($order->batas_bayar)) {
            return back()->with('error', 'Batas pembayaran telah berakhir. Pesanan tidak dapat dibayar lagi.');
        }

        $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        try {
            DB::transaction(function () use ($order_id, $buyerId, $path) {
                $lockedOrder = Order::where('buyer_id', $buyerId)->lockForUpdate()->findOrFail($order_id);

                if (
                    $lockedOrder->metode_pembayaran !== 'transfer' ||
                    $lockedOrder->status_pesanan !== 'diproses' ||
                    !in_array($lockedOrder->status_pembayaran, ['belum_bayar', 'ditolak']) ||
                    $lockedOrder->escrow_status !== 'belum_ada_dana' ||
                    !$lockedOrder->batas_bayar ||
                    now()->greaterThanOrEqualTo($lockedOrder->batas_bayar)
                ) {
                    throw new RuntimeException('Status pesanan atau batas pembayaran sudah berubah.');
                }

                $payment = Payment::where('order_id', $lockedOrder->id)->lockForUpdate()->first();

                if (!$payment) {
                    throw new RuntimeException('Data pembayaran tidak ditemukan.');
                }

                $payment->update([
                    'bukti_transfer'     => $path,
                    'status'             => 'menunggu',
                    'catatan_penolakan'  => null,
                    'dikonfirmasi_oleh'  => null,
                    'dikonfirmasi_at'    => null,
                ]);

                $lockedOrder->update([
                    'status_pembayaran' => 'menunggu_verifikasi',
                ]);

                Notification::create([
                    'user_id' => $lockedOrder->seller_id,
                    'tipe'    => 'bukti_transfer_diunggah',
                    'judul'   => 'Bukti Transfer Diunggah',
                    'pesan'   => 'Buyer telah mengunggah bukti transfer untuk pesanan #' . $lockedOrder->kode_order . '.',
                    'ref_id'  => $lockedOrder->id,
                ]);

                Notification::notifyAdmins(
                    'bukti_transfer_diunggah',
                    'Bukti Pembayaran Menunggu Verifikasi',
                    'Bukti pembayaran pesanan #' . $lockedOrder->kode_order . ' diunggah dan perlu diperiksa.',
                    $lockedOrder->id
                );
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);

            if ($e instanceof RuntimeException) {
                return back()->with('error', $e->getMessage());
            }

            report($e);
            return back()->with('error', 'Bukti transfer gagal disimpan.');
        }

        return back()->with('success', 'Bukti transfer diunggah. Menunggu verifikasi admin.');
    }

    public function confirm($order_id)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            abort(403);
        }

        try {
            DB::transaction(function () use ($order_id) {
                $order = Order::lockForUpdate()->findOrFail($order_id);

                if ($order->metode_pembayaran !== 'transfer') {
                    throw new RuntimeException('Konfirmasi ini hanya untuk pembayaran transfer.');
                }

                if ($order->status_pesanan !== 'diproses') {
                    throw new RuntimeException('Pesanan tidak dalam status yang dapat dikonfirmasi.');
                }

                if ($order->status_pembayaran !== 'menunggu_verifikasi') {
                    throw new RuntimeException('Belum ada bukti transfer yang menunggu verifikasi.');
                }

                if ($order->escrow_status !== 'belum_ada_dana') {
                    throw new RuntimeException('Dana sudah pernah ditahan untuk pesanan ini.');
                }

                User::whereKey($order->seller_id)->lockForUpdate()->firstOrFail();
                $payment = Payment::where('order_id', $order->id)->lockForUpdate()->first();

                if (
                    !$payment ||
                    $payment->metode !== 'transfer' ||
                    !$payment->bukti_transfer ||
                    $payment->status !== 'menunggu'
                ) {
                    throw new RuntimeException('Bukti transfer tidak ditemukan atau sudah diproses.');
                }

                $total    = (float) $order->total_harga;
                $feeMethod = $payment->kanal_pembayaran === 'dana' ? 'dana' : 'transfer';
                $fee      = PlatformSetting::calculatePlatformFee($total, $feeMethod);
                $keSeller = round($total - $fee, 2);

                $payment->update([
                    'status'            => 'diterima',
                    'dikonfirmasi_oleh' => null,
                    'dikonfirmasi_at'   => now(),
                    'catatan_penolakan' => null,
                ]);

                $order->update([
                    'status_pembayaran' => 'dibayar',
                    'escrow_status'     => 'dana_ditahan',
                    'nominal_escrow'    => $total,
                    'fee_platform'      => $fee,
                    'nominal_ke_seller' => $keSeller,
                    'dana_ditahan_at'   => now(),
                ]);
                Notification::where('tipe', 'bukti_transfer_diunggah')
                    ->where('ref_id', $order->id)
                    ->update(['is_read' => true]);

                EscrowLedger::catat(
                    $order->id,
                    'dana_masuk_dari_buyer',
                    $total,
                    'Transfer dari buyer untuk order ' . $order->kode_order
                );

                if ($fee > 0) {
                    EscrowLedger::catat(
                        $order->id,
                        'fee_platform',
                        -1 * $fee,
                        'Fee platform (transfer) order ' . $order->kode_order
                    );
                }

                Notification::create([
                    'user_id' => $order->buyer_id,
                    'tipe'    => 'pembayaran_diverifikasi',
                    'judul'   => 'Pembayaran Diverifikasi Admin',
                    'pesan'   => 'Bukti transfer pesanan #' . $order->kode_order .
                                 ' telah diverifikasi. Dana ditahan admin.',
                    'ref_id'  => $order->id,
                ]);

                Notification::create([
                    'user_id' => $order->seller_id,
                    'tipe'    => 'siap_kirim',
                    'judul'   => 'Pesanan Siap Dikirim',
                    'pesan'   => 'Dana pesanan #' . $order->kode_order .
                                 ' sudah ditahan admin. Silakan kirim barang.',
                    'ref_id'  => $order->id,
                ]);
            });

            return back()->with('success', 'Pembayaran diverifikasi. Dana ditahan admin.');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Terjadi kesalahan saat memverifikasi pembayaran.');
        }
    }

    public function rejectProof(Request $request, $order_id)
    {
        $validated = $request->validate([
            'catatan_penolakan' => 'required|string|min:5|max:1000',
        ]);

        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            abort(403);
        }

        try {
            DB::transaction(function () use ($order_id, $validated) {
                $order = Order::lockForUpdate()->findOrFail($order_id);

                if ($order->metode_pembayaran !== 'transfer') {
                    throw new RuntimeException('Penolakan bukti hanya untuk pembayaran transfer.');
                }

                if ($order->status_pembayaran !== 'menunggu_verifikasi') {
                    throw new RuntimeException('Tidak ada bukti transfer yang menunggu verifikasi.');
                }

                $payment = Payment::where('order_id', $order->id)->lockForUpdate()->first();

                if (!$payment || $payment->status !== 'menunggu') {
                    throw new RuntimeException('Bukti transfer tidak ditemukan atau sudah diproses.');
                }

                $payment->update([
                    'status'            => 'ditolak',
                    'catatan_penolakan' => $validated['catatan_penolakan'],
                    'dikonfirmasi_at'   => now(),
                ]);

                $order->update([
                    'status_pembayaran' => 'ditolak',
                    'escrow_status'     => 'belum_ada_dana',
                ]);
                Notification::where('tipe', 'bukti_transfer_diunggah')
                    ->where('ref_id', $order->id)
                    ->update(['is_read' => true]);

                Notification::create([
                    'user_id' => $order->buyer_id,
                    'tipe'    => 'bukti_ditolak',
                    'judul'   => 'Bukti Transfer Ditolak',
                    'pesan'   => 'Bukti transfer pesanan #' . $order->kode_order .
                                 ' ditolak admin. Alasan: ' . $validated['catatan_penolakan'] .
                                 '. Silakan unggah ulang.',
                    'ref_id'  => $order->id,
                ]);
            });

            return back()->with('success', 'Bukti transfer ditolak. Buyer dapat unggah ulang.');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Terjadi kesalahan saat menolak bukti transfer.');
        }
    }

    public function confirmCodBuyer($order_id)
    {
        return $this->processCodConfirmation($order_id, 'buyer');
    }

    public function confirmCodSeller($order_id)
    {
        return $this->processCodConfirmation($order_id, 'seller');
    }

    private function processCodConfirmation($order_id, $role)
    {
        $userId = Auth::guard('web')->id();

        try {
            DB::transaction(function () use ($order_id, $role, $userId) {
                $orderQuery = Order::whereKey($order_id);

                if ($role === 'buyer') {
                    $orderQuery->where('buyer_id', $userId);
                } else {
                    $orderQuery->where('seller_id', $userId);
                }

                $order = $orderQuery->lockForUpdate()->firstOrFail();

                if ($order->metode_pembayaran !== 'cod') {
                    throw new RuntimeException('Konfirmasi ini hanya berlaku untuk pembayaran COD.');
                }

                if ($order->status_pesanan !== 'diproses') {
                    throw new RuntimeException('Pesanan tidak dalam status yang dapat dikonfirmasi.');
                }

                $payment = Payment::where('order_id', $order->id)->lockForUpdate()->first();

                if (!$payment || $payment->metode !== 'cod') {
                    throw new RuntimeException('Data pembayaran COD tidak ditemukan.');
                }

                if ($payment->status === 'ditolak') {
                    throw new RuntimeException('Pembayaran COD tidak dapat dikonfirmasi.');
                }

                if ($role === 'buyer') {
                    if ($payment->cod_buyer_confirmed_at) {
                        throw new RuntimeException('Pembeli sudah mengonfirmasi transaksi ini.');
                    }
                    $payment->cod_buyer_confirmed_at = now();
                } else {
                    if ($payment->cod_seller_confirmed_at) {
                        throw new RuntimeException('Penjual sudah mengonfirmasi transaksi ini.');
                    }
                    $payment->cod_seller_confirmed_at = now();
                }

                $payment->save();

                if ($payment->isCodConfirmedByBoth()) {
                    $payment->update([
                        'status'            => 'diterima',
                        'dikonfirmasi_oleh' => $userId,
                        'dikonfirmasi_at'   => now(),
                    ]);

                    $order->update([
                        'status_pembayaran' => 'dibayar',
                        'status_pesanan'    => 'selesai',
                        'escrow_status'     => 'dana_dicairkan',
                        'dana_dicairkan_at' => now(),
                    ]);

                    $order->load('items.product');

                    foreach ($order->items as $item) {
                        $product = $item->product;
                        if ($product && (int) $product->stok <= 0 && $product->status === 'dipesan') {
                            $product->update(['status' => 'terjual']);
                        }
                    }

                    Notification::create([
                        'user_id' => $order->buyer_id,
                        'tipe'    => 'transaksi_cod_selesai',
                        'judul'   => 'Transaksi COD Selesai',
                        'pesan'   => 'Kedua pihak konfirmasi transaksi COD #' . $order->kode_order . '.',
                        'ref_id'  => $order->id,
                    ]);

                    Notification::create([
                        'user_id' => $order->seller_id,
                        'tipe'    => 'transaksi_cod_selesai',
                        'judul'   => 'Transaksi COD Selesai',
                        'pesan'   => 'Kedua pihak konfirmasi transaksi COD #' . $order->kode_order . '.',
                        'ref_id'  => $order->id,
                    ]);
                } else {
                    $recipientId = $role === 'buyer' ? $order->seller_id : $order->buyer_id;

                    Notification::create([
                        'user_id' => $recipientId,
                        'tipe'    => 'konfirmasi_cod',
                        'judul'   => 'Menunggu Konfirmasi COD',
                        'pesan'   => ($role === 'buyer' ? 'Pembeli' : 'Penjual') .
                                     ' telah konfirmasi COD #' . $order->kode_order .
                                     '. Silakan konfirmasi Anda.',
                        'ref_id'  => $order->id,
                    ]);
                }
            });

            return back()->with('success', 'Konfirmasi COD berhasil disimpan.');
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Terjadi kesalahan saat memproses konfirmasi COD.');
        }
    }
}