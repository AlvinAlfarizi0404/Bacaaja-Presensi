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
        Schema::table('absensis', function (Blueprint $table) {
            $table->enum('status_tugas', ['selesai', 'revisi', 'belum_selesai'])->nullable()->after('catatan');
            $table->string('bukti_foto')->nullable()->after('status_tugas'); // path file foto
            $table->string('link_tugas')->nullable()->after('bukti_foto');   // URL artikel/konten
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropColumn(['status_tugas', 'bukti_foto', 'link_tugas']);
        });
    }
};
