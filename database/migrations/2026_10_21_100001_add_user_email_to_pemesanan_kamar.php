<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanan_kamar', function (Blueprint $table) {
            if (! Schema::hasColumn('pemesanan_kamar', 'email')) {
                $table->string('email')->nullable()->after('id');
            }
            // Tanpa foreign key: tipe kolom users.id berbeda-beda di database tiap anggota
            if (! Schema::hasColumn('pemesanan_kamar', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->index()->after('email');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pemesanan_kamar', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'email']);
        });
    }
};
