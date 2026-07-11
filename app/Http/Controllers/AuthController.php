<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nip' => 'required',
            'password' => 'required'
        ]);

        // Kita memetakan 'nip' dari input ke 'nip' di database tb_users
        $credentials = [
            'nip' => $request->nip,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            if ($user->role === 'Pegawai') {
                if ($user->status_validasi === 'pending') {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return back()->withErrors([
                        'nip' => 'Akun Anda sedang menunggu persetujuan Admin. Silakan tunggu.',
                    ])->onlyInput('nip');
                } elseif ($user->status_validasi === 'rejected') {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return back()->withErrors([
                        'nip' => 'Pendaftaran profil Anda ditolak oleh Admin. Silakan hubungi Admin.',
                    ])->onlyInput('nip');
                }
            }

            $request->session()->regenerate();
            
            // Redirect berdasarkan Role nantinya
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'nip' => 'NIP/Username atau password salah.',
        ])->onlyInput('nip');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|max:50|unique:tb_users,nip',
            'nama' => 'required|string|max:255',
            'pangkat' => 'required|string|max:100',
            'golongan' => 'required|string|max:50',
            'jenjang_pendidikan' => 'required|string|in:SMA/SMK,D3,S1,S2,S3',
            'jurusan' => 'required|string|max:150',
            'masa_kerja_bulan' => 'required|integer|min:0',
            'riwayat_diklat' => 'nullable|string',
            'riwayat_pekerjaan' => 'nullable|string',
            'skor_skp_terakhir' => 'required|numeric|min:0|max:100',
            'file_ijazah' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'file_skp' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'password' => 'required|min:6|confirmed',
        ], [
            'nip.unique' => 'NIP ini sudah terdaftar sebagai akun.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'file_ijazah.required' => 'File ijazah wajib diunggah.',
            'file_ijazah.max' => 'File ijazah maksimal berukuran 2MB.',
            'file_ijazah.mimes' => 'Format file ijazah harus berupa PDF, JPG, JPEG, atau PNG.',
        ]);

        // Upload file ijazah jika ada
        $fileIjazahPath = null;
        if ($request->hasFile('file_ijazah')) {
            $fileIjazahPath = $request->file('file_ijazah')->store('ijazah', 'public');
        }

        // Upload file skp jika ada
        $fileSkpPath = null;
        if ($request->hasFile('file_skp')) {
            $fileSkpPath = $request->file('file_skp')->store('skp', 'public');
        }

        \App\Models\User::create([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'Pegawai',
            'pangkat' => $request->pangkat,
            'golongan' => $request->golongan,
            'jenjang_pendidikan' => $request->jenjang_pendidikan,
            'jurusan' => $request->jurusan,
            'skor_skp_terakhir' => $request->skor_skp_terakhir,
            'masa_kerja_bulan' => $request->masa_kerja_bulan,
            'riwayat_diklat' => $request->riwayat_diklat,
            'riwayat_pekerjaan' => $request->riwayat_pekerjaan,
            'file_ijazah' => $fileIjazahPath,
            'file_skp' => $fileSkpPath,
            'status_validasi' => 'pending',
        ]);

        return redirect('/')->with('success', 'Pendaftaran berhasil! Silakan tunggu persetujuan (validasi) oleh Admin. Anda baru bisa login setelah divalidasi.');
    }
}