<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Status escrow terpisah dari status_pesanan
            $table->string('escrow_status', 30)->default('belum_ada_dana')->after('status_pembayaran');

            // Nominal
            $table->decimal('nominal_escrow', 12, 2)->default(0)->after('escrow_status');
            $table->decimal('fee_platform', 12, 2)->default(0)->after('nominal_escrow');
            $table->decimal('nominal_ke_seller', 12, 2)->default(0)->after('fee_platform');

            // Tracking waktu
            $table->timestamp('dana_ditahan_at')->nullable()->after('nominal_ke_seller');
            $table->timestamp('dikirim_at')->nullable();
            $table->timestamp('diterima_at')->nullable();
            $table->timestamp('dana_dicairkan_at')->nullable();
            $table->timestamp('dana_dikembalikan_at')->nullable();
            $table->timestamp('auto_complete_at')->nullable();

            // Bukti
            $table->string('bukti_kirim_seller')->nullable();
            $table->string('bukti_terima_buyer')->nullable();
            $table->string('bukti_payout_admin')->nullable();
            $table->string('bukti_refund_admin')->nullable();

            $table->index('escrow_status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['escrow_status']);
            $table->dropColumn([
                'escrow_status', 'nominal_escrow', 'fee_platform', 'nominal_ke_seller',
                'dana_ditahan_at', 'dikirim_at', 'diterima_at',
                'dana_dicairkan_at', 'dana_dikembalikan_at', 'auto_complete_at',
                'bukti_kirim_seller', 'bukti_terima_buyer',
                'bukti_payout_admin', 'bukti_refund_admin',
            ]);
        });
    }
};