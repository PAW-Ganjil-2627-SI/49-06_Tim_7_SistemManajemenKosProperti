<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel fitur Master Kamar (Basmal). Sebelumnya hanya ada di database
     * lokal Basmal, sehingga anggota lain tidak punya tabelnya.
     */
    public function up(): void
    {
        if (! Schema::hasTable('tipe_kamar')) {
            Schema::create('tipe_kamar', function (Blueprint $table) {
                $table->id();
                $table->string('tipe', 50);
                $table->string('ukuran', 30);
                $table->unsignedInteger('harga');
                $table->text('fasilitas');
                $table->text('deskripsi');
            });
        }

        if (! Schema::hasTable('pemesanan_kamar')) {
            Schema::create('pemesanan_kamar', function (Blueprint $table) {
                $table->id();
                $table->string('nama_kamar', 100);
                $table->unsignedTinyInteger('lantai');
                $table->foreignId('tipe_kamar_id')->constrained('tipe_kamar')->restrictOnDelete();
                $table->text('catatan')->nullable();
                $table->timestamp('dibuat_pada')->useCurrent();
            });
        }

        // Data awal tipe kamar agar halaman Daftar Kamar dan Pesan Kamar tidak kosong
        if (DB::table('tipe_kamar')->count() === 0) {
            DB::table('tipe_kamar')->insert([
                ['tipe' => 'Standar', 'ukuran' => '3 x 3 m', 'harga' => 650000, 'fasilitas' => 'Kasur, lemari, meja belajar, kipas angin', 'deskripsi' => 'Kamar hemat untuk mahasiswa dengan kamar mandi luar.'],
                ['tipe' => 'Deluxe', 'ukuran' => '3 x 4 m', 'harga' => 950000, 'fasilitas' => 'Kasur, lemari, meja belajar, AC, kamar mandi dalam', 'deskripsi' => 'Kamar lebih luas dengan AC dan kamar mandi dalam.'],
                ['tipe' => 'Premium', 'ukuran' => '4 x 4 m', 'harga' => 1350000, 'fasilitas' => 'Kasur queen, lemari, meja kerja, AC, kamar mandi dalam, water heater, Wi-Fi', 'deskripsi' => 'Kamar paling nyaman dengan fasilitas lengkap.'],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pemesanan_kamar');
        Schema::dropIfExists('tipe_kamar');
    }
};
