<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $table = 'complaints';

    protected $fillable = [
        'order_id',
        'pelapor_id',
        'deskripsi',
        'bukti',
        'status',
        'tanggapan_admin',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }
}