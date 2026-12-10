<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'order_id',
        'metode',
        'kanal_pembayaran',
        'bukti_transfer',
        'status',
        'catatan_penolakan',
        'dikonfirmasi_oleh',
        'dikonfirmasi_at',
        'cod_buyer_confirmed_at',
        'cod_seller_confirmed_at',
    ];

    protected $casts = [
        'dikonfirmasi_at' => 'datetime',
        'cod_buyer_confirmed_at' => 'datetime',
        'cod_seller_confirmed_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function confirmer()
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }

    public function isDiterima(): bool
    {
        return $this->status === 'diterima';
    }

    public function isCodConfirmedByBoth(): bool
    {
        return $this->metode === 'cod'
            && $this->cod_buyer_confirmed_at !== null
            && $this->cod_seller_confirmed_at !== null;
    }
}
