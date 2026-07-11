<?php

namespace App\Http\Controllers;

use App\Models\EventPenugasan;
use App\Models\Jabatan;
use App\Models\KandidatRotasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BursaJabatanController extends Controller
{
    /**
     * Menampilkan Card Event (Internal Job Market) untuk Pegawai
     */
    public function index()
    {
        $today = \Carbon\Carbon::now()->format('Y-m-d');
        $events = EventPenugasan::where('status', 'Pendaftaran')
            ->whereDate('tgl_mulai', '<=', $today)
            ->whereDate('tgl_akhir', '>=', $today)
            ->with('jabatan')
            ->get();

        $user = Auth::user();
        $pegawai = $user;
        
        $appliedEvents = [];
        if ($pegawai) {
            $appliedEvents = KandidatRotasi::where('id_user', $pegawai->id)
                                         ->pluck('id_event')
                                         ->toArray();
        }

        return view('bursa-jabatan.index', compact('events', 'appliedEvents', 'pegawai'));
    }

    /**
     * Pegawai mendaftar ke Event (Self-Nomination)
     */
    public function apply(Request $request)
    {
        $request->validate([
            'id_event' => 'required',
            'alasan_peminatan' => 'required|string'
        ]);
        
        $user = Auth::user();
        $pegawai = $user;

        if (!$pegawai) {
            return redirect()->back()->with('error', 'Data profil Anda belum lengkap. Silakan lengkapi profil terlebih dahulu.');
        }

        if ($pegawai->status_validasi !== 'approved') {
            return redirect()->back()->with('error', 'Profil Anda harus disetujui Atasan/Admin terlebih dahulu sebelum bisa melamar.');
        }

        $id_event = $request->id_event;

        $event = EventPenugasan::find($id_event);
        if (!$event || $event->status !== 'Pendaftaran') {
            return redirect()->back()->with('error', 'Pendaftaran event ini sedang ditutup atau tidak ditemukan.');
        }

        $today = \Carbon\Carbon::now()->format('Y-m-d');
        if ($event->tgl_mulai->format('Y-m-d') > $today || $event->tgl_akhir->format('Y-m-d') < $today) {
            return redirect()->back()->with('error', 'Masa pendaftaran untuk event ini belum dibuka atau sudah ditutup berdasarkan tanggal.');
        }

        if ($event->kuota <= 0) {
            return redirect()->back()->with('error', 'Kuota event ini sudah penuh.');
        }

        // Mencegah melamar ke jabatan definitif sendiri
        if ($pegawai->id_jabatan == $event->id_jabatan) {
            return redirect()->back()->with('error', 'Anda tidak dapat mendaftar pada jabatan yang sedang Anda duduki definitif saat ini.');
        }

        $exists = KandidatRotasi::where('id_event', $id_event)
                                ->where('id_user', $pegawai->id)
                                ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Anda sudah mendaftar untuk event ini.');
        }

        KandidatRotasi::create([
            'id_jabatan' => $event->id_jabatan,
            'id_user' => $pegawai->id,
            'id_event' => $event->id,
            'jalur_pendaftaran' => 'Self-Nomination',
            'alasan_peminatan' => $request->alasan_peminatan,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Berhasil mendaftar. Menunggu persetujuan Atasan Anda.');
    }

    /**
     * Admin mendaftarkan pegawai tertentu ke Event (Managerial Assignment)
     */
    public function assign(Request $request)
    {
        $request->validate([
            'id_event' => 'required|exists:tb_event_penugasan,id',
            'id_user' => 'required|exists:tb_users,id',
        ]);

        $event = EventPenugasan::findOrFail($request->id_event);
        $pegawai = User::findOrFail($request->id_user);

        if ($pegawai->id_jabatan == $event->id_jabatan) {
            return redirect()->back()->with('error', 'Pegawai tersebut sudah menduduki jabatan ini secara definitif.');
        }

        if (!in_array($event->status, ['Pendaftaran', 'Perhitungan'])) {
            return redirect()->back()->with('error', 'Event ini tidak sedang dalam masa pendaftaran atau perhitungan.');
        }

        $exists = KandidatRotasi::where('id_event', $event->id)
                                ->where('id_user', $request->id_user)
                                ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Pegawai tersebut sudah terdaftar di event ini.');
        }

        KandidatRotasi::create([
            'id_jabatan' => $event->id_jabatan,
            'id_user' => $request->id_user,
            'id_event' => $event->id,
            'jalur_pendaftaran' => 'Managerial Assignment',
            'status' => 'approved', // Langsung disetujui karena ditunjuk Admin
        ]);

        return redirect()->back()->with('success', 'Pegawai berhasil didaftarkan ke event secara manual.');
    }

    /**
     * Menampilkan riwayat pengajuan mandiri atau penugasan untuk Pegawai
     */
    public function riwayat()
    {
        $user = Auth::user();
        $pegawai = $user;

        if (!$pegawai) {
            return redirect()->route('dashboard')->with('error', 'Data profil belum lengkap.');
        }

        $riwayat = KandidatRotasi::with(['eventPenugasan', 'jabatan'])
                                ->where('id_user', $pegawai->id)
                                ->orderBy('created_at', 'desc')
                                ->get();

        return view('bursa-jabatan.riwayat', compact('riwayat'));
    }
}
