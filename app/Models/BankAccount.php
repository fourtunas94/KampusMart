<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
    protected $table = 'bank_accounts';

    protected $fillable = [
        'user_id',
        'nama_bank',
        'nama_pemilik',
        'nomor_rekening',
        'nama_pemilik_dana',
        'nomor_dana',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}