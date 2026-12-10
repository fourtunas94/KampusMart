<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nama_lengkap',
        'jenis_pengguna',
        'is_polmed',
        'polmed_verified_at',
        'has_paid_registration_fee',
        'registration_fee_paid_at',
        'registration_fee_amount',
        'registration_fee_proof',
        'username',
        'nim',
        'program_studi',
        'email',
        'nomor_hp',
        'password',
        'foto_profil',
        'foto_ktm',
        'status_akun',
        'alasan_penolakan',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at'         => 'datetime',
        'is_polmed'                 => 'boolean',
        'polmed_verified_at'        => 'datetime',
        'has_paid_registration_fee' => 'boolean',
        'registration_fee_paid_at'  => 'datetime',
    ];

    // ============ RELASI ============

    public function bankAccount()
    {
        return $this->hasOne(BankAccount::class);
    }

    public function hasPayoutDestination(): bool
    {
        $account = $this->bankAccount;

        return $account !== null && (
            (filled($account->nama_bank) && filled($account->nama_pemilik) && filled($account->nomor_rekening))
            || (filled($account->nama_pemilik_dana) && filled($account->nomor_dana))
        );
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    public function cart()
    {
        return $this->hasOne(Cart::class, 'buyer_id');
    }

    public function ordersAsBuyer()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function ordersAsSeller()
    {
        return $this->hasMany(Order::class, 'seller_id');
    }

    public function chatsAsBuyer()
    {
        return $this->hasMany(Chat::class, 'buyer_id');
    }

    public function chatsAsSeller()
    {
        return $this->hasMany(Chat::class, 'seller_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function suspensions()
    {
        return $this->hasMany(AccountSuspension::class, 'user_id');
    }

    public function reviewsGiven()
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'seller_id');
    }

    // ============ HELPER ============

    public function isDisetujui(): bool
    {
        return $this->status_akun === 'disetujui';
    }

    public function isPolmed(): bool
    {
        return $this->is_polmed === true
            && $this->polmed_verified_at !== null;
    }

    public function perluBayarBiayaPendaftaran(): bool
    {
        return ! $this->isPolmed()
            && $this->has_paid_registration_fee === false;
    }

    public function bolehJual(): bool
    {
        if (! $this->isDisetujui()) {
            return false;
        }

        if ($this->isPolmed()) {
            return true;
        }

        return $this->has_paid_registration_fee === true;
    }

        public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'user_id');
    }
}