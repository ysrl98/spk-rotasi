<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\EventPenugasan;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;
        
        $totalPegawai = \App\Models\User::where('role', 'Pegawai')->count();
        $totalJabatan = \App\Models\Jabatan::count();
        
        $activeEvents = EventPenugasan::where('status', '!=', 'Selesai')->get();
        $totalKebutuhan = $activeEvents->sum('kuota');
        $jabatanKosong = $activeEvents->where('kuota', '>', 0);

        $activePeriode = EventPenugasan::where('status', '!=', 'Selesai')->first(); // for UI Banner

        $kandidatMenunggu = 0;
        $kandidatDisetujui = 0;
        $kandidatDitolak = 0;

        if ($activeEvents->isNotEmpty()) {
            $eventIds = $activeEvents->pluck('id');
            $kandidatMenunggu = \App\Models\HasilRotasi::whereIn('id_event', $eventIds)->where('status_validasi', 'Menunggu')->count();
            $kandidatDisetujui = \App\Models\HasilRotasi::whereIn('id_event', $eventIds)->where('status_validasi', 'Disetujui')->count();
            $kandidatDitolak = \App\Models\HasilRotasi::whereIn('id_event', $eventIds)->where('status_validasi', 'like', 'Ditolak%')->count();
        }
        
        $pegawaiBelumLengkap = \App\Models\User::where('role', 'Pegawai')
            ->where(function($q) {
                $q->whereDoesntHave('arsip')->orWhereDoesntHave('observasi');
            })
            ->count();
            
        $batasTahun = \Carbon\Carbon::now()->subYears(4);
        $pegawaiOverdue = \App\Models\User::where('role', 'Pegawai')->with('jabatan')
            ->whereDate('tmt_jabatan', '<=', $batasTahun)
            ->orderBy('tmt_jabatan', 'asc')
            ->get();

        $sebaranPegawai = \App\Models\User::where('role', 'Pegawai')->select('id_jabatan', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('id_jabatan')
            ->with('jabatan')
            ->get();
            
        $labelDivisi = [];
        $dataDivisi = [];
        $warnaDivisi = ['#6366f1', '#14b8a6', '#f59e0b', '#ec4899', '#8b5cf6', '#3b82f6'];
        
        foreach ($sebaranPegawai as $idx => $sp) {
            $labelDivisi[] = $sp->jabatan->nama_jabatan ?? 'Belum Ada';
            $dataDivisi[] = $sp->total;
        }

        $periodePengumuman = EventPenugasan::where('status', 'Selesai')->orderBy('updated_at', 'desc')->first();
        $pengumuman = collect();
        $periodePengumumanTitle = null;
        
        if ($periodePengumuman) {
            $periodePengumumanTitle = $periodePengumuman->judul_event;
            $pengumuman = \App\Models\HasilRotasi::with(['user.jabatan', 'jabatan', 'eventPenugasan'])
                                ->where('id_event', $periodePengumuman->id)
                                ->where('status_validasi', 'Dieksekusi')
                                ->get()
                                ->groupBy(function($item) {
                                    return $item->eventPenugasan->judul_event ?? 'Event Tidak Diketahui';
                                });
        }

        if ($role === 'Pegawai') {
            $pegawai = Auth::user();
            
            // Riwayat Lamaran Pegawai yang belum Selesai (Menunggu, Disetujui Atasan, Ditolak, dll)
            $lamaranAktif = collect();
            if ($pegawai) {
                $lamaranAktif = \App\Models\KandidatRotasi::with('eventPenugasan')
                    ->where('id_user', $pegawai->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
                    
                $mySpt = \App\Models\HasilRotasi::with(['user.jabatan', 'jabatan', 'eventPenugasan'])
                    ->where('id_user', $pegawai->id)
                    ->whereIn('status_validasi', ['Disetujui', 'Dieksekusi'])
                    ->orderBy('id', 'desc')
                    ->first();
            }

            return view('dashboard.pegawai', compact(
                'role',
                'pegawai',
                'lamaranAktif',
                'mySpt',
                'activePeriode'
            ));
        }

        // Logic Untuk Admin / Pimpinan
        $mySpt = null;
        
        return view('dashboard.index', compact(
            'role', 
            'activePeriode',
            'totalPegawai', 
            'totalJabatan', 
            'totalKebutuhan',
            'jabatanKosong',
            'kandidatMenunggu',
            'kandidatDisetujui',
            'kandidatDitolak',
            'pegawaiBelumLengkap',
            'pegawaiOverdue',
            'labelDivisi',
            'dataDivisi',
            'warnaDivisi',
            'pengumuman',
            'periodePengumumanTitle',
            'mySpt'
        ));
    }
}