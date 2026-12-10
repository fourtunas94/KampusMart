<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EscrowLedger extends Model
{
    protected $table = 'escrow_ledgers';

    protected $fillable = [
        'order_id', 'tipe', 'nominal', 'saldo_setelah', 'keterangan',
    ];

    protected $casts = [
        'nominal'       => 'decimal:2',
        'saldo_setelah' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Catat transaksi ke ledger, sekaligus hitung saldo setelahnya.
     *
     * @param  string  $tipe         dana_masuk_dari_buyer | fee_platform | payout_ke_seller | refund_ke_buyer | biaya_pendaftaran
     * @param  float   $nominal      positif = dana masuk, negatif = dana keluar
     */
    public static function catat(?int $orderId, string $tipe, float $nominal, ?string $keterangan = null): self
    {
        $saldoSebelum = (float) static::sum('nominal');
        $saldoSetelah = $saldoSebelum + $nominal;

        return static::create([
            'order_id'      => $orderId,
            'tipe'          => $tipe,
            'nominal'       => $nominal,
            'saldo_setelah' => $saldoSetelah,
            'keterangan'    => $keterangan,
        ]);
    }
}