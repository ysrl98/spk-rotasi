<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    
    protected $table = 'tb_users';
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan');
    }

    public function jabatanTugas()
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan_tugas');
    }

    public function arsip()
    {
        return $this->hasOne(Arsip::class, 'id_user');
    }

    public function observasi()
    {
        return $this->hasOne(Observasi::class, 'id_user');
    }

    public function kandidatRotasi()
    {
        return $this->hasMany(KandidatRotasi::class, 'id_user');
    }

    public function calculateArsipValues()
    {
        $nilaiPendidikan = 1;
        switch (strtoupper($this->jenjang_pendidikan)) {
            case 'S3': $nilaiPendidikan = 5; break;
            case 'S2': $nilaiPendidikan = 4; break;
            case 'S1': $nilaiPendidikan = 3; break;
            case 'D3': $nilaiPendidikan = 2; break;
            case 'SMA/SMK': $nilaiPendidikan = 1; break;
        }

        $nilaiMasaKerja = 1;
        if ($this->masa_kerja_bulan > 120) {
            $nilaiMasaKerja = 5;
        } elseif ($this->masa_kerja_bulan >= 60) {
            $nilaiMasaKerja = 4;
        } elseif ($this->masa_kerja_bulan >= 36) {
            $nilaiMasaKerja = 3;
        } elseif ($this->masa_kerja_bulan >= 12) {
            $nilaiMasaKerja = 2;
        }

        $nilaiSkp = 1;
        if ($this->skor_skp_terakhir >= 90) {
            $nilaiSkp = 5;
        } elseif ($this->skor_skp_terakhir >= 81) {
            $nilaiSkp = 4;
        } elseif ($this->skor_skp_terakhir >= 76) {
            $nilaiSkp = 3;
        } elseif ($this->skor_skp_terakhir >= 70) {
            $nilaiSkp = 2;
        }

        $nilaiDisiplin = $this->hukuman_disiplin ? 1 : 5;

        return [
            'nilai_pendidikan' => $nilaiPendidikan,
            'nilai_masa_kerja' => $nilaiMasaKerja,
            'nilai_skp' => $nilaiSkp,
            'nilai_disiplin' => $nilaiDisiplin,
        ];
    }

    public function syncArsip()
    {
        $values = $this->calculateArsipValues();
        
        if ($this->arsip) {
            $this->arsip->update($values);
        } else {
            $this->arsip()->create($values);
        }
    }
}
