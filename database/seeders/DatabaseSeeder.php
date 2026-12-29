<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat akun Admin, Petugas, dan Pelanggan
        $this->call(UserSeeder::class);

        // 2. Membuat data tipe kamar
        $this->call(TipeKamarSeeder::class);

        // 3. Membuat data pemesanan kamar
        $this->call(PemesananKamarSeeder::class);

        // 4. Membuat data penghuni
        $this->call(PenghuniSeeder::class);

        // 5. Membuat data staff
        $this->call(StaffSeeder::class);
    }
}