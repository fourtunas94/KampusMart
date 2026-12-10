<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $table = 'order_items';

    protected $fillable = [
        'order_id',
        'product_id',
        'qty',
        'harga_awal',
        'harga_transaksi',
    ];

    protected $casts = [
        'harga_awal'      => 'decimal:2',
        'harga_transaksi' => 'decimal:2',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function subtotal()
    {
        return $this->harga_transaksi * $this->qty;
    }
}