<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountSuspension extends Model
{
    protected $table = 'account_suspensions';

    protected $fillable = [
        'user_id',
        'admin_id',
        'alasan',
        'ditangguhkan_at',
        'diaktifkan_at',
        'status',
    ];

    protected $casts = [
        'ditangguhkan_at' => 'datetime',
        'diaktifkan_at'   => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}