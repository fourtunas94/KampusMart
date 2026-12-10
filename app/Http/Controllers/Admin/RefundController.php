<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use App\Models\Order;
use App\Models\BankAccount;
use App\Models\Payout;
use App\Models\EscrowLedger;
use App\Models\Notification;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class RefundController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'status' => 'nullable|in:all,diajukan,disetujui,ditolak,ditransfer',
        ]);
        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? 'all';

        $query = Refund::with(['order', 'buyer.bankAccount', 'complaint']);

        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->whereHas('order', function ($query) use ($search) {
                    $query->where('kode_order', 'like', '%' . $search . '%');
                })->orWhereHas('buyer', function ($query) use ($search) {
                    $query->where('nama_lengkap', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $refunds = $query
            ->orderByRaw("CASE status WHEN 'diajukan' THEN 1 WHEN 'ditolak' THEN 2 WHEN 'disetujui' THEN 3 WHEN 'ditransfer' THEN 4 ELSE 5 END")
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.refunds.index', compact('refunds'));
    }

    public function approve(Request $request, $id)
    {
        $validated = $request->validate([
            'bukti_transfer_balik' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'metode_transfer_balik' => 'required|in:bank_transfer,dana',
            'catatan_admin'        => 'nullable|string',
        ]);

        $path = $request->file('bukti_transfer_balik')->store('bukti-refund', 'public');

        try {
            DB::transaction(function () use ($id, $path, $validated) {
                $refund = Refund::with('complaint')->lockForUpdate()->findOrFail($id);

                if ($refund->status !== 'diajukan') {
                    throw new RuntimeException('Refund sudah diproses.');
                }

                $order = Order::lockForUpdate()->findOrFail($refund->order_id);

                if ($order->escrow_status !== 'dana_ditahan') {
                    throw new RuntimeException('Status escrow pesanan tidak valid untuk refund.');
                }

                $buyerBankAccount = BankAccount::where('user_id', $refund->buyer_id)
                    ->lockForUpdate()
                    ->first();

                if ($validated['metode_transfer_balik'] === 'dana') {
                    $bankName = 'DANA';
                    $accountNumber = $buyerBankAccount?->nomor_dana;
                    $accountHolder = $buyerBankAccount?->nama_pemilik_dana;
                } else {
                    $bankName = $buyerBankAccount?->nama_bank;
                    $accountNumber = $buyerBankAccount?->nomor_rekening;
                    $accountHolder = $buyerBankAccount?->nama_pemilik;
                }

                if (!$bankName || !$accountNumber || !$accountHolder) {
                    throw new RuntimeException(
                        'Buyer belum melengkapi tujuan transfer yang dipilih di halaman Profil.'
                    );
                }

                // Batalkan antrean payout pending bila ada agar tidak terjadi pencairan ganda.
                Payout::where('order_id', $order->id)
                    ->where('status', 'pending')
                    ->update([
                        'status'  => 'gagal',
                        'catatan' => 'Dibatalkan karena refund disetujui admin.',
                    ]);

                $refund->update([
                    'status'               => 'ditransfer',
                    'bukti_transfer_balik' => $path,
                    'metode_transfer_balik' => $validated['metode_transfer_balik'],
                    'bank_tujuan_balik' => $bankName,
                    'nomor_rekening_tujuan_balik' => $accountNumber,
                    'nama_pemilik_tujuan_balik' => $accountHolder,
                    'ditransfer_at'        => now(),
                    'catatan_admin'        => $validated['catatan_admin'],
                ]);

                if ($refund->complaint) {
                    $refund->complaint->update([
                        'status'          => 'selesai',
                        'tanggapan_admin' => $validated['catatan_admin'],
                    ]);
                }

                $order->update([
                    'status_pesanan'       => 'selesai',
                    'escrow_status'        => 'dana_dikembalikan',
                    'dana_dikembalikan_at' => now(),
                    'bukti_refund_admin'   => $path,
                ]);

                EscrowLedger::catat(
                    $order->id,
                    'refund_ke_buyer',
                    -1 * (float) $refund->nominal,
                    'Refund ke buyer order ' . $order->kode_order
                );

                Notification::create([
                    'user_id' => $refund->buyer_id,
                    'tipe'    => 'refund_ditransfer',
                    'judul'   => 'Refund Ditransfer',
                    'pesan'   => 'Refund untuk order #' . $order->kode_order . ' telah ditransfer melalui ' .
                        ($validated['metode_transfer_balik'] === 'dana' ? 'DANA.' : 'Transfer Bank.'),
                    'ref_id'  => $order->id,
                ]);

                Notification::create([
                    'user_id' => $order->seller_id,
                    'tipe'    => 'refund_ditransfer',
                    'judul'   => 'Refund Telah Ditransfer',
                    'pesan'   => 'Refund untuk pesanan #' . $order->kode_order . ' telah disetujui dan ditransfer kepada buyer melalui ' .
                        ($validated['metode_transfer_balik'] === 'dana' ? 'DANA.' : 'Transfer Bank.'),
                    'ref_id'  => $order->id,
                ]);
                Notification::where('tipe', 'komplain_diajukan')
                    ->where('ref_id', $order->id)
                    ->update(['is_read' => true]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);

            if ($e instanceof RuntimeException) {
                return back()->with('error', $e->getMessage());
            }

            report($e);
            return back()->with('error', 'Terjadi kesalahan saat memproses refund.');
        }

        return back()->with('success', 'Refund disetujui dan ditransfer.');
    }

    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'catatan_admin' => 'required|string|min:5',
        ]);

        $wasPartiallyRejected = false;

        try {
            $processed = DB::transaction(function () use ($id, $validated, &$wasPartiallyRejected) {
                $refund = Refund::with(['order', 'complaint'])
                    ->lockForUpdate()
                    ->findOrFail($id);

                $wasPartiallyRejected = $refund->status === 'ditolak';
                $canRecoverPartialReject = $wasPartiallyRejected
                    && $refund->complaint
                    && $refund->complaint->status !== 'selesai';

                if ($refund->status !== 'diajukan' && !$canRecoverPartialReject) {
                    return false;
                }

                $refund->update([
                    'status' => 'ditolak',
                    'catatan_admin' => $validated['catatan_admin'],
                ]);

                if ($refund->complaint) {
                    $refund->complaint->update([
                        'status' => 'selesai',
                        'tanggapan_admin' => $validated['catatan_admin'],
                    ]);
                }

                $order = $refund->order;
                $notifications = [
                    [
                        'user_id' => $refund->buyer_id,
                        'judul' => 'Refund Ditolak',
                        'pesan' => 'Refund untuk order #' . $order->kode_order .
                            ' ditolak admin. Alasan: ' . $validated['catatan_admin'],
                    ],
                    [
                        'user_id' => $order->seller_id,
                        'judul' => 'Pengajuan Refund Ditolak',
                        'pesan' => 'Pengajuan refund untuk pesanan #' . $order->kode_order .
                            ' ditolak admin. Alasan: ' . $validated['catatan_admin'],
                    ],
                ];

                foreach ($notifications as $notification) {
                    $alreadyNotified = Notification::where('user_id', $notification['user_id'])
                        ->where('tipe', 'refund_ditolak')
                        ->where('ref_id', $order->id)
                        ->exists();

                    if (!$alreadyNotified) {
                        Notification::create([
                            ...$notification,
                            'tipe' => 'refund_ditolak',
                            'ref_id' => $order->id,
                        ]);
                    }
                }

                Notification::where('tipe', 'komplain_diajukan')
                    ->where('ref_id', $order->id)
                    ->update(['is_read' => true]);

                return true;
            });
        } catch (QueryException $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat menolak refund. Silakan coba lagi.');
        }

        if (!$processed) {
            return back()->with('error', 'Refund sudah diproses.');
        }

        return back()->with(
            'success',
            $wasPartiallyRejected
                ? 'Status komplain berhasil diselesaikan.'
                : 'Refund ditolak.'
        );
    }

    public function reopen($id)
    {
        try {
            $reopened = DB::transaction(function () use ($id) {
                $refund = Refund::with(['order', 'complaint'])
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($refund->status !== 'ditolak') {
                    return false;
                }

                $refund->update(['status' => 'diajukan']);

                if ($refund->complaint) {
                    $refund->complaint->update([
                        'status' => 'diproses',
                        'tanggapan_admin' => null,
                    ]);
                }

                $order = $refund->order;
                Notification::whereIn('user_id', [$refund->buyer_id, $order->seller_id])
                    ->where('ref_id', $order->id)
                    ->whereIn('tipe', ['refund_ditolak', 'refund_ditinjau_ulang'])
                    ->update(['is_read' => true]);

                foreach ([
                    [
                        'user_id' => $refund->buyer_id,
                        'judul' => 'Refund Ditinjau Ulang',
                        'pesan' => 'Pengajuan refund untuk order #' . $order->kode_order .
                            ' dibuka kembali dan sedang ditinjau admin.',
                    ],
                    [
                        'user_id' => $order->seller_id,
                        'judul' => 'Pengajuan Refund Ditinjau Ulang',
                        'pesan' => 'Pengajuan refund untuk pesanan #' . $order->kode_order .
                            ' dibuka kembali dan sedang ditinjau admin.',
                    ],
                ] as $notification) {
                    Notification::create([
                        ...$notification,
                        'tipe' => 'refund_ditinjau_ulang',
                        'ref_id' => $order->id,
                    ]);
                }

                return true;
            });
        } catch (QueryException $e) {
            report($e);

            return back()->with('error', 'Terjadi kesalahan saat membuka kembali refund.');
        }

        if (!$reopened) {
            return back()->with('error', 'Hanya refund yang ditolak yang dapat ditinjau ulang.');
        }

        return back()->with('success', 'Refund dibuka kembali dan menunggu peninjauan admin.');
    }
}
