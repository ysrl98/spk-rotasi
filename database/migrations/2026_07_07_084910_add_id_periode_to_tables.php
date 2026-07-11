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
        // 1. Add id_periode to tb_kandidat_rotasi
        Schema::table('tb_kandidat_rotasi', function (Blueprint $table) {
            $table->unsignedBigInteger('id_periode')->nullable()->after('id_user');
            $table->foreign('id_periode')->references('id')->on('tb_periode_mutasi')->onDelete('cascade');
        });

        // 2. Add id_periode to tb_hasil_rotasi and remove periode_aktif
        Schema::table('tb_hasil_rotasi', function (Blueprint $table) {
            $table->unsignedBigInteger('id_periode')->nullable()->after('id_user');
            $table->foreign('id_periode')->references('id')->on('tb_periode_mutasi')->onDelete('cascade');
            // Remove the old string column
            $table->dropColumn('periode_aktif');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_kandidat_rotasi', function (Blueprint $table) {
            $table->dropForeign(['id_periode']);
            $table->dropColumn('id_periode');
        });

        Schema::table('tb_hasil_rotasi', function (Blueprint $table) {
            $table->dropForeign(['id_periode']);
            $table->dropColumn('id_periode');
            $table->string('periode_aktif')->nullable();
        });
    }
};
