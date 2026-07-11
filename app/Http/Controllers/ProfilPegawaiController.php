<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilPegawaiController extends Controller
{
    public function index()
    {
        $pegawai = \App\Models\User::with('observasi')->find(Auth::id());

        return view('pegawai.profil.index', compact('pegawai'));
    }

    public function update(Request $request)
    {
        $pegawai = Auth::user();

        $request->validate([
            'jenjang_pendidikan' => 'required|string|max:50',
            'jurusan' => 'required|string|max:150',
            'riwayat_diklat' => 'nullable|string',
            'riwayat_pekerjaan' => 'nullable|string',
            'masa_kerja_bulan' => 'required|integer|min:0',
            'skor_skp_terakhir' => 'required|numeric|min:0|max:100',
            'file_ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_skp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['jenjang_pendidikan', 'jurusan', 'riwayat_diklat', 'riwayat_pekerjaan', 'masa_kerja_bulan', 'skor_skp_terakhir']);
        $data['status_validasi'] = 'pending';

        if ($request->hasFile('file_ijazah')) {
            // Hapus file lama jika ada
            if ($pegawai->file_ijazah && Storage::disk('public')->exists($pegawai->file_ijazah)) {
                Storage::disk('public')->delete($pegawai->file_ijazah);
            }
            
            $file = $request->file('file_ijazah');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('ijazah', $filename, 'public');
            $data['file_ijazah'] = $path;
        }

        if ($request->hasFile('file_skp')) {
            // Hapus file lama jika ada
            if ($pegawai->file_skp && Storage::disk('public')->exists($pegawai->file_skp)) {
                Storage::disk('public')->delete($pegawai->file_skp);
            }
            
            $file = $request->file('file_skp');
            $filename = time() . '_skp_' . $file->getClientOriginalName();
            $path = $file->storeAs('skp', $filename, 'public');
            $data['file_skp'] = $path;
        }

        $pegawai->update($data);

        return redirect()->route('pegawai.profil.index')->with('success', 'Profil berhasil diperbarui dan menunggu validasi Atasan/Admin.');
    }
}
