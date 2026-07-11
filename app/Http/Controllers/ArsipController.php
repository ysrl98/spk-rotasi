<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Arsip;
use Illuminate\Http\Request;

class ArsipController extends Controller
{
    public function index()
    {
        $pegawais = User::where('role', 'Pegawai')->with('arsip')->get()->sortBy(function($pegawai) {
            $isLengkap = $pegawai->arsip 
                && $pegawai->arsip->nilai_pendidikan > 0 
                && $pegawai->arsip->nilai_masa_kerja > 0 
                && $pegawai->arsip->nilai_skp > 0 
                && $pegawai->arsip->nilai_disiplin > 0;
            return $isLengkap ? 1 : 0;
        })->values();
        
        return view('arsip.index', compact('pegawais'));
    }


}
