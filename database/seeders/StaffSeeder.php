<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $daftarStaff = [
            [
                'nama' => 'Budi Santoso',
                'posisi' => 'Petugas Kebersihan',
                'area' => 'Lantai 1',
                'detail' => 'Bertanggung jawab menjaga kebersihan area lantai 1.',
            ],
            [
                'nama' => 'Dina Permata',
                'posisi' => 'Petugas Keamanan',
                'area' => 'Area Depan',
                'detail' => 'Bertanggung jawab menjaga keamanan lingkungan kos.',
            ],
        ];

        foreach ($daftarStaff as $staff) {
            Staff::firstOrCreate(
                [
                    'nama' => $staff['nama'],
                    'posisi' => $staff['posisi'],
                ],
                $staff
            );
        }
    }
}