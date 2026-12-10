<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->foreignId('seller_id')->constrained('users');
            $table->decimal('nominal', 12, 2);
            $table->string('bank_tujuan')->nullable();
            $table->string('nomor_rekening_tujuan')->nullable();
            $table->string('nama_pemilik_tujuan')->nullable();
            $table->string('status', 20)->default('pending'); // pending, ditransfer, gagal
            $table->string('bukti_transfer')->nullable();
            $table->timestamp('ditransfer_at')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payouts');
    }
};