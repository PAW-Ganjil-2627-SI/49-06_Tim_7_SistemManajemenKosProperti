<?php

namespace Database\Seeders;

use App\Models\Penghuni;
use Illuminate\Database\Seeder;

/**
 * Fitur B (Fiorello) - Data Penghuni. Semua data adalah contoh.
 */
class PenghuniSeeder extends Seeder
{
    public function run(): void
    {
        $daftarPenghuni = [
            ['nama' => 'Andi Pratama', 'identitas' => 'KTP-CONTOH-001', 'pekerjaan' => 'Mahasiswa', 'telp' => '0800-0000-0001'],
            ['nama' => 'Siti Rahma', 'identitas' => 'KTP-CONTOH-002', 'pekerjaan' => 'Karyawan Swasta', 'telp' => '0800-0000-0002'],
            ['nama' => 'Budi Santoso', 'identitas' => 'KTM-CONTOH-003', 'pekerjaan' => 'Mahasiswa', 'telp' => '0800-0000-0003'],
        ];

        foreach ($daftarPenghuni as $penghuni) {
            Penghuni::updateOrCreate(['identitas' => $penghuni['identitas']], $penghuni);
        }
    }
}
