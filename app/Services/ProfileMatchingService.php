<?php

namespace App\Services;

use App\Models\User;
use App\Models\Jabatan;
use App\Models\TargetProfil;
use App\Models\BobotGap;
use App\Models\Arsip;
use App\Models\Observasi;
use App\Models\HasilRotasi;
use App\Models\EventPenugasan;

class ProfileMatchingService
{
    /**
     * Hitung SPK untuk satu pegawai terhadap satu event tertentu
     */
    public function hitungEvent($pegawai, $jabatan, $targets, $bobotGaps, $event)
    {
        $arsip = $pegawai->arsip;
        $observasi = $pegawai->observasi;

        if (!$arsip || !$observasi) {
            return [
                'status' => 'error',
                'message' => 'Data Arsip atau Observasi belum lengkap untuk pegawai ini.'
            ];
        }

        if ($targets->isEmpty()) {
            return [
                'status' => 'error',
                'message' => 'Target profil untuk jabatan ini belum diatur.'
            ];
        }

        $coreFactors = [];
        $secondaryFactors = [];
        $kriteriaDetails = [];

        foreach ($targets as $target) {
            $kriteria = $target->kriteria;
            
            // 1. Ekstrak Nilai Riil (Mapping Dinamis ke Kolom Statis)
            $nilai_riil = $this->getNilaiRiilPegawai($kriteria, $pegawai, $event);
            
            // 2. Hitung GAP
            $gap = $nilai_riil - $target->nilai_target;

            // 3. Konversi GAP ke Bobot (Lempar $bobotGaps collection)
            $bobot = $this->getBobotGap($gap, $bobotGaps);

            // 4. Kelompokkan ke CF atau SF
            if ($target->tipe_faktor === 'Core') {
                $coreFactors[] = $bobot;
            } else {
                $secondaryFactors[] = $bobot;
            }

            $kriteriaDetails[] = [
                'nama_kriteria' => $kriteria->nama_kriteria,
                'tipe_faktor' => $target->tipe_faktor,
                'nilai_riil' => $nilai_riil,
                'nilai_target' => $target->nilai_target,
                'gap' => $gap,
                'bobot' => $bobot
            ];
        }

        $ncf = count($coreFactors) > 0 ? array_sum($coreFactors) / count($coreFactors) : 0;
        $nsf = count($secondaryFactors) > 0 ? array_sum($secondaryFactors) / count($secondaryFactors) : 0;

        $pengaturan = \App\Models\Pengaturan::first();
        $persenCore = ($pengaturan->persen_core ?? 60) / 100;
        $persenSecondary = ($pengaturan->persen_secondary ?? 40) / 100;
        
        $nilai_total = ($persenCore * $ncf) + ($persenSecondary * $nsf);

        $detail_kalkulasi = [
            'kriteria' => $kriteriaDetails,
            'ncf' => round($ncf, 2),
            'nsf' => round($nsf, 2),
            'persen_core' => $persenCore * 100,
            'persen_secondary' => $persenSecondary * 100,
            'rumus_akhir' => "({$persenCore} x " . round($ncf, 2) . ") + ({$persenSecondary} x " . round($nsf, 2) . ") = " . round($nilai_total, 2)
        ];

        // 8. Simpan ke database Hasil Rotasi
        $hasil = HasilRotasi::updateOrCreate(
            ['id_pegawai' => $pegawai->id, 'id_jabatan_tujuan' => $jabatan->id, 'id_event' => $event->id],
            [
                'nilai_total' => $nilai_total,
                'status_validasi' => 'Menunggu',
                'detail_kalkulasi' => $detail_kalkulasi
            ]
        );

        return [
            'status' => 'success',
            'data' => [
                'pegawai' => $pegawai->nama_pegawai,
                'jabatan' => $jabatan->nama_jabatan,
                'ncf' => $ncf,
                'nsf' => $nsf,
                'nilai_total' => $nilai_total,
                'hasil_id' => $hasil->id
            ]
        ];
    }

    private function getNilaiRiilPegawai($kriteria, $pegawai, $event)
    {
        $arsip = $pegawai->arsip;
        $observasi = $pegawai->observasi;

        if (!empty($kriteria->sumber_nilai)) {
            $sumber = explode('.', $kriteria->sumber_nilai);
            if (count($sumber) === 2) {
                $tabel = $sumber[0];
                $kolom = $sumber[1];

                if ($tabel === 'arsip' && $arsip) {
                    $nilai = $arsip->{$kolom} ?? 3;
                    
                    if ($kolom === 'nilai_pendidikan' && $event->kebutuhan_jurusan != 'Lainnya' && $event->kebutuhan_jurusan != null) {
                        $baseJurusanPegawai = config("jurusan.mapping.{$pegawai->jurusan}") ?? $pegawai->jurusan;
                        if (strtolower($baseJurusanPegawai) == strtolower($event->kebutuhan_jurusan)) {
                            $nilai = min(5, $nilai + 1);
                        }
                    }
                    
                    return $nilai;
                }
                
                if ($tabel === 'observasi' && $observasi) {
                    return $observasi->{$kolom} ?? 3;
                }
            }
        }

        return 3;
    }

    private function getBobotGap($gap, $bobotGaps)
    {
        if (!isset($bobotGaps[$gap])) {
            throw new \Exception("FATAL: Konfigurasi Bobot GAP tidak ditemukan untuk selisih [{$gap}]. Silakan lengkapi Master Data Bobot Gap.");
        }

        return $bobotGaps[$gap]->bobot;
    }
}
