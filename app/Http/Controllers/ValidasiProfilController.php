<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Arsip;
use Illuminate\Http\Request;

class ValidasiProfilController extends Controller
{
    public function index()
    {
        $pegawais = User::where('role', 'Pegawai')->where('status_validasi', 'pending')->get();
        return view('admin.validasi-profil.index', compact('pegawais'));
    }

    public function show($id)
    {
        $pegawai = User::findOrFail($id);
        return view('admin.validasi-profil.show', compact('pegawai'));
    }

    public function approve(Request $request, $id)
    {
        $pegawai = User::findOrFail($id);
        $pegawai->update(['status_validasi' => 'approved']);
        
        $pegawai->syncArsip();

        return redirect()->route('validasi-profil.index')->with('success', 'Profil pegawai berhasil divalidasi dan nilai kriteria telah dikonversi otomatis.');
    }

    public function reject(Request $request, $id)
    {
        $pegawai = User::findOrFail($id);
        $pegawai->update(['status_validasi' => 'rejected']);

        return redirect()->route('validasi-profil.index')->with('success', 'Profil pegawai telah ditolak.');
    }
}
