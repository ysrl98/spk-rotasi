<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KandidatRotasi extends Model
{
    use HasFactory;

    protected $table = 'tb_kandidat_rotasi';
    protected $fillable = ['id_jabatan', 'id_user', 'id_event', 'jalur_pendaftaran', 'status'];

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function eventPenugasan()
    {
        return $this->belongsTo(EventPenugasan::class, 'id_event');
    }
}
