@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800 dark:text-white transition-colors duration-300">Validasi Profil Pegawai</h1>
    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Validasi dan setujui data pendukung Profile Matching yang diajukan oleh Pegawai.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-805 dark:text-emerald-400 flex items-center gap-3 animate-in">
        <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-medium text-sm text-slate-700 dark:text-slate-350">{{ session('success') }}</span>
    </div>
@endif

<div class="bg-white dark:bg-slate-800/80 rounded-[2rem] border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden transition-all duration-300 animate-in">
    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/50">
        <h2 class="font-bold text-slate-800 dark:text-white text-base">Daftar Menunggu Validasi</h2>
    </div>
    
    <div class="overflow-x-auto p-4">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-700/50">
                    <th class="py-4 px-6 font-semibold text-slate-650 dark:text-slate-300 text-xs uppercase tracking-wider border-b border-slate-100 dark:border-slate-700/50 rounded-l-xl">No</th>
                    <th class="py-4 px-6 font-semibold text-slate-650 dark:text-slate-300 text-xs uppercase tracking-wider border-b border-slate-100 dark:border-slate-700/50">NIP</th>
                    <th class="py-4 px-6 font-semibold text-slate-650 dark:text-slate-300 text-xs uppercase tracking-wider border-b border-slate-100 dark:border-slate-700/50">Nama</th>
                    <th class="py-4 px-6 font-semibold text-slate-650 dark:text-slate-300 text-xs uppercase tracking-wider border-b border-slate-100 dark:border-slate-700/50">Pendidikan</th>
                    <th class="py-4 px-6 font-semibold text-slate-650 dark:text-slate-300 text-xs uppercase tracking-wider border-b border-slate-100 dark:border-slate-700/50">Masa Kerja</th>
                    <th class="py-4 px-6 font-semibold text-slate-650 dark:text-slate-300 text-xs uppercase tracking-wider border-b border-slate-100 dark:border-slate-700/50">Status</th>
                    <th class="py-4 px-6 font-semibold text-slate-650 dark:text-slate-300 text-xs uppercase tracking-wider border-b border-slate-100 dark:border-slate-700/50 rounded-r-xl w-44 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                @forelse($pegawais as $key => $p)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="py-4 px-6 text-sm text-slate-600 dark:text-slate-400 font-semibold">{{ $key + 1 }}</td>
                        <td class="py-4 px-6 text-sm text-slate-800 dark:text-slate-300 font-semibold">{{ $p->nip }}</td>
                        <td class="py-4 px-6 text-sm text-slate-800 dark:text-white font-bold">{{ $p->nama }}</td>
                        <td class="py-4 px-6 text-sm text-slate-600 dark:text-slate-300">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400">
                                {{ $p->jenjang_pendidikan }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-sm text-slate-600 dark:text-slate-300">{{ $p->masa_kerja_bulan }} Bulan</td>
                        <td class="py-4 px-6 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-400 uppercase tracking-wider">
                                {{ $p->status_validasi }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <a href="{{ route('validasi-profil.show', $p->id) }}" class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-500/10 rounded-xl hover:bg-indigo-100 dark:hover:bg-indigo-500/20 transition duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                Detail & Validasi
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-500 dark:text-slate-400">
                            Tidak ada data profil yang menunggu validasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
