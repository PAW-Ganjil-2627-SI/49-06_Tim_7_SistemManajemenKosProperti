<?php

namespace Database\Seeders;

use App\Models\PemesananKamar;
use App\Models\TipeKamar;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Pesanan contoh. Dijalankan setelah UserSeeder dan TipeKamarSeeder.
 */
class PemesananKamarSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@gmail.com')->firstOrFail();

        $daftarPesanan = [
            ['nama_kamar' => 'Melati A01', 'lantai' => 1, 'tipe' => 'Standar', 'catatan' => 'Tolong kamarnya dibersihkan dulu.'],
            ['nama_kamar' => 'Melati B03', 'lantai' => 3, 'tipe' => 'AC', 'catatan' => ''],
        ];

        foreach ($daftarPesanan as $pesanan) {
            PemesananKamar::updateOrCreate(
                ['nama_kamar' => $pesanan['nama_kamar'], 'user_id' => $user->id],
                [
                    'email' => $user->email,
                    'lantai' => $pesanan['lantai'],
                    'tipe_kamar_id' => TipeKamar::where('tipe', $pesanan['tipe'])->firstOrFail()->id,
                    'catatan' => $pesanan['catatan'],
                ]
            );
        }
    }
}
