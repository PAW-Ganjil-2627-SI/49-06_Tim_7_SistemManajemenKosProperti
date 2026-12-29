<?php

namespace Database\Seeders;

use App\Models\TipeKamar;
use Illuminate\Database\Seeder;

class TipeKamarSeeder extends Seeder
{
    public function run(): void
    {
        $daftarKamar = [
            [
                'tipe' => 'Standar',
                'ukuran' => '3 x 3 m',
                'harga' => 650000,
                'fasilitas' => 'Kasur, lemari, meja belajar, kipas angin',
                'deskripsi' => 'Kamar hemat untuk mahasiswa dengan kamar mandi luar.',
            ],
            [
                'tipe' => 'Deluxe',
                'ukuran' => '3 x 4 m',
                'harga' => 950000,
                'fasilitas' => 'Kasur, lemari, meja belajar, AC, kamar mandi dalam',
                'deskripsi' => 'Kamar lebih luas dengan AC dan kamar mandi dalam.',
            ],
            [
                'tipe' => 'Premium',
                'ukuran' => '4 x 4 m',
                'harga' => 1350000,
                'fasilitas' => 'Kasur queen, lemari, meja kerja, AC, kamar mandi dalam, water heater, Wi-Fi',
                'deskripsi' => 'Kamar paling nyaman dengan fasilitas lengkap.',
            ],
        ];

        foreach ($daftarKamar as $kamar) {
            TipeKamar::firstOrCreate(
                ['tipe' => $kamar['tipe']],
                $kamar
            );
        }
    }
}