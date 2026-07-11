@extends('layouts.app')

@section('content')
<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-800 dark:text-white transition-colors duration-300">Master Laporan Kedinasan</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-2 transition-colors duration-300">Pratinjau data & cetak dokumen resmi kepegawaian.</p>
    </div>

    <!-- Filter Periode Aktif -->
    <div class="bg-white dark:bg-slate-800/80 border border-slate-100 dark:border-slate-700/50 p-4 rounded-2xl shadow-sm transition-colors duration-300">
        <form action="{{ route('laporan.index') }}" method="GET" class="flex items-center gap-3">
            <label for="periode" class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider whitespace-nowrap">Event:</label>
            <select name="periode" id="periode" onchange="this.form.submit()" class="bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                @forelse($periodes as $p)
                    <option value="{{ $p->id_event }}" {{ $p->id_event == $selectedPeriodeId ? 'selected' : '' }}>{{ $p->nama_periode }}</option>
                @empty
                    <option value="">Belum Ada Event</option>
                @endforelse
            </select>
        </form>
    </div>
</div>

<!-- Tab Navigation -->
<div class="mb-6 overflow-x-auto custom-scrollbar">
    <div class="flex gap-1.5 min-w-max bg-white/70 dark:bg-slate-800/70 backdrop-blur-xl border border-slate-200/50 dark:border-slate-700/50 rounded-2xl p-1.5 shadow-sm">
        <button onclick="switchTab('nominatif')" data-tab="nominatif" class="tab-btn active-tab px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-300">Nominatif Pegawai</button>
        <button onclick="switchTab('jabatan')" data-tab="jabatan" class="tab-btn px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-300">Peta Jabatan</button>
        <button onclick="switchTab('kompetensi')" data-tab="kompetensi" class="tab-btn px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-300">Standar Kompetensi</button>
        <button onclick="switchTab('arsip')" data-tab="arsip" class="tab-btn px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-300">Nilai Arsip</button>
        <button onclick="switchTab('observasi')" data-tab="observasi" class="tab-btn px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-300">Nilai Observasi</button>
        <button onclick="switchTab('spk')" data-tab="spk" class="tab-btn px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-300">Detail SPK</button>
        <button onclick="switchTab('ranking')" data-tab="ranking" class="tab-btn px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-300">Rekomendasi</button>
        <button onclick="switchTab('spt')" data-tab="spt" class="tab-btn px-4 py-2.5 rounded-xl text-xs font-semibold transition-all duration-300 relative">
            SPT Penugasan
            @if($dataSpt->count() > 0)
            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center">{{ $dataSpt->count() }}</span>
            @endif
        </button>
    </div>
</div>

<!-- Tab Contents -->
<div class="tab-contents">

    <!-- TAB 1: Nominatif Pegawai -->
    <div id="tab-nominatif" class="tab-panel">
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden">
            <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 dark:border-slate-700/50">
                <div>
                    <h3 class="font-bold text-lg text-slate-800 dark:text-white">Daftar Nominatif Pegawai</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Total: {{ $dataPegawai->count() }} pegawai terdaftar</p>
                </div>
                <a href="{{ route('laporan.pegawai') }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition font-semibold text-xs shadow-md hover:shadow-lg active:scale-95">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Cetak PDF
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-700/50"><tr>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">No</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">NIP</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Pangkat</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Golongan</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jabatan</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse($dataPegawai as $i => $p)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition">
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $i + 1 }}</td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300 font-mono">{{ $p->nip }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-800 dark:text-white">{{ $p->nama }}</td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $p->pangkat }}</td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $p->golongan }}</td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $p->jabatan->nama_jabatan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400 dark:text-slate-500">Belum ada data pegawai</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 2: Peta Jabatan -->
    <div id="tab-jabatan" class="tab-panel hidden">
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden">
            <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 dark:border-slate-700/50">
                <div>
                    <h3 class="font-bold text-lg text-slate-800 dark:text-white">Peta Jabatan & Kuota Formasi</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Total: {{ $dataJabatan->count() }} jabatan</p>
                </div>
                <a href="{{ route('laporan.jabatan') }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition font-semibold text-xs shadow-md hover:shadow-lg active:scale-95">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Cetak PDF
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-700/50"><tr>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">No</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama Jabatan</th>
                        <th class="py-3 px-4 text-center font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Kuota Kosong</th>
                        <th class="py-3 px-4 text-center font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status Rotasi</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse($dataJabatan as $i => $j)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition">
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $i + 1 }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-800 dark:text-white">{{ $j->nama_jabatan }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $j->kuota_kosong > 0 ? 'bg-amber-50 dark:bg-amber-900/30 text-amber-700 dark:text-amber-300' : 'bg-slate-100 dark:bg-slate-700 text-slate-400' }}">
                                    {{ $j->kuota_kosong }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center text-slate-600 dark:text-slate-300">{{ $j->status_rotasi ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-400 dark:text-slate-500">Belum ada data jabatan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 3: Standar Kompetensi -->
    <div id="tab-kompetensi" class="tab-panel hidden">
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden">
            <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 dark:border-slate-700/50">
                <div>
                    <h3 class="font-bold text-lg text-slate-800 dark:text-white">Standar Kompetensi Target Jabatan</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Profil target kriteria per jabatan</p>
                </div>
                <a href="{{ route('laporan.target') }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition font-semibold text-xs shadow-md hover:shadow-lg active:scale-95">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Cetak PDF
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-700/50"><tr>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">No</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jabatan</th>
                        <th class="py-3 px-4 text-center font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jumlah Kriteria</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse($dataTarget as $i => $j)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition">
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $i + 1 }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-800 dark:text-white">{{ $j->nama_jabatan }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $j->targetProfil->count() > 0 ? 'bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300' : 'bg-slate-100 dark:bg-slate-700 text-slate-400' }}">
                                    {{ $j->targetProfil->count() }} kriteria
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="py-8 text-center text-slate-400 dark:text-slate-500">Belum ada data target</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 4: Nilai Arsip -->
    <div id="tab-arsip" class="tab-panel hidden">
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden">
            <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 dark:border-slate-700/50">
                <div>
                    <h3 class="font-bold text-lg text-slate-800 dark:text-white">Rekapitulasi Nilai Arsip Pegawai</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Nilai objektif: Pendidikan, Masa Kerja, SKP, Disiplin</p>
                </div>
                <a href="{{ route('laporan.arsip') }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl transition font-semibold text-xs shadow-md hover:shadow-lg active:scale-95">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Cetak PDF
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-700/50"><tr>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">No</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jabatan</th>
                        <th class="py-3 px-4 text-center font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status Arsip</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse($dataArsip as $i => $p)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition">
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $i + 1 }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-800 dark:text-white">{{ $p->nama }}</td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $p->jabatan->nama_jabatan ?? '-' }}</td>
                            <td class="py-3 px-4 text-center">
                                @if($p->arsip)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300">Terisi</span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400">Belum</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-400 dark:text-slate-500">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 5: Nilai Observasi -->
    <div id="tab-observasi" class="tab-panel hidden">
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden">
            <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 dark:border-slate-700/50">
                <div>
                    <h3 class="font-bold text-lg text-slate-800 dark:text-white">Rekapitulasi Nilai Observasi Pegawai</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Nilai subjektif: Inisiatif & Kerjasama</p>
                </div>
                <a href="{{ route('laporan.observasi') }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl transition font-semibold text-xs shadow-md hover:shadow-lg active:scale-95">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Cetak PDF
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-700/50"><tr>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">No</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jabatan</th>
                        <th class="py-3 px-4 text-center font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status Observasi</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse($dataObservasi as $i => $p)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition">
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $i + 1 }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-800 dark:text-white">{{ $p->nama }}</td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $p->jabatan->nama_jabatan ?? '-' }}</td>
                            <td class="py-3 px-4 text-center">
                                @if($p->observasi)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300">Terisi</span>
                                @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-red-50 dark:bg-red-900/30 text-red-600 dark:text-red-400">Belum</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="py-8 text-center text-slate-400 dark:text-slate-500">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 6: Detail SPK -->
    <div id="tab-spk" class="tab-panel hidden">
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden">
            <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 dark:border-slate-700/50">
                <div>
                    <h3 class="font-bold text-lg text-slate-800 dark:text-white">Detail Perhitungan SPK</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Event: {{ $selectedPeriodeName }} — {{ $dataDetailSpk->count() }} jabatan tujuan</p>
                </div>
                <a href="{{ route('laporan.detail', ['periode' => $selectedPeriodeId]) }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl transition font-semibold text-xs shadow-md hover:shadow-lg active:scale-95">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Cetak PDF
                </a>
            </div>
            <div class="p-6 space-y-4">
                @forelse($dataDetailSpk as $jabatanId => $kandidats)
                <div class="bg-slate-50/70 dark:bg-slate-700/30 rounded-2xl p-4 border border-slate-100 dark:border-slate-700/50">
                    <h4 class="font-bold text-sm text-slate-700 dark:text-slate-200 mb-3">{{ $kandidats->first()->jabatan->nama_jabatan ?? 'Jabatan #'.$jabatanId }}</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead><tr>
                                <th class="py-2 px-3 text-left font-bold text-slate-500 dark:text-slate-400">Nama Kandidat</th>
                                <th class="py-2 px-3 text-left font-bold text-slate-500 dark:text-slate-400">Jabatan Asal</th>
                                <th class="py-2 px-3 text-center font-bold text-slate-500 dark:text-slate-400">Nilai Total</th>
                            </tr></thead>
                            <tbody class="divide-y divide-slate-200/50 dark:divide-slate-600/50">
                                @foreach($kandidats as $k)
                                <tr>
                                    <td class="py-2 px-3 font-semibold text-slate-800 dark:text-white">{{ $k->pegawai->nama ?? '-' }}</td>
                                    <td class="py-2 px-3 text-slate-600 dark:text-slate-300">{{ $k->pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                                    <td class="py-2 px-3 text-center font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($k->nilai_total, 4) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @empty
                <div class="py-12 text-center text-slate-400 dark:text-slate-500">
                    <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                    <p class="font-semibold">Tidak ada data perhitungan SPK untuk event ini</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- TAB 7: Rekomendasi Peringkat -->
    <div id="tab-ranking" class="tab-panel hidden">
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden">
            <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 dark:border-slate-700/50">
                <div>
                    <h3 class="font-bold text-lg text-slate-800 dark:text-white">Rekomendasi Peringkat Penugasan</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Event: {{ $selectedPeriodeName }}</p>
                </div>
                <a href="{{ route('laporan.ranking', ['periode' => $selectedPeriodeId]) }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl transition font-semibold text-xs shadow-md hover:shadow-lg active:scale-95">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                    Cetak PDF
                </a>
            </div>
            <div class="p-6 space-y-4">
                @forelse($dataRanking as $jabatanId => $kandidats)
                <div class="bg-slate-50/70 dark:bg-slate-700/30 rounded-2xl p-4 border border-slate-100 dark:border-slate-700/50">
                    <h4 class="font-bold text-sm text-slate-700 dark:text-slate-200 mb-3">{{ $kandidats->first()->jabatan->nama_jabatan ?? 'Jabatan #'.$jabatanId }}</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead><tr>
                                <th class="py-2 px-3 text-center font-bold text-slate-500 dark:text-slate-400">Rank</th>
                                <th class="py-2 px-3 text-left font-bold text-slate-500 dark:text-slate-400">Nama Kandidat</th>
                                <th class="py-2 px-3 text-center font-bold text-slate-500 dark:text-slate-400">Nilai Total</th>
                                <th class="py-2 px-3 text-center font-bold text-slate-500 dark:text-slate-400">Status</th>
                            </tr></thead>
                            <tbody class="divide-y divide-slate-200/50 dark:divide-slate-600/50">
                                @foreach($kandidats as $idx => $k)
                                <tr class="{{ $idx === 0 ? 'bg-emerald-50/50 dark:bg-emerald-900/10' : '' }}">
                                    <td class="py-2 px-3 text-center font-bold {{ $idx === 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500' }}">
                                        @if($idx === 0) 🏆 @endif #{{ $idx + 1 }}
                                    </td>
                                    <td class="py-2 px-3 font-semibold text-slate-800 dark:text-white">{{ $k->pegawai->nama ?? '-' }}</td>
                                    <td class="py-2 px-3 text-center font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($k->nilai_total, 4) }}</td>
                                    <td class="py-2 px-3 text-center">
                                        @php $status = $k->status_validasi ?? 'Menunggu'; @endphp
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold
                                            {{ $status === 'Disetujui' || $status === 'Dieksekusi' ? 'bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300' : ($status === 'Ditolak' ? 'bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400' : 'bg-slate-100 dark:bg-slate-600 text-slate-500 dark:text-slate-300') }}">
                                            {{ $status }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @empty
                <div class="py-12 text-center text-slate-400 dark:text-slate-500">
                    <p class="font-semibold">Tidak ada data ranking untuk event ini</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- TAB 8: SPT Penugasan -->
    <div id="tab-spt" class="tab-panel hidden">
        <div class="bg-white dark:bg-slate-800/80 rounded-3xl border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden">
            <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 dark:border-slate-700/50">
                <div>
                    <h3 class="font-bold text-lg text-slate-800 dark:text-white">Surat Perintah Tugas (SPT)</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Event: {{ $selectedPeriodeName }} — {{ $dataSpt->count() }} pegawai disetujui/dieksekusi</p>
                </div>
                <div class="flex gap-2">
                    @if($dataSpt->count() > 0)
                    <a href="{{ route('cetak.spt', ['periode' => $selectedPeriodeId]) }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl transition font-semibold text-xs shadow-md hover:shadow-lg active:scale-95">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
                        Cetak Semua SPT
                    </a>
                    @endif
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-slate-50 dark:bg-slate-700/50"><tr>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">No</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama Pegawai</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jabatan Asal</th>
                        <th class="py-3 px-4 text-left font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jabatan Tujuan</th>
                        <th class="py-3 px-4 text-center font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
                        <th class="py-3 px-4 text-center font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                        @forelse($dataSpt as $i => $spt)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition">
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $i + 1 }}</td>
                            <td class="py-3 px-4 font-semibold text-slate-800 dark:text-white">{{ $spt->pegawai->nama ?? '-' }}</td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $spt->pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                            <td class="py-3 px-4 text-slate-600 dark:text-slate-300">{{ $spt->jabatan->nama_jabatan ?? '-' }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300">
                                    {{ $spt->status_validasi }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <a href="{{ route('cetak.spt.individu', $spt->id) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 dark:bg-indigo-900/30 hover:bg-indigo-100 dark:hover:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 rounded-lg text-[10px] font-bold transition active:scale-95">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                                    Cetak SPT
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="py-12 text-center text-slate-400 dark:text-slate-500">
                            <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            <p class="font-semibold">Tidak ada SPT yang disetujui untuk event ini</p>
                            <p class="text-[10px] mt-1">SPT akan muncul setelah Pimpinan memvalidasi hasil rotasi.</p>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function switchTab(tabName) {
        // Hide all panels
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
        // Remove active from all buttons
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('active-tab');
        });
        // Show selected panel
        const panel = document.getElementById('tab-' + tabName);
        if (panel) panel.classList.remove('hidden');
        // Mark active button
        const btn = document.querySelector('[data-tab="' + tabName + '"]');
        if (btn) btn.classList.add('active-tab');
    }
</script>
<style>
    .tab-btn {
        color: #64748b;
        background: transparent;
    }
    .tab-btn:hover {
        background: rgba(99, 102, 241, 0.05);
        color: #4f46e5;
    }
    .tab-btn.active-tab {
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: #fff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }
    .dark .tab-btn {
        color: #94a3b8;
    }
    .dark .tab-btn:hover {
        background: rgba(99, 102, 241, 0.1);
        color: #818cf8;
    }
    .dark .tab-btn.active-tab {
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: #fff;
    }
</style>
@endpush
