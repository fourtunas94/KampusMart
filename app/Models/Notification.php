<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'user_id',
        'admin_id',
        'tipe',
        'judul',
        'pesan',
        'ref_id',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public static function notifyAdmins(string $type, string $title, string $message, ?int $referenceId = null): void
    {
        Admin::query()->pluck('id')->each(function ($adminId) use ($type, $title, $message, $referenceId) {
            static::create([
                'admin_id' => $adminId,
                'tipe' => $type,
                'judul' => $title,
                'pesan' => $message,
                'ref_id' => $referenceId,
            ]);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}