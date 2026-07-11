<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilRotasi extends Model
{
    use HasFactory;

    protected $table = 'tb_hasil_rotasi';
    protected $guarded = [];

    protected $casts = [
        'detail_kalkulasi' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan_tujuan');
    }

    public function eventPenugasan()
    {
        return $this->belongsTo(EventPenugasan::class, 'id_event');
    }
}