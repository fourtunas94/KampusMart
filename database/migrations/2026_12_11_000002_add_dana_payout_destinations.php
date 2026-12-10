<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->string('nama_pemilik_dana', 100)->nullable();
            $table->string('nomor_dana', 30)->nullable();
        });

        Schema::table('payouts', function (Blueprint $table) {
            $table->string('metode_pencairan_tujuan', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payouts', function (Blueprint $table) {
            $table->dropColumn('metode_pencairan_tujuan');
        });

        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->dropColumn(['nama_pemilik_dana', 'nomor_dana']);
        });
    }
};
