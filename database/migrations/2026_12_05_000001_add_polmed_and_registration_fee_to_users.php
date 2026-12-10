<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_polmed')->default(false)->after('jenis_pengguna');
            $table->timestamp('polmed_verified_at')->nullable()->after('is_polmed');

            $table->boolean('has_paid_registration_fee')->default(false)->after('polmed_verified_at');
            $table->timestamp('registration_fee_paid_at')->nullable()->after('has_paid_registration_fee');
            $table->unsignedInteger('registration_fee_amount')->default(5000)->after('registration_fee_paid_at');
            $table->string('registration_fee_proof')->nullable()->after('registration_fee_amount');

            $table->index('is_polmed');
            $table->index('has_paid_registration_fee');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['is_polmed']);
            $table->dropIndex(['has_paid_registration_fee']);
            $table->dropColumn([
                'is_polmed',
                'polmed_verified_at',
                'has_paid_registration_fee',
                'registration_fee_paid_at',
                'registration_fee_amount',
                'registration_fee_proof',
            ]);
        });
    }
};