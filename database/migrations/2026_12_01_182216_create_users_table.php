<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap', 100);
            $table->string('nim', 20)->unique();
            $table->string('program_studi', 100);
            $table->string('email', 150)->unique();
            $table->string('nomor_hp', 20);
            $table->string('password');
            $table->string('foto_profil')->nullable();
            $table->string('foto_ktm');
            $table->enum('status_akun', [
                'menunggu_verifikasi',
                'disetujui',
                'ditolak',
                'ditangguhkan',
            ])->default('menunggu_verifikasi');
            $table->text('alasan_penolakan')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->index('status_akun');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};