<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('delivery_confirmed_at')->nullable();
            $table->foreignId('delivery_confirmed_by')
                ->nullable()
                ->constrained('admins')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['delivery_confirmed_by']);
            $table->dropColumn(['delivery_confirmed_at', 'delivery_confirmed_by']);
        });
    }
};
