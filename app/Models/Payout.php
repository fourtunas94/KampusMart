<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    protected $table = 'payouts';

    protected $fillable = [
        'order_id', 'seller_id', 'nominal',
        'bank_tujuan', 'nomor_rekening_tujuan', 'nama_pemilik_tujuan',
        'metode_pencairan_tujuan',
        'status', 'bukti_transfer', 'ditransfer_at', 'catatan',
    ];

    protected $casts = [
        'nominal'       => 'decimal:2',
        'ditransfer_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}