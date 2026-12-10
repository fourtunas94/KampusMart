<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $table = 'chats';

    // TAMBAHKAN BARIS INI
    protected $fillable = [
        'buyer_id',
        'seller_id',
        'product_id',
    ];

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'chat_id')->orderBy('created_at');
    }

    public function lastMessage()
    {
        return $this->hasOne(Message::class, 'chat_id')->latestOfMany();
    }
}