<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('negotiations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_id')->constrained('chats')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('penawar_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('harga_tawaran', 12, 2);
            $table->enum('status', ['menunggu', 'diterima', 'ditolak', 'ditawar_balik'])
                  ->default('menunggu');
            $table->timestamps();

            $table->index('chat_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('negotiations');
    }
};