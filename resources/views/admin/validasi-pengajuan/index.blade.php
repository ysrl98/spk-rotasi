@extends('layouts.app')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white transition-colors duration-300">Validasi Pengajuan Mandiri</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-1 transition-colors duration-300">Persetujuan pendaftaran rotasi bursa jabatan oleh pegawai.</p>
    </div>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-600 dark:text-emerald-400 text-sm font-medium">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 text-rose-600 dark:text-rose-400 text-sm font-medium">
        {{ session('error') }}
    </div>
@endif

<div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-slate-100 dark:border-slate-700/50 overflow-hidden transition-colors duration-300">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-700/50 border-b border-slate-100 dark:border-slate-700/50">
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">No</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Pegawai</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Jabatan Diajukan</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Waktu Pengajuan</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="py-4 px-6 text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                @forelse($pengajuans as $index => $pengajuan)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/20 transition-colors">
                    <td class="py-4 px-6 text-sm text-slate-500 dark:text-slate-400">{{ $index + 1 }}</td>
                    <td class="py-4 px-6">
                        <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $pengajuan->pegawai->nama }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $pengajuan->pegawai->nip }}</p>
                    </td>
                    <td class="py-4 px-6">
                        <span class="text-sm font-semibold text-slate-700 dark:text-slate-300">{{ $pengajuan->jabatan->nama_jabatan }}</span>
                    </td>
                    <td class="py-4 px-6 text-sm text-slate-500 dark:text-slate-400">
                        {{ $pengajuan->created_at->format('d M Y, H:i') }}
                    </td>
                    <td class="py-4 px-6">
                        @if($pengajuan->status === 'pending')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-amber-50 text-amber-600 dark:bg-amber-500/10 dark:text-amber-400 border border-amber-200 dark:border-amber-500/20">
                                Menunggu Persetujuan
                            </span>
                        @elseif($pengajuan->status === 'approved')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
                                Disetujui
                            </span>
                        @elseif($pengajuan->status === 'rejected')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-rose-50 text-rose-600 dark:bg-rose-500/10 dark:text-rose-400 border border-rose-200 dark:border-rose-500/20">
                                Ditolak
                            </span>
                        @endif
                    </td>
                    <td class="py-4 px-6 text-right space-x-2">
                        @if($pengajuan->status === 'pending')
                            <div class="flex items-center justify-end gap-2">
                                <form action="{{ route('validasi-pengajuan.approve', $pengajuan->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-emerald-100 hover:bg-emerald-200 dark:bg-emerald-500/20 dark:hover:bg-emerald-500/30 text-emerald-700 dark:text-emerald-400 rounded-lg text-xs font-bold transition" onclick="return confirm('Yakin ingin menyetujui pengajuan ini?')">Setujui</button>
                                </form>
                                <form action="{{ route('validasi-pengajuan.reject', $pengajuan->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-rose-100 hover:bg-rose-200 dark:bg-rose-500/20 dark:hover:bg-rose-500/30 text-rose-700 dark:text-rose-400 rounded-lg text-xs font-bold transition" onclick="return confirm('Yakin ingin menolak pengajuan ini?')">Tolak</button>
                                </form>
                            </div>
                        @else
                            <span class="text-xs text-slate-400 italic font-medium">Sudah Direspon</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 px-6 text-center text-slate-500 dark:text-slate-400 bg-slate-50 dark:bg-slate-700/20">
                        Belum ada riwayat pengajuan mandiri dari pegawai.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
