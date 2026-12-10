<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'kode_order',
        'buyer_id',
        'seller_id',
        'metode_pembayaran',
        'metode_penyerahan',
        'jadwal_penyerahan',
        'lokasi_penyerahan',
        'latitude_penyerahan',
        'longitude_penyerahan',
        'status_pesanan',
        'status_pembayaran',
        'escrow_status',
        'total_harga',
        'nominal_escrow',
        'fee_platform',
        'nominal_ke_seller',
        'batas_bayar',
        'dana_ditahan_at',
        'dikirim_at',
        'diterima_at',
        'dana_dicairkan_at',
        'dana_dikembalikan_at',
        'auto_complete_at',
        'delivery_confirmed_at',
        'delivery_confirmed_by',
        'bukti_kirim_seller',
        'bukti_terima_buyer',
        'bukti_payout_admin',
        'bukti_refund_admin',
    ];

    protected $casts = [
        'jadwal_penyerahan' => 'datetime',
        'batas_bayar' => 'datetime',
        'dana_ditahan_at' => 'datetime',
        'dikirim_at' => 'datetime',
        'diterima_at' => 'datetime',
        'dana_dicairkan_at' => 'datetime',
        'dana_dikembalikan_at' => 'datetime',
        'auto_complete_at' => 'datetime',
        'delivery_confirmed_at' => 'datetime',
        'total_harga' => 'decimal:2',
        'latitude_penyerahan' => 'decimal:7',
        'longitude_penyerahan' => 'decimal:7',
        'nominal_escrow' => 'decimal:2',
        'fee_platform' => 'decimal:2',
        'nominal_ke_seller' => 'decimal:2',
    ];

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'order_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class, 'order_id');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class, 'order_id');
    }

    public function feeLedger()
    {
        return $this->hasOne(SellerFeeLedger::class, 'order_id');
    }

    public function payout()
    {
        return $this->hasOne(Payout::class, 'order_id');
    }

    public function refund()
    {
        return $this->hasOne(Refund::class, 'order_id');
    }

    // ============ HELPER STATUS ============

    public function isSelesai(): bool
    {
        return $this->status_pesanan === 'selesai';
    }

    public function isDibatalkan(): bool
    {
        return in_array($this->status_pesanan, ['dibatalkan', 'kedaluwarsa']);
    }

    public function isDanaDitahan(): bool
    {
        return $this->escrow_status === 'dana_ditahan';
    }

    public function isDanaCair(): bool
    {
        return $this->escrow_status === 'dana_dicairkan';
    }

    public function isDanaKembali(): bool
    {
        return $this->escrow_status === 'dana_dikembalikan';
    }

    public static function hasVerifiedTransferForSeller(int $sellerId, ?int $exceptOrderId = null): bool
    {
        $query = static::where('seller_id', $sellerId)
            ->where('metode_pembayaran', 'transfer')
            ->where('status_pembayaran', 'dibayar')
            ->whereIn('escrow_status', ['dana_ditahan', 'dana_dicairkan', 'dana_dikembalikan']);

        if ($exceptOrderId !== null) {
            $query->where('id', '!=', $exceptOrderId);
        }

        return $query->exists();
    }
}
