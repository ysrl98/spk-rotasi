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
        Schema::table('tb_users', function (Blueprint $table) {
            $table->text('riwayat_pekerjaan')->nullable()->after('status_validasi');
        });

        Schema::table('tb_kandidat_rotasi', function (Blueprint $table) {
            $table->text('alasan_peminatan')->nullable()->after('jalur_pendaftaran');
        });

        Schema::table('tb_observasi', function (Blueprint $table) {
            $table->text('catatan_observasi')->nullable()->after('nilai_kerjasama');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_users', function (Blueprint $table) {
            $table->dropColumn('riwayat_pekerjaan');
        });

        Schema::table('tb_kandidat_rotasi', function (Blueprint $table) {
            $table->dropColumn('alasan_peminatan');
        });

        Schema::table('tb_observasi', function (Blueprint $table) {
            $table->dropColumn('catatan_observasi');
        });
    }
};
