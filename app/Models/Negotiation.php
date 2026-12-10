<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Negotiation extends Model
{
    protected $table = 'negotiations';

    protected $fillable = [
        'chat_id',
        'product_id',
        'penawar_id',
        'harga_tawaran',
        'status',
    ];

    protected $casts = [
        'harga_tawaran' => 'decimal:2',
    ];

    public function chat()
    {
        return $this->belongsTo(Chat::class, 'chat_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function penawar()
    {
        return $this->belongsTo(User::class, 'penawar_id');
    }
}
