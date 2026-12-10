
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_fee_ledgers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->unique()
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('seller_id')
                ->constrained('users');

            $table->foreignId('buyer_id')
                ->constrained('users');

            $table->enum('metode_pembayaran', ['transfer', 'cod']);

            $table->decimal('total_transaksi', 12, 2);
            $table->decimal('persentase_biaya', 5, 2);
            $table->decimal('jumlah_biaya', 12, 2);
            $table->decimal('pendapatan_penjual', 12, 2);

            $table->enum('status', [
                'menunggu',
                'lunas',
                'dibebaskan',
            ])->default('menunggu');

            $table->timestamp('dibayar_at')->nullable();
            $table->timestamps();

            $table->index('seller_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_fee_ledgers');
    }
};
