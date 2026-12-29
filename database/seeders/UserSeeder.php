<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama' => 'Admin Kos',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'petugas@gmail.com'],
            [
                'nama' => 'Petugas Kos',
                'password' => 'password',
                'role' => 'petugas',
            ]
        );

        User::firstOrCreate(
            ['email' => 'pelanggan@gmail.com'],
            [
                'nama' => 'Pelanggan Contoh',
                'password' => 'password',
                'role' => 'user',
            ]
        );
    }
} 