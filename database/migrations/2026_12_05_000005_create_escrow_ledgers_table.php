<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('escrow_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('tipe', 40);
            // dana_masuk_dari_buyer, fee_platform, payout_ke_seller,
            // refund_ke_buyer, biaya_pendaftaran
            $table->decimal('nominal', 12, 2);
            $table->decimal('saldo_setelah', 12, 2);
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index('tipe');
            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('escrow_ledgers');
    }
};