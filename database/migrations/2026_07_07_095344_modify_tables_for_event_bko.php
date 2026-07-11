<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Rename tb_periode_mutasi to tb_event_penugasan
        Schema::rename('tb_periode_mutasi', 'tb_event_penugasan');

        // 2. Add fields to tb_event_penugasan
        Schema::table('tb_event_penugasan', function (Blueprint $table) {
            $table->renameColumn('nama_periode', 'judul_event');
        });

        Schema::table('tb_event_penugasan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_jabatan')->nullable()->after('id');
            $table->string('kebutuhan_jurusan')->nullable()->after('judul_event');
            $table->text('deskripsi')->nullable()->after('kebutuhan_jurusan');
            $table->integer('kuota')->default(1)->after('deskripsi');
        });

        // 5. Rename id_periode to id_event in tb_kandidat_rotasi and tb_hasil_rotasi
        Schema::table('tb_kandidat_rotasi', function (Blueprint $table) {
            $table->renameColumn('id_periode', 'id_event');
        });
        Schema::table('tb_hasil_rotasi', function (Blueprint $table) {
            $table->renameColumn('id_periode', 'id_event');
        });

        // 6. Drop kebutuhan_jurusan from tb_jabatan
        Schema::table('tb_jabatan', function (Blueprint $table) {
            $table->dropColumn('kebutuhan_jurusan');
        });
    }

    public function down(): void
    {
        Schema::table('tb_hasil_rotasi', function (Blueprint $table) {
            $table->renameColumn('id_event', 'id_periode');
        });
        Schema::table('tb_kandidat_rotasi', function (Blueprint $table) {
            $table->renameColumn('id_event', 'id_periode');
        });
        Schema::table('tb_event_penugasan', function (Blueprint $table) {
            $table->dropColumn(['id_jabatan', 'kebutuhan_jurusan', 'deskripsi', 'kuota']);
            $table->renameColumn('judul_event', 'nama_periode');
        });
        Schema::rename('tb_event_penugasan', 'tb_periode_mutasi');
        Schema::table('tb_jabatan', function (Blueprint $table) {
            $table->string('kebutuhan_jurusan')->default('Lainnya')->after('kuota_kosong');
        });
    }
};

