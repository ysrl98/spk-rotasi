@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Dashboard Pegawai</h1>
    <p class="text-slate-500 dark:text-slate-400 mt-2">Selamat datang, {{ Auth::user()->nama ?? Auth::user()->nip }}!</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-805 dark:text-emerald-400 flex items-center gap-3">
        <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-medium text-sm">{{ session('success') }}</span>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Kolom Kiri (Profil & Jabatan Saat Ini) -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Status Profil -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700/50 p-6 relative overflow-hidden group">
            <div class="absolute top-0 right-0 p-4 opacity-10 transform translate-x-4 -translate-y-4 group-hover:scale-110 transition-transform duration-500">
                <svg class="w-24 h-24 text-slate-800 dark:text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                </svg>
            </div>
            
            <h3 class="text-sm font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-4">Status Profil</h3>
            
            @if(!$pegawai)
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-semibold text-sm mb-4 border border-rose-200">
                    <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-rose-500"></span></span>
                    Belum Lengkap
                </div>
                <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Data profil Anda belum lengkap. Anda belum bisa melamar pada bursa jabatan.</p>
                <a href="{{ route('pegawai.profil.index') }}" class="inline-block px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition-colors shadow-sm">Lengkapi Profil</a>
            @else
                @if($pegawai->status_validasi == 'approved')
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 font-semibold text-sm mb-4 border border-emerald-200 dark:border-emerald-500/20">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        Disetujui
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Profil Anda telah divalidasi dan memenuhi syarat untuk mendaftar bursa jabatan.</p>
                @elseif($pegawai->status_validasi == 'pending')
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400 font-semibold text-sm mb-4 border border-amber-200 dark:border-amber-500/20">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        Menunggu Validasi
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Profil Anda sedang ditinjau oleh Kasi/Admin. Mohon tunggu.</p>
                @elseif($pegawai->status_validasi == 'rejected')
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-400 font-semibold text-sm mb-4 border border-rose-200 dark:border-rose-500/20">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                        Ditolak
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 mb-4">Validasi ditolak. Silakan periksa dan perbarui kembali profil Anda.</p>
                @endif
                <a href="{{ route('pegawai.profil.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 font-semibold text-sm inline-flex items-center gap-1 transition-colors relative z-10">
                    Lihat Profil <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" /></svg>
                </a>
            @endif
        </div>

        <!-- Jabatan Saat Ini -->
        <div class="bg-indigo-600 rounded-3xl shadow-lg p-6 relative overflow-hidden text-white">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-500 to-indigo-700 opacity-90"></div>
            <div class="absolute -bottom-8 -right-8 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl"></div>
            
            <div class="relative z-10">
                <h3 class="text-indigo-200 font-semibold uppercase tracking-wider text-xs mb-1">Jabatan Saat Ini</h3>
                <div class="text-xl font-bold mb-4 leading-tight">
                    {{ $pegawai->jabatan->nama_jabatan ?? 'Belum ada jabatan' }}
                </div>
                
                @if($pegawai && $pegawai->tmt_jabatan)
                <div class="flex items-center gap-2 text-indigo-100 text-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    TMT: {{ \Carbon\Carbon::parse($pegawai->tmt_jabatan)->format('d M Y') }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Kolom Kanan (Pengumuman SPT & Riwayat Lamaran) -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Pengumuman Penugasan Baru -->
        @if($mySpt)
        <div class="bg-gradient-to-r from-emerald-500 to-teal-600 rounded-3xl shadow-lg p-1">
            <div class="bg-white dark:bg-slate-800 rounded-[22px] p-6 flex flex-col sm:flex-row items-center gap-6 justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white">Selamat! Anda Mendapat Penugasan Baru</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Anda ditugaskan sebagai <strong class="text-emerald-600 dark:text-emerald-400">{{ $mySpt->jabatan->nama_jabatan ?? '-' }}</strong> pada Event: {{ $mySpt->eventPenugasan->judul_event ?? '-' }}.</p>
                    </div>
                </div>
                <div class="shrink-0">
                    <a href="{{ route('cetak.spt.saya') }}" target="_blank" class="inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl shadow-md transition-colors gap-2 w-full sm:w-auto">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                        Unduh SPT
                    </a>
                </div>
            </div>
        </div>
        @endif

        <!-- Riwayat Lamaran / Pengajuan Aktif -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700/50 p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-slate-800 dark:text-white">Pengajuan Bursa Jabatan Anda</h2>
                <a href="{{ route('bursa-jabatan.index') }}" class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300">Lihat Bursa &rarr;</a>
            </div>

            @if($lamaranAktif && $lamaranAktif->count() > 0)
                <div class="space-y-4">
                    @foreach($lamaranAktif->take(5) as $lamaran)
                        <div class="p-4 rounded-2xl border border-slate-100 dark:border-slate-700/50 hover:bg-slate-50 dark:hover:bg-slate-700/20 transition-colors">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <div class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">{{ $lamaran->eventPenugasan->judul_event ?? 'Event' }}</div>
                                    <div class="text-base font-bold text-slate-800 dark:text-white">{{ $lamaran->jabatan->nama_jabatan ?? '-' }}</div>
                                    <div class="text-sm text-slate-500 mt-1">Jalur: <span class="font-medium text-slate-700 dark:text-slate-300">{{ $lamaran->jalur_pendaftaran }}</span></div>
                                </div>
                                <div>
                                    @if($lamaran->status == 'pending')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-500/20">Menunggu Kasi</span>
                                    @elseif($lamaran->status == 'approved')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-500/20">Evaluasi SPK</span>
                                    @elseif(str_starts_with($lamaran->status, 'rejected'))
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-500/20">Ditolak</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 dark:bg-slate-700/50 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600">{{ $lamaran->status }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                    @if($lamaranAktif->count() > 5)
                        <div class="text-center pt-2">
                            <a href="{{ route('pegawai.pengajuan.index') }}" class="text-sm font-semibold text-slate-500 hover:text-indigo-600 transition-colors">Lihat Semua Riwayat...</a>
                        </div>
                    @endif
                </div>
            @else
                <div class="text-center py-8">
                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700/50 mb-3">
                        <svg class="w-6 h-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 text-sm">Anda belum mengajukan lamaran ke bursa jabatan manapun.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
