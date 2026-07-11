@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-slate-800 dark:text-white transition-colors duration-300">Data Arsip Pegawai</h1>
    <p class="text-slate-500 dark:text-slate-400 mt-2 transition-colors duration-300">Nilai objektif (Pendidikan, Masa Kerja, SKP, Disiplin) ini dihitung otomatis berdasarkan data latar belakang pegawai yang telah divalidasi.</p>
</div>

<div class="bg-white dark:bg-slate-800/80 rounded-[2rem] border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden transition-all duration-300">
    <div class="overflow-x-auto p-4">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 dark:bg-slate-700/50 rounded-xl">
                    <th class="py-4 px-6 font-semibold text-slate-600 dark:text-slate-300 text-sm border-b border-slate-100 dark:border-slate-700/50 first:rounded-l-xl">NIP</th>
                    <th class="py-4 px-6 font-semibold text-slate-600 dark:text-slate-300 text-sm border-b border-slate-100 dark:border-slate-700/50">Nama Pegawai</th>
                    <th class="py-4 px-6 font-semibold text-slate-600 dark:text-slate-300 text-sm border-b border-slate-100 dark:border-slate-700/50">Pendidikan</th>
                    <th class="py-4 px-6 font-semibold text-slate-600 dark:text-slate-300 text-sm border-b border-slate-100 dark:border-slate-700/50">Masa Kerja</th>
                    <th class="py-4 px-6 font-semibold text-slate-600 dark:text-slate-300 text-sm border-b border-slate-100 dark:border-slate-700/50">SKP</th>
                    <th class="py-4 px-6 font-semibold text-slate-600 dark:text-slate-300 text-sm border-b border-slate-100 dark:border-slate-700/50">Disiplin</th>
                    <th class="py-4 px-6 font-semibold text-slate-600 dark:text-slate-300 text-sm border-b border-slate-100 dark:border-slate-700/50 text-center last:rounded-r-xl">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pegawais as $pegawai)
                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/30 transition-colors group">
                    <td class="py-4 px-6 border-b border-slate-100 dark:border-slate-700/50 text-slate-700 dark:text-slate-300 font-medium">
                        {{ $pegawai->nip }}
                    </td>
                    <td class="py-4 px-6 border-b border-slate-100 dark:border-slate-700/50 text-slate-800 dark:text-slate-200 font-bold">
                        {{ $pegawai->nama }}
                    </td>
                    <td class="py-4 px-6 border-b border-slate-100 dark:border-slate-700/50 text-slate-600 dark:text-slate-400">
                        {{ $pegawai->arsip->nilai_pendidikan ?? '-' }}
                    </td>
                    <td class="py-4 px-6 border-b border-slate-100 dark:border-slate-700/50 text-slate-600 dark:text-slate-400">
                        {{ $pegawai->arsip->nilai_masa_kerja ?? '-' }}
                    </td>
                    <td class="py-4 px-6 border-b border-slate-100 dark:border-slate-700/50 text-slate-600 dark:text-slate-400">
                        {{ $pegawai->arsip->nilai_skp ?? '-' }}
                    </td>
                    <td class="py-4 px-6 border-b border-slate-100 dark:border-slate-700/50 text-slate-600 dark:text-slate-400">
                        {{ $pegawai->arsip->nilai_disiplin ?? '-' }}
                    </td>
                    <td class="py-4 px-6 border-b border-slate-100 dark:border-slate-700/50 text-center">
                        @php
                            $isLengkap = $pegawai->arsip 
                                && $pegawai->arsip->nilai_pendidikan > 0 
                                && $pegawai->arsip->nilai_masa_kerja > 0 
                                && $pegawai->arsip->nilai_skp > 0 
                                && $pegawai->arsip->nilai_disiplin > 0;
                        @endphp
                        <div class="flex items-center justify-center gap-2">
                            @if($isLengkap)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-400">
                                    Lengkap
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-400">
                                    Kosong
                                </span>
                            @endif
                            <button type="button" onclick="openDetailModal({{ $pegawai->id }})" class="p-1 text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition cursor-pointer" title="Lihat Kelengkapan Data">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@foreach ($pegawais as $pegawai)
    <!-- Modal Detail Kelengkapan -->
    <div id="modalDetail{{ $pegawai->id }}" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm hidden transition-opacity duration-300" role="dialog" aria-modal="true">
        <div class="modal-content bg-white dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 shadow-2xl max-w-md w-full mx-4 overflow-hidden flex flex-col max-h-[90vh] transform scale-95 opacity-0 transition-all duration-300">
                        <!-- Header -->
                        <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/50 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50">
                            <div>
                                <h3 class="font-bold text-slate-800 dark:text-white text-base">Detail Kelengkapan Data</h3>
                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">{{ $pegawai->nama }} (NIP. {{ $pegawai->nip }})</p>
                            </div>
                            <button type="button" onclick="closeDetailModal({{ $pegawai->id }})" class="p-1.5 rounded-lg text-slate-400 dark:text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-700 transition cursor-pointer">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Body -->
                        <div class="p-6 space-y-4 text-sm text-left overflow-y-auto">
                            <div class="space-y-3">
                                <!-- 1. Pendidikan -->
                                <div class="p-3 rounded-xl border border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/20 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <span class="font-semibold text-slate-700 dark:text-slate-300 block text-xs">Pendidikan (Dasar)</span>
                                            <span class="text-xs text-slate-400 dark:text-slate-500">Jenjang: {{ $pegawai->jenjang_pendidikan ?? '-' }} ({{ $pegawai->jurusan ?? '-' }})</span>
                                        </div>
                                        <div>
                                            @if($pegawai->arsip && $pegawai->arsip->nilai_pendidikan > 0)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-250/20">
                                                    Skor: {{ $pegawai->arsip->nilai_pendidikan }}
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
                                        <span class="text-xs text-slate-400 dark:text-slate-500">Masa Kerja: {{ $pegawai->masa_kerja_tahun ?? 0 }} Thn {{ $pegawai->masa_kerja_bulan ?? 0 }} Bln</span>
                                    </div>
                                    <div>
                                        @if($pegawai->arsip && $pegawai->arsip->nilai_masa_kerja > 0)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-250/20">
                                                Skor: {{ $pegawai->arsip->nilai_masa_kerja }}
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
                                        <span class="text-xs text-slate-400 dark:text-slate-500">SKP: {{ $pegawai->nilai_skp ?? '-' }}</span>
                                    </div>
                                    <div>
                                        @if($pegawai->arsip && $pegawai->arsip->nilai_skp > 0)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-250/20">
                                                Skor: {{ $pegawai->arsip->nilai_skp }}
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
                                        <span class="text-xs text-slate-400 dark:text-slate-500">Kehadiran: {{ $pegawai->disiplin_masuk ?? '-' }}</span>
                                    </div>
                                    <div>
                                        @if($pegawai->arsip && $pegawai->arsip->nilai_disiplin > 0)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-250/20">
                                                Skor: {{ $pegawai->arsip->nilai_disiplin }}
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
                                        @if($pegawai->observasi)
                                            <span class="text-xs text-slate-400 dark:text-slate-500">Inisiatif: {{ $pegawai->observasi->nilai_inisiatif }}/5, Kerjasama: {{ $pegawai->observasi->nilai_kerjasama }}/5</span>
                                        @else
                                            <span class="text-xs text-slate-400 dark:text-slate-500">Belum dinilai oleh Kasi</span>
                                        @endif
                                    </div>
                                    <div>
                                        @if($pegawai->observasi)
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
                            <button type="button" onclick="closeDetailModal({{ $pegawai->id }})" class="px-4 py-2 text-xs font-bold text-slate-500 dark:text-slate-350 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition cursor-pointer">
                                Tutup
                            </button>
                        </div>
        </div>
    </div>
@endforeach
@endsection

@push('scripts')
<script>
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
        if (event.target.id && event.target.id.startsWith('modalDetail')) {
            const id = event.target.id.replace('modalDetail', '');
            closeDetailModal(id);
        }
    }
</script>
@endpush
