<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('location_settings', function (Blueprint $table) {
            // Batas jam masuk normal (default 08:00)
            $table->time('jam_masuk_batas')->default('08:00:00')->after('radius_meter');
            // Toleransi keterlambatan dalam menit (default 0 = tidak ada toleransi)
            $table->unsignedSmallInteger('toleransi_menit')->default(0)->after('jam_masuk_batas');
            // Jam keluar standar (untuk informasi)
            $table->time('jam_keluar_batas')->default('17:00:00')->after('toleransi_menit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('location_settings', function (Blueprint $table) {
            $table->dropColumn(['jam_masuk_batas', 'toleransi_menit', 'jam_keluar_batas']);
        });
    }
};
