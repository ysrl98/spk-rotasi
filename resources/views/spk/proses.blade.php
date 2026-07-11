@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800 dark:text-white transition-colors duration-300">Proses Perhitungan SPK Profile Matching</h1>
    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Lakukan proses perhitungan Profile Matching untuk masing-masing event penugasan yang sedang diproses.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-55 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-805 dark:text-emerald-400 flex items-center gap-3 animate-in">
        <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-medium text-sm text-slate-700 dark:text-slate-350">{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="mb-6 p-4 rounded-xl bg-rose-55 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 text-rose-805 dark:text-rose-400 flex items-center gap-3 animate-in">
        <svg class="w-5 h-5 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <span class="font-medium text-sm text-slate-700 dark:text-slate-350">{{ session('error') }}</span>
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    @forelse($events as $event)
        <div class="bg-white dark:bg-slate-800/80 backdrop-blur-xl rounded-2xl border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition duration-300">
            <!-- Card Header -->
            <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/50 flex items-center justify-between">
                <div>
                    <h2 class="font-bold text-slate-800 dark:text-white text-lg tracking-tight">{{ $event->judul_event }}</h2>
                    <p class="text-sm font-medium text-slate-600 dark:text-slate-300 mt-1">{{ $event->jabatan->nama_jabatan ?? 'Semua' }}</p>
                    <div class="flex items-center gap-4 mt-2">
                        <span class="inline-flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Kuota: <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $event->kuota }} Orang</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-xs text-slate-500 dark:text-slate-400">
                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Deadline: <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $event->tgl_akhir ? \Carbon\Carbon::parse($event->tgl_akhir)->translatedFormat('d M Y') : 'Tidak ditentukan' }}</span>
                        </span>
                    </div>
                </div>
                <div>
                    @if($event->status == 'Pendaftaran')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400 tracking-wide uppercase">Pendaftaran</span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-400 tracking-wide uppercase">{{ $event->status }}</span>
                    @endif
                </div>
            </div>

            <!-- Card Body -->
            <div class="p-6 flex-1 flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-slate-800 dark:text-white text-sm">Daftar Kandidat ({{ $event->kandidatRotasis->count() }})</h3>
                    <button type="button" onclick="openAssignModal({{ $event->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 bg-indigo-50 dark:bg-indigo-500/10 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-500/20 transition cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Kandidat
                    </button>
                </div>

                @if($event->kandidatRotasis->count() > 0)
                    <div class="space-y-3 flex-1 mb-6">
                        @foreach($event->kandidatRotasis as $kandidat)
                            <div class="flex items-center justify-between p-3.5 bg-slate-50/50 dark:bg-slate-700/20 rounded-xl border border-slate-100/80 dark:border-slate-700/50 hover:bg-slate-100/50 dark:hover:bg-slate-700/50 transition">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr($kandidat->user->nama, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-slate-850 dark:text-white text-sm">{{ $kandidat->user->nama }}</h4>
                                        <p class="text-xs text-slate-450 dark:text-slate-400">NIP. {{ $kandidat->user->nip }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <!-- Jalur Pendaftaran -->
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600 dark:bg-slate-700 dark:text-slate-300">
                                        {{ $kandidat->jalur_pendaftaran }}
                                    </span>
                                    
                                    <!-- Kelengkapan Data -->
                                    @php
                                        $isLengkap = $kandidat->user->arsip 
                                            && $kandidat->user->observasi
                                            && $kandidat->user->arsip->nilai_pendidikan > 0
                                            && $kandidat->user->arsip->nilai_masa_kerja > 0
                                            && $kandidat->user->arsip->nilai_skp > 0
                                            && $kandidat->user->arsip->nilai_disiplin > 0;
                                    @endphp
                                    <div class="flex items-center gap-1.5">
                                        @if($isLengkap)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">
                                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Lengkap
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-rose-100 text-rose-800 dark:bg-rose-500/20 dark:text-rose-400" title="Arsip atau Observasi belum terisi lengkap">
                                                <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                Belum Lengkap
                                            </span>
                                        @endif
                                        
                                        <button type="button" onclick="openDetailModal({{ $kandidat->id }})" class="p-1 text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition cursor-pointer" title="Lihat Kelengkapan Data">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>



                    <form action="{{ route('spk.hitung') }}" method="POST" class="mt-auto">
                        @csrf
                        <input type="hidden" name="id_event" value="{{ $event->id }}">
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-xl shadow-md shadow-indigo-200/50 dark:shadow-none hover:shadow-lg transition duration-200 cursor-pointer text-sm" onclick="return confirm('Mulai proses perhitungan SPK untuk event {{ $event->judul_event }}?')">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            Proses SPK Profile Matching
                        </button>
                    </form>
                @else
                    <div class="flex flex-col items-center justify-center py-8 px-4 bg-slate-50 dark:bg-slate-700/10 border border-dashed border-slate-200 dark:border-slate-700 rounded-xl flex-1 mb-6 text-center">
                        <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-400 dark:text-slate-500 mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <h4 class="font-medium text-slate-700 dark:text-slate-300 text-xs">Belum Ada Kandidat</h4>
                        <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 max-w-xs">Pegawai belum mengajukan diri atau didelegasikan untuk event ini.</p>
                    </div>
                @endif
            </div>
        </div>

        @foreach($event->kandidatRotasis as $kandidat)
            @push('modals')<!-- Modal Detail Kelengkapan -->
            <div id="modalDetail{{ $kandidat->id }}" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm hidden transition-opacity duration-300" role="dialog" aria-modal="true">
                <div class="modal-content bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-2xl max-w-md w-full mx-4 overflow-hidden flex flex-col max-h-[90vh] transform scale-95 opacity-0 transition-all duration-300">
                    <!-- Header -->
                    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/50 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
                        <div>
                            <h3 class="font-bold text-slate-800 dark:text-white text-base">Detail Kelengkapan Data</h3>
                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">{{ $kandidat->user->nama }} (NIP. {{ $kandidat->user->nip }})</p>
                        </div>
                        <button type="button" onclick="closeDetailModal({{ $kandidat->id }})" class="p-1.5 rounded-lg text-slate-400 dark:text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="p-6 space-y-4 text-sm overflow-y-auto">
                        <div class="space-y-3">
                            <!-- 1. Pendidikan -->
                            <div class="p-3 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20 space-y-2">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="font-semibold text-slate-700 dark:text-slate-300 block text-xs">Pendidikan (Dasar)</span>
                                        <span class="text-xs text-slate-400 dark:text-slate-500">Jenjang: {{ $kandidat->user->jenjang_pendidikan ?? '-' }} ({{ $kandidat->user->jurusan ?? '-' }})</span>
                                    </div>
                                    <div>
                                        @if($kandidat->user->arsip && $kandidat->user->arsip->nilai_pendidikan > 0)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-250/20">
                                                Skor: {{ $kandidat->user->arsip->nilai_pendidikan }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-400 border border-rose-250/20">
                                                Belum Diisi
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-[10px] text-slate-400 dark:text-slate-550 italic leading-relaxed">* Skor di atas adalah nilai dasar jenjang. Bonus +1 akan otomatis dihitung saat proses SPK jika jurusan sesuai dengan kebutuhan event penugasan.</p>
                            </div>

                            <!-- 2. Masa Kerja -->
                            <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                                <div>
                                    <span class="font-semibold text-slate-700 dark:text-slate-300 block text-xs">Masa Kerja</span>
                                    <span class="text-xs text-slate-400 dark:text-slate-500">Masa Kerja: {{ $kandidat->user->masa_kerja_tahun ?? 0 }} Thn {{ $kandidat->user->masa_kerja_bulan ?? 0 }} Bln</span>
                                </div>
                                <div>
                                    @if($kandidat->user->arsip && $kandidat->user->arsip->nilai_masa_kerja > 0)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-250/20">
                                            Skor: {{ $kandidat->user->arsip->nilai_masa_kerja }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-400 border border-rose-250/20">
                                            Belum Diisi
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- 3. Nilai SKP -->
                            <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                                <div>
                                    <span class="font-semibold text-slate-700 dark:text-slate-300 block text-xs">Nilai SKP</span>
                                    <span class="text-xs text-slate-400 dark:text-slate-500">SKP: {{ $kandidat->user->nilai_skp ?? '-' }}</span>
                                </div>
                                <div>
                                    @if($kandidat->user->arsip && $kandidat->user->arsip->nilai_skp > 0)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-250/20">
                                            Skor: {{ $kandidat->user->arsip->nilai_skp }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-400 border border-rose-250/20">
                                            Belum Diisi
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- 4. Disiplin -->
                            <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                                <div>
                                    <span class="font-semibold text-slate-700 dark:text-slate-300 block text-xs">Tingkat Disiplin</span>
                                    <span class="text-xs text-slate-400 dark:text-slate-500">Kehadiran: {{ $kandidat->user->disiplin_masuk ?? '-' }}</span>
                                </div>
                                <div>
                                    @if($kandidat->user->arsip && $kandidat->user->arsip->nilai_disiplin > 0)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-250/20">
                                            Skor: {{ $kandidat->user->arsip->nilai_disiplin }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-400 border border-rose-250/20">
                                            Belum Diisi
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- 5. Observasi Subjektif -->
                            <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20">
                                <div>
                                    <span class="font-semibold text-slate-700 dark:text-slate-300 block text-xs">Observasi Subjektif (Kasi)</span>
                                    @if($kandidat->user->observasi)
                                        <span class="text-xs text-slate-400 dark:text-slate-500">Inisiatif: {{ $kandidat->user->observasi->nilai_inisiatif }}/5, Kerjasama: {{ $kandidat->user->observasi->nilai_kerjasama }}/5</span>
                                    @else
                                        <span class="text-xs text-slate-400 dark:text-slate-500">Belum dinilai oleh Kasi</span>
                                    @endif
                                </div>
                                <div>
                                    @if($kandidat->user->observasi)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-250/20">
                                            Sudah Dinilai
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-400 border border-rose-250/20">
                                            Belum Diisi
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-6 py-4 bg-slate-50/50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-700/50 flex items-center justify-end">
                        <button type="button" onclick="closeDetailModal({{ $kandidat->id }})" class="px-4 py-2 text-xs font-bold text-slate-500 dark:text-slate-350 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
            @endpush
        @endforeach

        @push('modals')<!-- Modal Assign Managerial -->
        <div id="modalAssign{{ $event->id }}" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm hidden transition-opacity duration-300" role="dialog" aria-modal="true">
            <div class="modal-content bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-2xl max-w-lg w-full mx-4 overflow-hidden transform scale-95 opacity-0 transition-all duration-300">
                <form action="{{ route('bursa-jabatan.assign') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_event" value="{{ $event->id }}">
                    
                    <!-- Header -->
                    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/50 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
                        <div>
                            <h3 class="font-bold text-slate-800 dark:text-white text-base">Assign Kandidat</h3>
                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Delegasikan pegawai langsung untuk {{ $event->judul_event }}</p>
                        </div>
                        <button type="button" onclick="closeAssignModal({{ $event->id }})" class="p-1.5 rounded-lg text-slate-400 dark:text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="p-6 space-y-4">
                        <div>
                            <label for="pegawai-select-{{ $event->id }}" class="block text-xs font-bold text-slate-400 dark:text-slate-505 uppercase tracking-wider mb-2">Pilih Pegawai</label>
                            <select id="pegawai-select-{{ $event->id }}" name="id_user" class="w-full bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-650 focus:border-transparent transition-all" required>
                                <option value="" class="dark:bg-slate-800">-- Pilih Pegawai --</option>
                                @foreach($allPegawais as $peg)
                                    @if(!$event->kandidatRotasis->contains('id_user', $peg->id))
                                        <option value="{{ $peg->id }}" class="dark:bg-slate-800">{{ $peg->nama }} (NIP. {{ $peg->nip }})</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-6 py-4 bg-slate-50/50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-700/50 flex items-center justify-end gap-3">
                        <button type="button" onclick="closeAssignModal({{ $event->id }})" class="px-4 py-2 text-sm font-semibold text-slate-500 dark:text-slate-350 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl text-sm shadow-md shadow-indigo-100 dark:shadow-none hover:shadow-lg transition cursor-pointer">
                            Daftarkan Kandidat
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endpush
    @empty
        <div class="lg:col-span-2 animate-in">
            <div class="flex flex-col items-center justify-center p-12 bg-white dark:bg-slate-800/80 border border-slate-100 dark:border-slate-700/50 rounded-2xl text-center shadow-sm">
                <div class="w-16 h-16 rounded-full bg-slate-50 dark:bg-slate-700 flex items-center justify-center text-slate-400 dark:text-slate-500 mb-4 border border-slate-100 dark:border-slate-600">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">Tidak Ada Event Aktif</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 max-w-md">Belum ada event penugasan yang dibuka atau diproses untuk rotasi. Silakan atur di menu Event Penugasan.</p>
                <a href="{{ route('event.index') }}" class="mt-6 inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl shadow-sm transition">
                    Atur Event
                </a>
            </div>
        </div>
    @endforelse
</div>

<script>
    function openAssignModal(id) {
        const modal = document.getElementById('modalAssign' + id);
        if (modal) {
            modal.classList.remove('hidden');
            setTimeout(() => {
                const modalContent = modal.querySelector('.modal-content');
                if (modalContent) {
                    modalContent.classList.remove('scale-95', 'opacity-0');
                    modalContent.classList.add('scale-100', 'opacity-100');
                }
            }, 10);
        }
    }

    function closeAssignModal(id) {
        const modal = document.getElementById('modalAssign' + id);
        if (modal) {
            const modalContent = modal.querySelector('.modal-content');
            if (modalContent) {
                modalContent.classList.remove('scale-100', 'opacity-100');
                modalContent.classList.add('scale-95', 'opacity-0');
            }
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 200);
        }
    }

    function openDetailModal(id) {
        const modal = document.getElementById('modalDetail' + id);
        if (modal) {
            const modalContent = modal.querySelector('.modal-content');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }
    }

    function closeDetailModal(id) {
        const modal = document.getElementById('modalDetail' + id);
        if (modal) {
            const modalContent = modal.querySelector('.modal-content');
            if (modalContent) {
                modalContent.classList.remove('scale-100', 'opacity-100');
                modalContent.classList.add('scale-95', 'opacity-0');
            }
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 200);
        }
    }

    // Close on clicking outside the modal
    window.onclick = function(event) {
        if (event.target.id) {
            if (event.target.id.startsWith('modalAssign')) {
                const id = event.target.id.replace('modalAssign', '');
                closeAssignModal(id);
            } else if (event.target.id.startsWith('modalDetail')) {
                const id = event.target.id.replace('modalDetail', '');
                closeDetailModal(id);
            }
        }
    }
</script>
@endsection
