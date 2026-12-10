<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status_pesanan', 40)
                ->default('menunggu_konfirmasi_penjual')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status_pesanan', [
                'menunggu_konfirmasi_penjual',
                'diproses',
                'dibatalkan',
                'kedaluwarsa',
                'selesai',
            ])->default('menunggu_konfirmasi_penjual')->change();
        });
    }
};
