@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Riwayat Pengajuan Saya</h1>
    <p class="text-slate-500 dark:text-slate-400 mt-2">Daftar semua lamaran pada bursa jabatan dan status terkini.</p>
</div>

<div class="bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/50 shadow-sm rounded-2xl overflow-hidden animate-in">
    @if($riwayat->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700">
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama Event</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jabatan Tujuan</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jalur</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status Evaluasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-sm">
                    @foreach($riwayat as $item)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/20 transition-colors">
                            <td class="py-4 px-6 text-slate-600 dark:text-slate-300">
                                {{ $item->created_at->format('d M Y') }}
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-800 dark:text-white">
                                {{ $item->eventPenugasan->judul_event ?? '-' }}
                                @if($item->eventPenugasan && $item->eventPenugasan->status == 'Selesai')
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-600 border border-slate-200">Selesai</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-slate-600 dark:text-slate-300">
                                {{ $item->jabatan->nama_jabatan ?? '-' }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium {{ $item->jalur_pendaftaran == 'Self-Nomination' ? 'bg-indigo-50 text-indigo-700 border-indigo-200' : 'bg-teal-50 text-teal-700 border-teal-200' }} border">
                                    {{ $item->jalur_pendaftaran }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                @if($item->status == 'pending')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-500/20">Menunggu Kasi</span>
                                @elseif($item->status == 'approved')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-indigo-50 dark:bg-indigo-500/10 text-indigo-700 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-500/20">Evaluasi SPK</span>
                                @elseif(str_starts_with($item->status, 'rejected'))
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-rose-50 dark:bg-rose-500/10 text-rose-700 dark:text-rose-400 border border-rose-200 dark:border-rose-500/20">Ditolak</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 dark:bg-slate-700/50 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600">{{ $item->status }}</span>
                                @endif

                                @php
                                    // Check final result from HasilRotasi if event is finished
                                    $finalResult = \App\Models\HasilRotasi::where('id_event', $item->id_event)
                                        ->where('id_pegawai', $item->id_pegawai)
                                        ->where('status_validasi', 'Dieksekusi')
                                        ->first();
                                @endphp

                                @if($item->eventPenugasan && $item->eventPenugasan->status == 'Selesai')
                                    @if($finalResult)
                                        <div class="mt-2 text-[11px] font-bold text-emerald-600 dark:text-emerald-400 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                            Terpilih & Disetujui Pimpinan
                                        </div>
                                    @else
                                        <div class="mt-2 text-[11px] font-medium text-slate-500 flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                            Tidak Terpilih / Kandas
                                        </div>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="p-12 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 dark:bg-slate-700/50 mb-4 border border-slate-100 dark:border-slate-600">
                <svg class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-2">Belum Ada Riwayat</h3>
            <p class="text-slate-500 dark:text-slate-400 mb-6">Anda belum pernah melamar pada bursa jabatan manapun atau didaftarkan pada event.</p>
            <a href="{{ route('bursa-jabatan.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl transition-colors shadow-sm gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                Lihat Bursa Jabatan
            </a>
        </div>
    @endif
</div>
@endsection
