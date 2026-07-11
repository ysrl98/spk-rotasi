@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white transition-colors duration-300">Input Nilai Observasi</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-1 transition-colors duration-300">Form pengisian nilai observasi untuk pegawai: <strong class="text-indigo-600 dark:text-indigo-400 font-semibold">{{ $pegawai->nama }}</strong> (NIP: {{ $pegawai->nip }}).</p>
    </div>
    <a href="{{ route('observasi.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-xl transition-colors font-semibold flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Kolom Kiri: Portofolio Pegawai -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/50 shadow-sm p-6 rounded-3xl transition-colors duration-300">
            <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4 border-b border-slate-100 dark:border-slate-700 pb-2">Profil & Portofolio</h3>
            
            <div class="space-y-4 text-sm">
                <div>
                    <span class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Pangkat / Golongan</span>
                    <span class="block font-medium text-slate-800 dark:text-slate-200 mt-1">{{ $pegawai->pangkat }} / {{ $pegawai->golongan }}</span>
                </div>
                <div>
                    <span class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Pendidikan</span>
                    <span class="block font-medium text-slate-800 dark:text-slate-200 mt-1">{{ $pegawai->jenjang_pendidikan }} - {{ $pegawai->jurusan }}</span>
                </div>
                <div>
                    <span class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Skor SKP Terakhir</span>
                    <span class="block font-medium text-emerald-600 dark:text-emerald-400 mt-1">{{ $pegawai->skor_skp_terakhir }}</span>
                </div>
                <div>
                    <span class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Riwayat Pekerjaan/Jabatan</span>
                    <div class="mt-1 p-3 bg-slate-50 dark:bg-slate-700/30 rounded-xl text-slate-600 dark:text-slate-300 italic">
                        {{ $pegawai->riwayat_pekerjaan ?: 'Tidak ada riwayat pekerjaan/jabatan yang diisi.' }}
                    </div>
                </div>

                @if($kandidat)
                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700/50">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400 mb-2">
                        Pendaftar Bursa Jabatan
                    </span>
                    <span class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase">Alasan Peminatan</span>
                    <div class="mt-1 p-3 bg-indigo-50/50 dark:bg-indigo-900/20 border border-indigo-100 dark:border-indigo-800/30 rounded-xl text-slate-700 dark:text-slate-300">
                        "{{ $kandidat->alasan_peminatan ?: 'Tidak ada alasan yang ditulis.' }}"
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Form Penilaian (Checklist Rubrik) -->
    <div class="lg:col-span-2">
        <div class="bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/50 shadow-sm p-6 md:p-8 rounded-3xl transition-colors duration-300">
            <form action="{{ route('observasi.update', $pegawai->id) }}" method="POST" id="observasiForm" class="space-y-8">
                @csrf
                @method('PUT')
                
                <!-- Hidden inputs for calculated scores -->
                <input type="hidden" name="nilai_inisiatif" id="nilai_inisiatif" value="{{ old('nilai_inisiatif', $observasi->nilai_inisiatif ?? 1) }}">
                <input type="hidden" name="nilai_kerjasama" id="nilai_kerjasama" value="{{ old('nilai_kerjasama', $observasi->nilai_kerjasama ?? 1) }}">

                <div class="mb-4">
                    <p class="text-sm text-slate-500 dark:text-slate-400">Silakan beri tanda centang (✓) pada indikator perilaku yang menurut Anda paling menggambarkan diri pegawai ini. Skor angka akan dihitung secara otomatis berdasarkan jumlah centang.</p>
                </div>

                <!-- Rubrik Inisiatif -->
                <div class="bg-slate-50 dark:bg-slate-700/20 rounded-2xl p-5 border border-slate-200 dark:border-slate-700/50">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="font-bold text-slate-800 dark:text-white text-lg flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            Penilaian Inisiatif
                        </h4>
                        <div class="px-3 py-1 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-lg font-bold">
                            Skor: <span id="display_inisiatif">1</span>/5
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <label class="flex items-start gap-3 cursor-pointer group">
                            <input type="checkbox" class="chk-inisiatif mt-1 w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">Menyelesaikan tugas-tugas rutin tanpa perlu terus diawasi atau disuruh.</span>
                        </label>
                        <label class="flex items-start gap-3 cursor-pointer group">
                            <input type="checkbox" class="chk-inisiatif mt-1 w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">Sering memberikan gagasan, ide baru, atau saran untuk perbaikan kerja.</span>
                        </label>
                        <label class="flex items-start gap-3 cursor-pointer group">
                            <input type="checkbox" class="chk-inisiatif mt-1 w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">Proaktif mencari solusi sendiri ketika dihadapkan pada kendala pekerjaan.</span>
                        </label>
                        <label class="flex items-start gap-3 cursor-pointer group">
                            <input type="checkbox" class="chk-inisiatif mt-1 w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">Bersedia mengambil tanggung jawab tambahan di luar deskripsi pekerjaannya secara sukarela.</span>
                        </label>
                    </div>
                </div>
                
                <!-- Rubrik Kerjasama -->
                <div class="bg-slate-50 dark:bg-slate-700/20 rounded-2xl p-5 border border-slate-200 dark:border-slate-700/50">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="font-bold text-slate-800 dark:text-white text-lg flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Penilaian Kerjasama
                        </h4>
                        <div class="px-3 py-1 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400 rounded-lg font-bold">
                            Skor: <span id="display_kerjasama">1</span>/5
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <label class="flex items-start gap-3 cursor-pointer group">
                            <input type="checkbox" class="chk-kerjasama mt-1 w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">Aktif berkomunikasi dengan baik bersama rekan kerja dan atasan.</span>
                        </label>
                        <label class="flex items-start gap-3 cursor-pointer group">
                            <input type="checkbox" class="chk-kerjasama mt-1 w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">Menunjukkan sikap menghargai perbedaan pendapat dalam forum/diskusi.</span>
                        </label>
                        <label class="flex items-start gap-3 cursor-pointer group">
                            <input type="checkbox" class="chk-kerjasama mt-1 w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">Bersedia membantu rekan kerja lain yang sedang mengalami kesulitan pekerjaan.</span>
                        </label>
                        <label class="flex items-start gap-3 cursor-pointer group">
                            <input type="checkbox" class="chk-kerjasama mt-1 w-4 h-4 text-emerald-600 border-gray-300 rounded focus:ring-emerald-500">
                            <span class="text-sm text-slate-700 dark:text-slate-300 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">Mampu menekan ego pribadi demi mencapai target tim/bidang bersama.</span>
                        </label>
                    </div>
                </div>

                <!-- Catatan Evaluasi -->
                <div>
                    <label for="catatan_observasi" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Catatan Evaluasi / Rekomendasi (Wajib) <span class="text-rose-500">*</span></label>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">Tuliskan narasi singkat mengenai kinerja pegawai ini. Catatan ini akan dibaca langsung oleh Bapak Kajari (Pimpinan) pada saat validasi hasil SPK.</p>
                    <textarea name="catatan_observasi" id="catatan_observasi" rows="4" class="w-full border @error('catatan_observasi') border-red-500 focus:ring-red-500 @else border-slate-300 dark:border-slate-600 focus:ring-indigo-500 @enderror bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-3 rounded-xl focus:outline-none focus:ring-2 focus:border-transparent transition-all shadow-sm" placeholder="Berikan komentar objektif mengenai kinerja, kelebihan, atau area yang perlu ditingkatkan..." required>{{ old('catatan_observasi', $observasi->catatan_observasi ?? '') }}</textarea>
                    @error('catatan_observasi')
                        <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 pt-6 border-t border-slate-100 dark:border-slate-700/50">
                    <button type="submit" class="w-full bg-indigo-600 text-white px-5 py-3 rounded-xl font-bold text-sm hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-200 dark:shadow-indigo-900/20">Simpan Penilaian Observasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Elements
        const chkInisiatif = document.querySelectorAll('.chk-inisiatif');
        const chkKerjasama = document.querySelectorAll('.chk-kerjasama');
        const inputInisiatif = document.getElementById('nilai_inisiatif');
        const inputKerjasama = document.getElementById('nilai_kerjasama');
        const displayInisiatif = document.getElementById('display_inisiatif');
        const displayKerjasama = document.getElementById('display_kerjasama');

        // Initial setup for existing scores
        let currentInisiatif = parseInt(inputInisiatif.value) || 1;
        let currentKerjasama = parseInt(inputKerjasama.value) || 1;

        // Check checkboxes based on current score (score - 1 checkboxes checked)
        for(let i=0; i<Math.min(currentInisiatif - 1, 4); i++) {
            if(chkInisiatif[i]) chkInisiatif[i].checked = true;
        }
        for(let i=0; i<Math.min(currentKerjasama - 1, 4); i++) {
            if(chkKerjasama[i]) chkKerjasama[i].checked = true;
        }

        displayInisiatif.innerText = currentInisiatif;
        displayKerjasama.innerText = currentKerjasama;

        // Add event listeners
        chkInisiatif.forEach(chk => {
            chk.addEventListener('change', updateInisiatifScore);
        });

        chkKerjasama.forEach(chk => {
            chk.addEventListener('change', updateKerjasamaScore);
        });

        function updateInisiatifScore() {
            let checked = 0;
            chkInisiatif.forEach(chk => { if(chk.checked) checked++; });
            const score = checked + 1; // Base score 1 + checks (max 5)
            inputInisiatif.value = score;
            displayInisiatif.innerText = score;
        }

        function updateKerjasamaScore() {
            let checked = 0;
            chkKerjasama.forEach(chk => { if(chk.checked) checked++; });
            const score = checked + 1; // Base score 1 + checks (max 5)
            inputKerjasama.value = score;
            displayKerjasama.innerText = score;
        }
    });
</script>
@endpush
@endsection
