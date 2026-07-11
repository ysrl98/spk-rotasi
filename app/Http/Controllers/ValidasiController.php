<?php

namespace App\Http\Controllers;

use App\Models\HasilRotasi;
use App\Models\EventPenugasan;
use Illuminate\Http\Request;

class ValidasiController extends Controller
{
    public function index()
    {
        $events = EventPenugasan::where('status', 'Validasi')->get();
        if ($events->isEmpty()) {
            return redirect()->route('dashboard')->with('error', 'Tidak ada Event Penugasan yang sedang dalam tahap Validasi (Persetujuan Pimpinan).');
        }

        $eventIds = $events->pluck('id');

        $hasil = HasilRotasi::with(['eventPenugasan', 'eventPenugasan.jabatan'])
                    ->whereIn('id_event', $eventIds)
                    ->where('status_validasi', '!=', 'Dieksekusi')
                    ->get();
        
        $grupEvent = $hasil->groupBy('id_event')->sortBy(function($items) {
            $jumlahKandidat = $items->count();
            $sudahDivalidasi = $items->where('status_validasi', '!=', 'Menunggu')->count();
            $selesai = ($sudahDivalidasi === $jumlahKandidat);
            return $selesai ? 1 : 0;
        });

        return view('validasi.index', compact('grupEvent'));
    }

    public function show($id_event)
    {
        $event = EventPenugasan::findOrFail($id_event);
        if ($event->status !== 'Validasi') {
            return redirect()->route('dashboard')->with('error', 'Event Penugasan ini tidak sedang dalam tahap Validasi.');
        }

        $kandidat = HasilRotasi::with(['user'])
                    ->where('id_event', $id_event)
                    ->where('status_validasi', '!=', 'Dieksekusi')
                    ->orderByDesc('nilai_total')
                    ->get();

        return view('validasi.show', compact('event', 'kandidat'));
    }

    public function setuju($id)
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($id) {
            $hasil = HasilRotasi::with('eventPenugasan')->lockForUpdate()->findOrFail($id);
            
            $kuota = $hasil->eventPenugasan->kuota ?? 1;
            $sudahDisetujui = HasilRotasi::where('id_event', $hasil->id_event)
                                         ->where('status_validasi', 'Disetujui')
                                         ->lockForUpdate()
                                         ->count();

            if ($sudahDisetujui >= $kuota) {
                return redirect()->back()->with('error', 'Gagal! Kuota untuk event ini (' . $kuota . ' orang) sudah terpenuhi. Batalkan kandidat lain terlebih dahulu.');
            }

            $hasil->update(['status_validasi' => 'Disetujui']);
            
            HasilRotasi::where('id_user', $hasil->id_user)
                       ->where('id_event', $hasil->id_event)
                       ->where('id', '!=', $id)
                       ->where('status_validasi', 'Menunggu')
                       ->update(['status_validasi' => 'Ditolak (Penempatan Ganda)']);

            return redirect()->back()->with('success', 'Kandidat disetujui untuk event penugasan ini!');
        });
    }

    public function tolak($id)
    {
        $hasil = HasilRotasi::findOrFail($id);
        $hasil->update(['status_validasi' => 'Ditolak']);
        return redirect()->back()->with('success', 'Rekomendasi kandidat ditolak.');
    }

    public function batal($id)
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($id) {
            $hasil = HasilRotasi::findOrFail($id);
            $hasil->update(['status_validasi' => 'Menunggu']);
            
            HasilRotasi::where('id_user', $hasil->id_user)
                       ->where('id_event', $hasil->id_event)
                       ->where('id', '!=', $id)
                       ->where('status_validasi', 'Ditolak (Penempatan Ganda)')
                       ->update(['status_validasi' => 'Menunggu']);

            return redirect()->back()->with('success', 'Validasi berhasil dibatalkan dan status kandidat dipulihkan.');
        });
    }
}
