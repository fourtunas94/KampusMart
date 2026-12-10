<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admins';

    protected $fillable = [
        'nama',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'admin_id');
    }

    public function suspensions()
    {
        return $this->hasMany(AccountSuspension::class, 'admin_id');
    }
}