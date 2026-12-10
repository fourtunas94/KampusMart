<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerFeeLedger extends Model
{
    protected $table = 'seller_fee_ledgers';

    protected $fillable = [
        'order_id',
        'seller_id',
        'buyer_id',
        'metode_pembayaran',
        'total_transaksi',
        'persentase_biaya',
        'jumlah_biaya',
        'pendapatan_penjual',
        'status',
        'dibayar_at',
    ];

    protected $casts = [
        'total_transaksi' => 'decimal:2',
        'persentase_biaya' => 'decimal:2',
        'jumlah_biaya' => 'decimal:2',
        'pendapatan_penjual' => 'decimal:2',
        'dibayar_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
}
