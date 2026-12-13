<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Model Penghuni memakai tabel "penghuni" (bukan "penghunis").
     */
    public function up(): void
    {
        if (! Schema::hasTable('penghuni')) {
            Schema::create('penghuni', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 100);
                $table->string('identitas', 50);
                $table->string('pekerjaan', 100);
                $table->string('telp', 20);
            });
        }
    }

    public function down(): void
    {
        // Tidak dihapus agar data penghuni tetap aman.
    }
};
