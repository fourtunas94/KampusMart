<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->foreignId('buyer_id')->constrained('users');
            $table->foreignId('complaint_id')->nullable()->constrained('complaints');
            $table->decimal('nominal', 12, 2);
            $table->string('alasan', 30); // tidak_sesuai, rusak, tidak_dikirim, lainnya
            $table->text('deskripsi_alasan')->nullable();
            $table->string('status', 20)->default('diajukan'); // diajukan, disetujui, ditolak, ditransfer
            $table->string('bukti_barang_retur')->nullable();
            $table->string('bukti_transfer_balik')->nullable();
            $table->timestamp('ditransfer_at')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};