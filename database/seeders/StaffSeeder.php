<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

/**
 * Fitur C (Nazwa) - Data Housekeeper / Staff. Semua data adalah contoh.
 */
class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $daftarStaff = [
            ['nama' => 'Rina Wulandari', 'posisi' => 'Housekeeper', 'area' => 'Lantai 1', 'detail' => 'Membersihkan koridor dan kamar mandi bersama setiap pagi.'],
            ['nama' => 'Joko Susilo', 'posisi' => 'Penjaga Kos', 'area' => 'Gerbang utama', 'detail' => 'Menjaga keamanan dan mencatat tamu pada malam hari.'],
            ['nama' => 'Dewi Lestari', 'posisi' => 'Housekeeper', 'area' => 'Lantai 2', 'detail' => 'Membersihkan dapur bersama dan area jemuran.'],
        ];

        foreach ($daftarStaff as $staff) {
            Staff::updateOrCreate(['nama' => $staff['nama']], $staff);
        }
    }
}
