<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payout;
use App\Models\Order;
use App\Models\BankAccount;
use App\Models\Refund;
use App\Models\EscrowLedger;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class PayoutController extends Controller
{
    public function index()
    {
        $payouts = Payout::with(['order', 'seller.bankAccount'])
            ->orderByRaw("CASE status WHEN 'pending' THEN 1 WHEN 'ditransfer' THEN 2 ELSE 3 END")
            ->latest()
            ->get();

        return view('admin.payouts.index', compact('payouts'));
    }

    public function markTransferred(Request $request, $id)
    {
        $validated = $request->validate([
            'metode_pencairan' => 'required|in:bank_transfer,dana',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->file('bukti_transfer')->store('bukti-payout', 'public');

        try {
            DB::transaction(function () use ($id, $path, $validated) {
                $payout = Payout::lockForUpdate()->findOrFail($id);

                if ($payout->status !== 'pending') {
                    throw new RuntimeException('Payout sudah diproses.');
                }

                $order = Order::lockForUpdate()->findOrFail($payout->order_id);

                if ($order->escrow_status !== 'dana_ditahan') {
                    throw new RuntimeException('Status escrow pesanan tidak valid untuk pencairan.');
                }

                if (Refund::where('order_id', $order->id)
                    ->whereIn('status', ['diajukan', 'disetujui', 'ditransfer'])
                    ->exists()) {
                    throw new RuntimeException('Terdapat pengajuan refund aktif untuk pesanan ini.');
                }

                $sellerBankAccount = BankAccount::where('user_id', $payout->seller_id)
                    ->lockForUpdate()
                    ->first();
                if ($validated['metode_pencairan'] === 'dana') {
                    $bankName = 'DANA';
                    $accountNumber = $sellerBankAccount?->nomor_dana;
                    $accountHolder = $sellerBankAccount?->nama_pemilik_dana;
                } else {
                    $bankName = filled($sellerBankAccount?->nama_bank)
                        ? $sellerBankAccount->nama_bank
                        : $payout->bank_tujuan;
                    $accountNumber = filled($sellerBankAccount?->nomor_rekening)
                        ? $sellerBankAccount->nomor_rekening
                        : $payout->nomor_rekening_tujuan;
                    $accountHolder = filled($sellerBankAccount?->nama_pemilik)
                        ? $sellerBankAccount->nama_pemilik
                        : $payout->nama_pemilik_tujuan;
                }

                if (!$bankName || !$accountNumber || !$accountHolder) {
                    throw new RuntimeException(
                        'Seller belum melengkapi tujuan payout yang dipilih di halaman Profil. Payout belum dapat ditandai ditransfer.'
                    );
                }

                $payout->update([
                    'bank_tujuan'           => $bankName,
                    'nomor_rekening_tujuan' => $accountNumber,
                    'nama_pemilik_tujuan'   => $accountHolder,
                    'metode_pencairan_tujuan' => $validated['metode_pencairan'],
                    'status'         => 'ditransfer',
                    'bukti_transfer' => $path,
                    'ditransfer_at'  => now(),
                ]);
                Notification::where('tipe', 'payout_siap_dicairkan')
                    ->where('ref_id', $order->id)
                    ->update(['is_read' => true]);

                $order->update([
                    'status_pesanan'     => 'selesai',
                    'escrow_status'      => 'dana_dicairkan',
                    'dana_dicairkan_at'  => now(),
                    'bukti_payout_admin' => $path,
                ]);

                EscrowLedger::catat(
                    $order->id,
                    'payout_ke_seller',
                    -1 * (float) $payout->nominal,
                    'Payout ke seller order ' . $order->kode_order
                );

                Notification::create([
                    'user_id' => $payout->seller_id,
                    'tipe'    => 'payout_ditransfer',
                    'judul'   => 'Dana Dicairkan',
                    'pesan'   => 'Dana untuk order #' . $order->kode_order . ' telah dicairkan melalui ' .
                                 ($validated['metode_pencairan'] === 'dana' ? 'DANA.' : 'Transfer Bank.'),
                    'ref_id'  => $order->id,
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);

            if ($e instanceof RuntimeException) {
                return back()->with('error', $e->getMessage());
            }

            report($e);
            return back()->with('error', 'Terjadi kesalahan saat memproses payout.');
        }

        return back()->with('success', 'Payout ditandai selesai.');
    }
}
