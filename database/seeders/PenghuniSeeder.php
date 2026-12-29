<?php

namespace Database\Seeders;

use App\Models\Penghuni;
use Illuminate\Database\Seeder;

class PenghuniSeeder extends Seeder
{
    public function run(): void
    {
        $daftarPenghuni = [
            [
                'nama' => 'Andi Pratama',
                'identitas' => 'DUMMY-PGH-001',
                'pekerjaan' => 'Mahasiswa',
                'telp' => '081234567890',
            ],
            [
                'nama' => 'Siti Rahma',
                'identitas' => 'DUMMY-PGH-002',
                'pekerjaan' => 'Karyawan Swasta',
                'telp' => '081234567891',
            ],
        ];

        foreach ($daftarPenghuni as $penghuni) {
            Penghuni::firstOrCreate(
                ['identitas' => $penghuni['identitas']],
                $penghuni
            );
        }
    }
}