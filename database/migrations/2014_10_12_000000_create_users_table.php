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
        Schema::create('tb_users', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 50)->unique(); // Used for login
            $table->string('nama', 100);
            $table->string('password', 255);
            $table->enum('role', ['Admin', 'Kasi', 'Pimpinan', 'Pegawai']);
            
            // Profiling fields (nullable for non-pegawai/non-kasi)
            $table->string('pangkat', 50)->nullable();
            $table->string('golongan', 20)->nullable();
            $table->unsignedBigInteger('id_jabatan')->nullable();
            $table->date('tmt_jabatan')->nullable();
            $table->boolean('hukuman_disiplin')->default(false);
            $table->string('jenjang_pendidikan', 50)->nullable();
            $table->string('jurusan', 150)->nullable();
            $table->decimal('skor_skp_terakhir', 5, 2)->nullable();
            $table->string('file_ijazah', 255)->nullable();
            $table->string('file_skp', 255)->nullable();
            $table->text('riwayat_diklat')->nullable();
            $table->integer('masa_kerja_bulan')->nullable();
            $table->enum('status_validasi', ['pending', 'approved', 'rejected'])->nullable();
            
            // For BKO assignments
            $table->unsignedBigInteger('id_jabatan_tugas')->nullable();
            $table->date('tmt_tugas')->nullable();
            $table->date('tgl_selesai_tugas')->nullable();

            $table->timestamps();
            
            // Foreign keys will be added in a separate migration or here after jabatans table is created.
            // Since jabatans table might be created after this, we won't add foreign constraints here.
            // Wait, jabatans migration is 2026_05_19_103708, which is AFTER users (2014).
            // So we cannot put foreign key here.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_users');
    }
};
