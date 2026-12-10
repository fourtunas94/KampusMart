<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('latitude_penyerahan', 10, 7)->nullable()->after('lokasi_penyerahan');
            $table->decimal('longitude_penyerahan', 10, 7)->nullable()->after('latitude_penyerahan');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['latitude_penyerahan', 'longitude_penyerahan']);
        });
    }
};
