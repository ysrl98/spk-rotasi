<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Nantinya controller-controller ini yang akan kita buat satu per satu
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\TargetProfilController;
use App\Http\Controllers\BobotGapKontroller;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\ObservasiController;
use App\Http\Controllers\SpkController;
use App\Http\Controllers\ValidasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfilPegawaiController;
use App\Http\Controllers\ValidasiProfilController;
use App\Http\Controllers\BursaJabatanController;
use App\Http\Controllers\ValidasiPengajuanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rute Autentikasi
Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Bypass route for testing if sessions are failing on normal login
Route::get('/bypass', function () {
    $user = \App\Models\User::where('username', 'admin')->first();
    if ($user) {
        \Illuminate\Support\Facades\Auth::login($user);
        return redirect()->intended('dashboard');
    }
    return 'Admin not found';
});

// Rute dengan Wajib Login
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Umum
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ==========================================
    // 1. RUTE KHUSUS ADMIN (Subag Pembinaan)
    // ==========================================
    Route::middleware(['role:Admin'])->group(function () {
        // Kelola Data Master
        Route::resource('event', \App\Http\Controllers\EventPenugasanController::class);
        Route::post('event/{id}/status', [\App\Http\Controllers\EventPenugasanController::class, 'updateStatus'])->name('event.status');
        
        Route::resource('pegawai', PegawaiController::class)->except(['index', 'show']);
        Route::resource('jabatan', JabatanController::class)->except(['index']);
        Route::resource('kriteria', KriteriaController::class);
        
        // Pengaturan Parameter SPK
        Route::resource('target-profil', TargetProfilController::class);
        Route::resource('bobot-gap', BobotGapKontroller::class);
        Route::get('/pengaturan', [\App\Http\Controllers\PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan', [\App\Http\Controllers\PengaturanController::class, 'update'])->name('pengaturan.update');
        
        // Input Data Arsip Objektif (Full access for Admin)
        Route::resource('arsip', ArsipController::class)->except(['index', 'show']);
        
        // Eksekusi SPK Profile Matching
        Route::get('/spk/proses', [SpkController::class, 'proses'])->name('spk.proses');
        Route::post('/spk/hitung', [SpkController::class, 'hitung'])->name('spk.hitung');
        Route::post('/spk/eksekusi', [SpkController::class, 'eksekusi'])->name('spk.eksekusi');
        
        // Validasi Profil Pegawai
        Route::get('/validasi-profil', [ValidasiProfilController::class, 'index'])->name('validasi-profil.index');
        Route::get('/validasi-profil/{id}', [ValidasiProfilController::class, 'show'])->name('validasi-profil.show');
        Route::post('/validasi-profil/{id}/approve', [ValidasiProfilController::class, 'approve'])->name('validasi-profil.approve');
        Route::post('/validasi-profil/{id}/reject', [ValidasiProfilController::class, 'reject'])->name('validasi-profil.reject');
        
        // Bursa Jabatan (Managerial Assignment)
        Route::post('/bursa-jabatan/assign', [BursaJabatanController::class, 'assign'])->name('bursa-jabatan.assign');
        
        // Validasi Pengajuan Mandiri
        Route::get('/validasi-pengajuan', [ValidasiPengajuanController::class, 'index'])->name('validasi-pengajuan.index');
        Route::post('/validasi-pengajuan/{id}/approve', [ValidasiPengajuanController::class, 'approve'])->name('validasi-pengajuan.approve');
        Route::post('/validasi-pengajuan/{id}/reject', [ValidasiPengajuanController::class, 'reject'])->name('validasi-pengajuan.reject');
    });

    // ==========================================
    // RUTE BERSAMA (Admin, Pimpinan, & Kasi)
    // ==========================================
    Route::middleware(['role:Admin,Pimpinan,Kasi'])->group(function () {
        Route::get('/jabatan', [JabatanController::class, 'index'])->name('jabatan.index');
        Route::get('/spk/hasil', [SpkController::class, 'hasil'])->name('spk.hasil');
        
        // Data Pegawai (Read Only for non-admin)
        Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
        Route::get('/pegawai/{pegawai}', [PegawaiController::class, 'show'])->name('pegawai.show');

        // Data Arsip (Read Only for non-admin)
        Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip.index');
        Route::get('/arsip/{arsip}', [ArsipController::class, 'show'])->name('arsip.show');
        
        // Master Laporan Dashboard
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        
        // 8 Laporan Cetak PDF (Bersama Admin, Pimpinan, Kasi)
        Route::get('/laporan/pegawai', [LaporanController::class, 'pegawai'])->name('laporan.pegawai');
        Route::get('/laporan/jabatan', [LaporanController::class, 'jabatan'])->name('laporan.jabatan');
        Route::get('/laporan/target', [LaporanController::class, 'target'])->name('laporan.target');
        Route::get('/laporan/arsip', [LaporanController::class, 'arsip'])->name('laporan.arsip');
        Route::get('/laporan/observasi', [LaporanController::class, 'observasi'])->name('laporan.observasi');
        Route::get('/laporan/detail-spk', [LaporanController::class, 'detailSpk'])->name('laporan.detail');
        Route::get('/laporan/ranking', [LaporanController::class, 'ranking'])->name('laporan.ranking');
        Route::get('/cetak-spt-penugasan', [LaporanController::class, 'cetakSPT'])->name('cetak.spt');
        Route::get('/cetak-spt-individu/{id}', [LaporanController::class, 'cetakSptIndividu'])->name('cetak.spt.individu');
    });

    // ==========================================
    // 2. RUTE KHUSUS ATASAN PENILAI (Eselon IV)
    // ==========================================
    Route::middleware(['role:Kasi'])->group(function () {
        // Input Nilai Observasi Subjektif (Inisiatif & Kerjasama)
        Route::get('/observasi', [ObservasiController::class, 'index'])->name('observasi.index');
        Route::get('/observasi/{id}/edit', [ObservasiController::class, 'edit'])->name('observasi.edit');
        Route::put('/observasi/{id}', [ObservasiController::class, 'update'])->name('observasi.update');
    });

    // ==========================================
    // 3. RUTE KHUSUS PEGAWAI
    // ==========================================
    Route::middleware(['role:Pegawai'])->group(function () {
        Route::get('/profil-pegawai', [ProfilPegawaiController::class, 'index'])->name('pegawai.profil.index');
        Route::put('/profil-pegawai', [ProfilPegawaiController::class, 'update'])->name('pegawai.profil.update');
        
        // Bursa Jabatan (Internal Job Market)
        Route::get('/bursa-jabatan', [BursaJabatanController::class, 'index'])->name('bursa-jabatan.index');
        Route::post('/bursa-jabatan/apply', [BursaJabatanController::class, 'apply'])->name('bursa-jabatan.apply');

        // Riwayat Lamaran Saya
        Route::get('/pengajuan-saya', [BursaJabatanController::class, 'riwayat'])->name('pegawai.pengajuan.index');

        // Unduh SPT Mandiri (Pegawai mengunduh SPT miliknya sendiri)
        Route::get('/spt-saya', [LaporanController::class, 'cetakSptSaya'])->name('cetak.spt.saya');
    });

    // ==========================================
    // 3. RUTE KHUSUS PIMPINAN (Kajari)
    // ==========================================
    Route::middleware(['role:Pimpinan'])->group(function () {
        // Validasi Hasil Rotasi
        Route::get('/validasi', [ValidasiController::class, 'index'])->name('validasi.index');
        Route::get('/validasi/detail/{id_event}', [ValidasiController::class, 'show'])->name('validasi.show');
        Route::post('/validasi/{id}/setuju', [ValidasiController::class, 'setuju'])->name('validasi.setuju');
        Route::post('/validasi/{id}/tolak', [ValidasiController::class, 'tolak'])->name('validasi.tolak');
        Route::post('/validasi/{id}/batal', [ValidasiController::class, 'batal'])->name('validasi.batal');
    });
});
