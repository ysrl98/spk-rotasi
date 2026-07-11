<?php

namespace App\Http\Controllers;

use App\Models\KandidatRotasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ValidasiPengajuanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = KandidatRotasi::with(['pegawai.jabatan', 'jabatan', 'eventPenugasan'])
                        ->where('jalur_pendaftaran', 'Self-Nomination');

        // Jika user adalah Atasan, hanya tampilkan pengajuan dari pegawai di bidangnya
        if ($user->role === 'atasan' && $user->id_jabatan) {
            $query->whereHas('pegawai', function ($q) use ($user) {
                $q->where('id_jabatan', $user->id_jabatan)
                  ->orWhere('id_jabatan_tugas', $user->id_jabatan);
            });
        }

        $pengajuans = $query->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('admin.validasi-pengajuan.index', compact('pengajuans'));
    }

    public function approve($id)
    {
        $kandidat = KandidatRotasi::findOrFail($id);
        
        if ($kandidat->status === 'pending') {
            $kandidat->update(['status' => 'approved']);
            return redirect()->back()->with('success', 'Pengajuan mandiri berhasil disetujui.');
        }

        return redirect()->back()->with('error', 'Status pengajuan tidak valid untuk disetujui.');
    }

    public function reject($id)
    {
        $kandidat = KandidatRotasi::findOrFail($id);
        
        if ($kandidat->status === 'pending') {
            $kandidat->update(['status' => 'rejected']);
            return redirect()->back()->with('success', 'Pengajuan mandiri berhasil ditolak.');
        }

        return redirect()->back()->with('error', 'Status pengajuan tidak valid untuk ditolak.');
    }
}
