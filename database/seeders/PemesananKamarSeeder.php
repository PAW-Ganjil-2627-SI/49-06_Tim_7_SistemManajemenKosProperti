<?php

namespace Database\Seeders;

use App\Models\PemesananKamar;
use App\Models\User;
use App\Models\TipeKamar;
use Illuminate\Database\Seeder;

class PemesananKamarSeeder extends Seeder
{
    public function run(): void
    {
        $pelanggan = User::where('email', 'pelanggan@gmail.com')->first();
        $tipeKamar = TipeKamar::where('tipe', 'Standar')->first();

        if (!$pelanggan || !$tipeKamar) {
            return;
        }

        PemesananKamar::firstOrCreate(
            [
                'user_id' => $pelanggan->id,
                'nama_kamar' => 'Kamar A101',
            ],
            [
                'email' => $pelanggan->email,
                'lantai' => 1,
                'tipe_kamar_id' => $tipeKamar->id,
                'catatan' => 'Contoh data pemesanan untuk pengujian.',
            ]
        );
    }
}