<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Membuat akun admin & petugas contoh hanya jika belum ada.
     * Kata sandi awal: password (segera ganti setelah login).
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            ['nama' => 'Admin Kos', 'password' => 'password', 'role' => 'admin'],
        );

        User::firstOrCreate(
            ['email' => 'petugas@gmail.com'],
            ['nama' => 'Petugas Kos', 'password' => 'password', 'role' => 'petugas'],
        );
    }
}
