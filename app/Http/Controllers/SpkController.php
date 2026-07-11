<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\HasilRotasi;
use App\Models\EventPenugasan;
use App\Services\ProfileMatchingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpkController extends Controller
{
    protected $profileMatchingService;

    public function __construct(ProfileMatchingService $profileMatchingService)
    {
        $this->profileMatchingService = $profileMatchingService;
    }

    public function proses()
    {
        $events = EventPenugasan::where('status', 'Perhitungan')
            ->with(['jabatan', 'kandidatRotasis' => function($q) {
                $q->where('status', 'approved');
            }, 'kandidatRotasis.user.arsip', 'kandidatRotasis.user.observasi'])
            ->get();

        if ($events->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Tidak ada Event Penugasan yang sedang dalam tahap Perhitungan SPK.');
        }

        foreach ($events as $event) {
            $event->setRelation('kandidatRotasis', $event->kandidatRotasis->sortBy(function($kandidat) {
                $isLengkap = $kandidat->user->arsip 
                    && $kandidat->user->observasi
                    && $kandidat->user->arsip->nilai_pendidikan > 0
                    && $kandidat->user->arsip->nilai_masa_kerja > 0
                    && $kandidat->user->arsip->nilai_skp > 0
                    && $kandidat->user->arsip->nilai_disiplin > 0;
                return $isLengkap ? 1 : 0;
            })->values());
        }

        $allPegawais = User::where('role', 'Pegawai')->get();

        return view('spk.proses', compact('events', 'allPegawais'));
    }

    public function hitung(Request $request)
    {
        $request->validate([
            'id_event' => 'required|exists:tb_event_penugasan,id',
        ]);

        $id_event = $request->id_event;

        try {
            DB::beginTransaction();

            $event = EventPenugasan::findOrFail($id_event);
            if ($event->status !== 'Perhitungan') {
                return redirect()->back()->with('error', 'Fase perhitungan SPK untuk event ini sedang ditutup.');
            }

            $jabatan = $event->jabatan;
            $id_jabatan = $jabatan->id;

            $kandidats = \App\Models\KandidatRotasi::where('id_event', $id_event)
                            ->where('status', 'approved')
                            ->pluck('id_user');

            if ($kandidats->isEmpty()) {
                return redirect()->back()->with('error', 'Belum ada kandidat yang disetujui atasan pada event ini.');
            }

            HasilRotasi::where('id_event', $id_event)
                       ->where('status_validasi', '!=', 'Dieksekusi')
                       ->delete();

            $pegawais = User::with(['arsip', 'observasi', 'jabatan'])
                               ->whereIn('id', $kandidats)
                               ->whereHas('arsip', function($q) {
                                   $q->where('nilai_pendidikan', '>', 0)
                                     ->where('nilai_masa_kerja', '>', 0)
                                     ->where('nilai_skp', '>', 0)
                                     ->where('nilai_disiplin', '>', 0);
                               })
                               ->whereHas('observasi', function($q) {
                                   $q->where('nilai_inisiatif', '>', 0)
                                     ->where('nilai_kerjasama', '>', 0);
                               })
                               ->get()
                               ->keyBy('id');
            
            if ($pegawais->isEmpty()) {
                return redirect()->back()->with('error', 'Kandidat yang ada belum melengkapi data penilaian secara penuh (Arsip/Observasi).');
            }
            
            $targets = \App\Models\TargetProfil::with('kriteria')
                                ->where('id_jabatan', $id_jabatan)
                                ->get();

            if ($targets->isEmpty()) {
                return redirect()->back()->with('error', 'Target Profil untuk jabatan ini belum diatur.');
            }

            $allBobotGaps = \App\Models\BobotGap::all()->keyBy(function($item) {
                return (int) $item->selisih;
            });

            foreach ($pegawais as $pegawai) {
                if ($pegawai->id_jabatan == $id_jabatan) {
                    continue; 
                }
                // Modifikasi profileMatchingService->hitung untuk menerima event
                $this->profileMatchingService->hitungEvent($pegawai, $jabatan, $targets, $allBobotGaps, $event);
            }

            DB::commit();
            return redirect()->route('spk.hasil')->with('success', 'Perhitungan SPK berhasil diselesaikan untuk event ' . $event->judul_event);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghitung SPK: ' . $e->getMessage());
        }
    }

    public function hasil()
    {
        $events = EventPenugasan::whereIn('status', ['Perhitungan', 'Validasi'])->get();
        if ($events->isEmpty()) {
            $events = EventPenugasan::where('status', 'Selesai')->orderBy('created_at', 'desc')->take(5)->get();
        }

        if ($events->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Tidak ada hasil penugasan yang dapat ditampilkan.');
        }

        $eventIds = $events->pluck('id');

        $hasil = HasilRotasi::with(['user.jabatan', 'jabatan', 'eventPenugasan'])
                    ->whereIn('id_event', $eventIds)
                    ->orderBy('id_event')
                    ->orderByDesc('nilai_total')
                    ->get();

        $hasilPerEvent = $hasil->groupBy(function($item) {
            return $item->eventPenugasan->judul_event ?? 'Event Tidak Diketahui';
        });

        return view('spk.hasil', compact('hasilPerEvent', 'events'));
    }

    public function eksekusi(Request $request)
    {
        try {
            DB::beginTransaction();

            $event = EventPenugasan::findOrFail($request->id_event);
            if ($event->status !== 'Validasi') {
                return redirect()->back()->with('error', 'Eksekusi dibatalkan: Event tidak dalam tahap Validasi.');
            }
            
            $hasilDisetujui = HasilRotasi::where('id_event', $event->id)
                                         ->where('status_validasi', 'Disetujui')
                                         ->get();

            if ($hasilDisetujui->isEmpty()) {
                return redirect()->back()->with('error', 'Eksekusi dibatalkan: Belum ada kandidat yang disetujui pada event ini.');
            }

            $tglSelesai = $request->tgl_selesai_tugas ?? null; // Opsional dari modal eksekusi

            foreach ($hasilDisetujui as $hasil) {
                $pegawai = User::find($hasil->id_user);
                if (!$pegawai) continue;
                
                $jabatanTugasId = $hasil->id_jabatan_tujuan;

                // 2. Update kuota event
                if ($event->kuota > 0) {
                    $event->decrement('kuota');
                }
                
                if ($event->kuota == 0) {
                    \App\Models\KandidatRotasi::where('id_event', $event->id)
                                                ->where('status', 'approved')
                                                ->update(['status' => 'rejected']);
                }

                // 3. Pindahkan pegawai HANYA jabatannya tugas/BKO
                $pegawai->update([
                    'id_jabatan_tugas' => $jabatanTugasId,
                    'tmt_tugas' => \Carbon\Carbon::now()->format('Y-m-d'),
                    'tgl_selesai_tugas' => $tglSelesai
                ]);
                
                \App\Models\KandidatRotasi::where('id_user', $pegawai->id)
                                          ->where('id_event', $event->id)
                                          ->update(['status' => 'Dieksekusi']);
                
                $hasil->update(['status_validasi' => 'Dieksekusi']);
            }

            HasilRotasi::where('id_event', $event->id)
                       ->where('status_validasi', 'Menunggu')
                       ->update(['status_validasi' => 'Dibatalkan']);

            $event->update(['status' => 'Selesai']);

            DB::commit();
            return redirect()->route('spk.hasil')->with('success', 'Penugasan berhasil dieksekusi secara permanen!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengeksekusi penugasan: ' . $e->getMessage());
        }
    }
}
