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
        Schema::create('tb_periode_mutasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_periode');
            $table->date('tgl_mulai');
            $table->date('tgl_akhir');
            $table->enum('status', ['Draft', 'Pendaftaran', 'Perhitungan', 'Validasi', 'Selesai'])->default('Draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_periode_mutasi');
    }
};
