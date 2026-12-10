<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('seeders.admin_email');
        $password = config('seeders.admin_password');

        if (blank($email) || blank($password)) {
            if (DB::table('admins')->exists()) {
                return;
            }

            if (! app()->environment(['local', 'testing'])) {
                throw new RuntimeException(
                    'Set ADMIN_SEED_EMAIL and ADMIN_SEED_PASSWORD before seeding the production database.'
                );
            }

            $email = 'admin@polmed.ac.id';
            $password = 'admin123';
        }

        if (app()->environment('production') && strlen($password) < 16) {
            throw new RuntimeException(
                'ADMIN_SEED_PASSWORD must contain at least 16 characters in production.'
            );
        }

        if (DB::table('admins')->where('email', $email)->exists()) {
            return;
        }

        DB::table('admins')->insert([
            'nama' => 'Administrator',
            'email' => $email,
            'password' => Hash::make($password),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
