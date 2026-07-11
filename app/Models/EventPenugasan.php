<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventPenugasan extends Model
{
    use HasFactory;

    protected $table = 'tb_event_penugasan';

    protected $fillable = [
        'id_jabatan',
        'judul_event',
        'kebutuhan_jurusan',
        'deskripsi',
        'kuota',
        'tgl_mulai',
        'tgl_akhir',
        'status',
    ];

    protected $casts = [
        'tgl_mulai' => 'date',
        'tgl_akhir' => 'date',
    ];

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan');
    }

    public function kandidatRotasis()
    {
        return $this->hasMany(KandidatRotasi::class, 'id_event');
    }

    public function hasilRotasis()
    {
        return $this->hasMany(HasilRotasi::class, 'id_event');
    }
}
