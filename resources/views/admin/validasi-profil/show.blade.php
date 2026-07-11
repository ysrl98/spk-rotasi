@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white transition-colors duration-300">Detail Validasi Profil Pegawai</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Periksa dokumen pendukung dan konfirmasi kecocokan profil pegawai.</p>
    </div>
    <div>
        <a href="{{ route('validasi-profil.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-slate-600 dark:text-slate-350 hover:bg-slate-100 dark:hover:bg-slate-700/50 rounded-xl transition duration-200 border border-slate-200 dark:border-slate-700/80">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 animate-in">
    <!-- Left Column: Details -->
    <div class="lg:col-span-2 bg-white dark:bg-slate-800/80 backdrop-blur-xl border border-slate-100 dark:border-slate-700/50 shadow-sm rounded-2xl overflow-hidden transition-colors duration-300">
        <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/50">
            <h2 class="font-bold text-slate-850 dark:text-white text-base">Data Pegawai: {{ $pegawai->nama }}</h2>
        </div>

        <div class="p-6">
            <div class="divide-y divide-slate-100 dark:divide-slate-700/50">
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center">
                    <span class="w-full sm:w-1/3 text-xs font-bold text-slate-400 dark:text-slate-550 uppercase tracking-wider mb-1 sm:mb-0">NIP</span>
                    <span class="text-sm text-slate-800 dark:text-slate-200 font-semibold">{{ $pegawai->nip }}</span>
                </div>
                
                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center">
                    <span class="w-full sm:w-1/3 text-xs font-bold text-slate-400 dark:text-slate-550 uppercase tracking-wider mb-1 sm:mb-0">Nama Lengkap</span>
                    <span class="text-sm text-slate-800 dark:text-slate-200 font-semibold">{{ $pegawai->nama }}</span>
                </div>

                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center">
                    <span class="w-full sm:w-1/3 text-xs font-bold text-slate-400 dark:text-slate-550 uppercase tracking-wider mb-1 sm:mb-0">Pangkat / Golongan</span>
                    <span class="text-sm text-slate-800 dark:text-slate-200 font-semibold">{{ $pegawai->pangkat }} / {{ $pegawai->golongan }}</span>
                </div>

                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center">
                    <span class="w-full sm:w-1/3 text-xs font-bold text-slate-400 dark:text-slate-555 uppercase tracking-wider mb-1 sm:mb-0">Jabatan Saat Ini</span>
                    <span class="text-sm text-slate-800 dark:text-slate-200">{{ $pegawai->jabatan ? $pegawai->jabatan->nama_jabatan : '-' }}</span>
                </div>

                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center">
                    <span class="w-full sm:w-1/3 text-xs font-bold text-slate-400 dark:text-slate-555 uppercase tracking-wider mb-1 sm:mb-0">Jenjang Pendidikan</span>
                    <span class="text-sm text-slate-800 dark:text-slate-200 font-bold bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-400 px-2.5 py-0.5 rounded-full inline-block w-max">{{ $pegawai->jenjang_pendidikan }}</span>
                </div>

                <div class="py-3.5 flex flex-col sm:flex-row">
                    <span class="w-full sm:w-1/3 text-xs font-bold text-slate-400 dark:text-slate-555 uppercase tracking-wider mb-1 sm:mb-0">Riwayat Diklat</span>
                    <span class="text-sm text-slate-850 dark:text-slate-200 whitespace-pre-line">{{ $pegawai->riwayat_diklat ?: 'Tidak ada' }}</span>
                </div>

                <div class="py-3.5 flex flex-col sm:flex-row sm:items-center">
                    <span class="w-full sm:w-1/3 text-xs font-bold text-slate-400 dark:text-slate-555 uppercase tracking-wider mb-1 sm:mb-0">Masa Kerja</span>
                    <span class="text-sm text-slate-850 dark:text-slate-200 font-semibold">{{ $pegawai->masa_kerja_bulan }} Bulan <span class="text-xs text-slate-450 dark:text-slate-500 font-normal">(sekitar {{ floor($pegawai->masa_kerja_bulan / 12) }} Tahun)</span></span>
                </div>

                <div class="py-3.5 flex flex-col sm:items-start">
                    <span class="w-full text-xs font-bold text-slate-400 dark:text-slate-555 uppercase tracking-wider mb-2">Dokumen Ijazah</span>
                    <div class="w-full">
                        @if($pegawai->file_ijazah)
                            <div class="mb-3">
                                <a href="{{ asset('storage/' . $pegawai->file_ijazah) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-500/10 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-500/20 transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                    Buka di Tab Baru
                                </a>
                            </div>
                            @php
                                $extension = strtolower(pathinfo($pegawai->file_ijazah, PATHINFO_EXTENSION));
                            @endphp
                            @if(in_array($extension, ['jpg', 'jpeg', 'png']))
                                <img src="{{ asset('storage/' . $pegawai->file_ijazah) }}" alt="Ijazah" class="w-full max-w-2xl rounded-xl border border-slate-200 dark:border-slate-700/80 shadow-sm">
                            @else
                                <iframe src="{{ asset('storage/' . $pegawai->file_ijazah) }}" class="w-full h-96 rounded-xl border border-slate-200 dark:border-slate-700/80 shadow-sm"></iframe>
                            @endif
                        @else
                            <span class="text-xs font-semibold text-rose-500 dark:text-rose-400">Tidak ada file yang diunggah.</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Action Box -->
    <div class="bg-white dark:bg-slate-800/80 backdrop-blur-xl border border-slate-100 dark:border-slate-700/50 shadow-sm rounded-2xl p-6 h-fit transition-colors duration-300">
        <h3 class="font-bold text-slate-800 dark:text-white text-base mb-2">Aksi Validasi</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-6 leading-relaxed">Persetujuan profil akan mengkonversi pendidikan terakhir dan masa kerja menjadi nilai kriteria Arsip secara otomatis.</p>
        
        <div class="space-y-3">
            <form action="{{ route('validasi-profil.approve', $pegawai->id) }}" method="POST">
                @csrf
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 px-4 rounded-xl shadow-md shadow-emerald-100 dark:shadow-none hover:shadow-lg transition duration-200 cursor-pointer text-sm" onclick="return confirm('Yakin ingin menyetujui profil ini?')">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    Setujui (Approve)
                </button>
            </form>

            <form action="{{ route('validasi-profil.reject', $pegawai->id) }}" method="POST">
                @csrf
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-rose-600 hover:bg-rose-700 text-white font-semibold py-3 px-4 rounded-xl shadow-md shadow-rose-100 dark:shadow-none hover:shadow-lg transition duration-200 cursor-pointer text-sm" onclick="return confirm('Yakin ingin menolak profil ini?')">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Tolak (Reject)
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
