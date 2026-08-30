<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun ADMIN
        User::create([
            'name'     => 'Admin Finora',
            'email'    => 'admin@finora.test',
            'password' => 'password123',
            'role'     => 'admin',
        ]);

        // Akun USER biasa (untuk demo/testing)
        User::create([
            'name'     => 'Demo User',
            'email'    => 'user@finora.test',
            'password' => 'password123',
            'role'     => 'user',
        ]);
    }
}