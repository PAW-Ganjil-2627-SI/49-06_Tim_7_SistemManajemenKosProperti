<?php

namespace Database\Seeders;

use App\Models\TipeKamar;
use Illuminate\Database\Seeder;

/**
 * Fitur A (Basmal) - Master Kamar
 */
class TipeKamarSeeder extends Seeder
{
    public function run(): void
    {
        TipeKamar::updateOrCreate(
            ['tipe' => 'Standar'],
            [
                'ukuran' => '3 x 3 meter',
                'harga' => 795000,
                'fasilitas' => 'Kasur, lemari, kipas angin,Tv kotak kecil',
                'deskripsi' => 'Kamar sederhana dengan fasilitas dasar dan kamar mandi luar.',
            ]
        );

        TipeKamar::updateOrCreate(
            ['tipe' => 'AC'],
            [
                'ukuran' => '3 x 4 meter',
                'harga' => 1200000,
                'fasilitas' => 'Kasur, lemari, AC, TV, kamar mandi dalam, WiFi, kulkas',
                'deskripsi' => 'Kamar lebih luas dengan AC dan kamar mandi dalam.',
            ]
        );
    }
}
