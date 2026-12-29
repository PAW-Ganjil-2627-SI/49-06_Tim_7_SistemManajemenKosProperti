<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Menjalankan seeder semua modul. Urutannya penting:
     * pesanan membutuhkan akun dan tipe kamar.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            TipeKamarSeeder::class,       // Fitur A (Basmal)
            PenghuniSeeder::class,        // Fitur B (Fiorello)
            StaffSeeder::class,           // Fitur C (Nazwa)
            PemesananKamarSeeder::class,
        ]);
    }
}
