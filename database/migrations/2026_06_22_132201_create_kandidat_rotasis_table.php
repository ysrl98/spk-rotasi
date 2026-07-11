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
        Schema::create('tb_kandidat_rotasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_jabatan');
            $table->unsignedBigInteger('id_user');
            $table->enum('jalur_pendaftaran', ['Self-Nomination', 'Managerial Assignment']);
            $table->timestamps();

            $table->foreign('id_jabatan')->references('id')->on('tb_jabatan')->onDelete('cascade');
            $table->foreign('id_user')->references('id')->on('tb_users')->onDelete('cascade');
            
            // Prevent duplicate applications
            $table->unique(['id_jabatan', 'id_user']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_kandidat_rotasi');
    }
};
