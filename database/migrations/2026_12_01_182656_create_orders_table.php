<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_order', 30)->unique();
            $table->foreignId('buyer_id')->constrained('users');
            $table->foreignId('seller_id')->constrained('users');
            $table->enum('metode_pembayaran', ['transfer', 'cod']);
            $table->enum('metode_penyerahan', ['kampus', 'pengiriman']);
            $table->dateTime('jadwal_penyerahan')->nullable();
            $table->string('lokasi_penyerahan')->nullable();
            $table->enum('status_pesanan', [
                'menunggu_konfirmasi_penjual',
                'diproses',
                'dibatalkan',
                'kedaluwarsa',
                'selesai',
            ])->default('menunggu_konfirmasi_penjual');
            $table->enum('status_pembayaran', [
                'belum_bayar',
                'menunggu_verifikasi',
                'ditolak',
                'dibayar',
            ])->default('belum_bayar');
            $table->decimal('total_harga', 12, 2)->default(0);
            $table->dateTime('batas_bayar')->nullable();
            $table->timestamps();

            $table->index('buyer_id');
            $table->index('seller_id');
            $table->index('status_pesanan');
            $table->index('status_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};