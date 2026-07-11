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
        Schema::table('tb_jabatan', function (Blueprint $table) {
            $table->date('deadline')->nullable()->after('kuota_kosong');
            $table->enum('status_rotasi', ['dibuka', 'diproses', 'ditutup'])->default('ditutup')->after('deadline');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_jabatan', function (Blueprint $table) {
            $table->dropColumn(['deadline', 'status_rotasi']);
        });
    }
};
