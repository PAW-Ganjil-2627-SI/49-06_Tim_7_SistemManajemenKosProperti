<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Akun contoh untuk setiap role. Kata sandi semuanya: password
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $daftarAkun = [
            ['nama' => 'Admin Kos', 'email' => 'admin@gmail.com', 'role' => 'admin'],
            ['nama' => 'Petugas Kos', 'email' => 'petugas@gmail.com', 'role' => 'petugas'],
            ['nama' => 'User Kos', 'email' => 'user@gmail.com', 'role' => 'user'],
        ];

        foreach ($daftarAkun as $akun) {
            User::firstOrCreate(['email' => $akun['email']], $akun + ['password' => 'password']);
        }
    }
}
