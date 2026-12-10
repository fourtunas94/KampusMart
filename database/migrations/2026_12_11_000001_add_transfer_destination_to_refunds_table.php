<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            $table->string('metode_transfer_balik', 30)->nullable();
            $table->string('bank_tujuan_balik', 50)->nullable();
            $table->string('nomor_rekening_tujuan_balik', 30)->nullable();
            $table->string('nama_pemilik_tujuan_balik', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('refunds', function (Blueprint $table) {
            $table->dropColumn([
                'metode_transfer_balik',
                'bank_tujuan_balik',
                'nomor_rekening_tujuan_balik',
                'nama_pemilik_tujuan_balik',
            ]);
        });
    }
};
