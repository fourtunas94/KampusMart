
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->timestamp('cod_buyer_confirmed_at')->nullable();
            $table->timestamp('cod_seller_confirmed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'cod_buyer_confirmed_at',
                'cod_seller_confirmed_at',
            ]);
        });
    }
};
