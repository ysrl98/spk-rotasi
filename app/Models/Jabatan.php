<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'tb_jabatan';
    protected $fillable = ['nama_jabatan', 'kuota_kosong'];

    public function eventPenugasans()
    {
        return $this->hasMany(EventPenugasan::class, 'id_jabatan');
    }

    public function userAtasans()
    {
        return $this->hasMany(User::class, 'id_jabatan');
    }

    public function kandidatRotasi()
    {
        return $this->hasMany(KandidatRotasi::class, 'id_jabatan');
    }

    public function targetProfil()
    {
        return $this->hasMany(TargetProfil::class, 'id_jabatan');
    }
}