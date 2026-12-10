<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories');
            $table->string('nama_produk', 150);
            $table->text('deskripsi');
            $table->enum('kondisi', [
                'baru',
                'seperti_baru',
                'bekas_sangat_baik',
                'bekas_baik',
                'bekas_cukup_baik',
            ]);
            $table->decimal('harga_awal', 12, 2);
            $table->unsignedInteger('stok')->default(1);
            $table->boolean('is_negotiable')->default(false);
            $table->enum('metode_penyerahan', ['kampus', 'pengiriman', 'keduanya']);
            $table->boolean('pernyataan_jujur')->default(true);
            $table->enum('status', [
                'menunggu_persetujuan',
                'tersedia',
                'dipesan',
                'terjual',
                'ditolak',
            ])->default('menunggu_persetujuan');
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('category_id');
            $table->index('seller_id');
            $table->index('harga_awal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};