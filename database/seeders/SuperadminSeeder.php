<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperadminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Superadmin KWS Utama
        User::updateOrCreate(
            ['email' => 'superadmin@kws.id'],
            [
                'name' => 'Superadmin KWS',
                'password' => Hash::make('PasswordKWS1920!'),
                'role' => UserRole::Superadmin,
                'email_verified_at' => now(),
            ]
        );

        // 2. Akun Admin Pengurus (Sebagai pembanding hak akses)
        User::updateOrCreate(
            ['email' => 'admin@kws.id'],
            [
                'name' => 'Admin Pengurus KWS',
                'password' => Hash::make('PasswordKWS1920!'),
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ]
        );
    }
}
