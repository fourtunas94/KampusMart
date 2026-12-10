<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    protected $table = 'refunds';

    protected $fillable = [
        'order_id', 'buyer_id', 'complaint_id', 'nominal',
        'alasan', 'deskripsi_alasan', 'status',
        'bukti_barang_retur', 'bukti_transfer_balik',
        'metode_transfer_balik', 'bank_tujuan_balik',
        'nomor_rekening_tujuan_balik', 'nama_pemilik_tujuan_balik',
        'ditransfer_at', 'catatan_admin',
    ];

    protected $casts = [
        'nominal'       => 'decimal:2',
        'ditransfer_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function complaint()
    {
        return $this->belongsTo(Complaint::class, 'complaint_id');
    }
}