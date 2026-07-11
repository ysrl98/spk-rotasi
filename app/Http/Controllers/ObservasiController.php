<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Observasi;
use App\Models\KandidatRotasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ObservasiController extends Controller
{
    public function index()
    {
        $query = User::where('role', 'Pegawai')->with('observasi');
        if (Auth::user()->role === 'Kasi') {
            $query->where('id_jabatan', Auth::user()->id_jabatan);
        }
        $pegawais = $query->get()->sortBy(function($pegawai) {
            $isLengkap = $pegawai->observasi 
                && $pegawai->observasi->nilai_inisiatif > 0 
                && $pegawai->observasi->nilai_kerjasama > 0;
            return $isLengkap ? 1 : 0;
        })->values();
        
        return view('observasi.index', compact('pegawais'));
    }

    public function edit(string $id)
    {
        $pegawai = User::findOrFail($id);
        $observasi = Observasi::where('id_user', $id)->first();
        // Cek apakah pegawai ini sedang mendaftar di bursa jabatan
        $kandidat = KandidatRotasi::where('id_user', $id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->first();
        
        return view('observasi.edit', compact('pegawai', 'observasi', 'kandidat'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nilai_inisiatif' => 'required|numeric|min:1|max:5',
            'nilai_kerjasama' => 'required|numeric|min:1|max:5',
            'catatan_observasi' => 'required|string',
        ]);

        Observasi::updateOrCreate(
            ['id_user' => $id],
            [
                'id_penilai' => Auth::id() ?? 1, // Fallback ke 1 jika Auth belum berjalan
                'nilai_inisiatif' => $request->nilai_inisiatif,
                'nilai_kerjasama' => $request->nilai_kerjasama,
                'catatan_observasi' => $request->catatan_observasi,
            ]
        );

        return redirect()->route('observasi.index')->with('success', 'Data Observasi pegawai berhasil diperbarui.');
    }
}
