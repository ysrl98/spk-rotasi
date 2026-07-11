@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800 dark:text-white transition-colors duration-300">Profil Pegawai</h1>
    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Lengkapi data profil Anda untuk keperluan perhitungan dan pendaftaran rotasi jabatan.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-805 dark:text-emerald-400 flex items-center gap-3 animate-in">
        <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-medium text-sm text-slate-700 dark:text-slate-350">{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 text-rose-805 dark:text-rose-450 flex items-center gap-3 animate-in">
        <svg class="w-5 h-5 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <span class="font-medium text-sm text-slate-700 dark:text-slate-350">{{ session('error') }}</span>
    </div>
@endif

<div class="bg-white dark:bg-slate-800/80 backdrop-blur-xl border border-slate-100 dark:border-slate-700/50 shadow-sm rounded-2xl overflow-hidden max-w-3xl mx-auto transition-colors duration-300 animate-in">
    <!-- Header -->
    <div class="px-6 py-5 border-b border-slate-100 dark:border-slate-700/50 flex items-center justify-between">
        <h2 class="font-bold text-slate-850 dark:text-white text-lg">Lengkapi Data Profil Anda</h2>
    </div>

    <!-- Body -->
    <div class="p-6">
        @if($pegawai->status_validasi == 'pending')
            <div class="mb-6 p-4 rounded-xl bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/20 text-amber-800 dark:text-amber-400 flex gap-3">
                <svg class="w-5 h-5 shrink-0 text-amber-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div class="text-xs">
                    <strong class="font-semibold">Perhatian:</strong> Data profil Anda sedang dalam proses validasi oleh Kasi/Admin.
                </div>
            </div>
        @elseif($pegawai->status_validasi == 'rejected')
            <div class="mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 text-rose-800 dark:text-rose-400 flex gap-3">
                <svg class="w-5 h-5 shrink-0 text-rose-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                </svg>
                <div class="text-xs">
                    <strong class="font-semibold">Ditolak:</strong> Validasi data profil Anda ditolak. Silakan periksa kembali dan submit ulang.
                </div>
            </div>
        @elseif($pegawai->status_validasi == 'approved')
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-800 dark:text-emerald-400 flex gap-3">
                <svg class="w-5 h-5 shrink-0 text-emerald-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-xs">
                    <strong class="font-semibold">Disetujui:</strong> Data profil Anda telah divalidasi dan digunakan untuk penilaian SPK.
                </div>
            </div>
        @endif

        <form id="form-profil" action="{{ route('pegawai.profil.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">NIP</label>
                    <input type="text" class="w-full bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed" value="{{ $pegawai->nip }}" readonly>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Nama</label>
                    <input type="text" class="w-full bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed" value="{{ $pegawai->nama }}" readonly>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Pangkat / Golongan</label>
                <input type="text" class="w-full bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-2.5 text-sm text-slate-500 dark:text-slate-400 cursor-not-allowed" value="{{ $pegawai->pangkat }} / {{ $pegawai->golongan }}" readonly>
            </div>

            <hr class="border-slate-100 dark:border-slate-700/50">
            
            <h3 class="font-bold text-slate-800 dark:text-white text-base">Data Pendukung Profile Matching</h3>

            <div>
                <label for="jenjang_pendidikan" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Jenjang Pendidikan Terakhir <span class="text-danger">*</span></label>
                <select id="jenjang_pendidikan" name="jenjang_pendidikan" class="w-full bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all @error('jenjang_pendidikan') border-red-500 dark:border-red-500 @enderror" required>
                    <option value="" class="dark:bg-slate-800">-- Pilih Pendidikan --</option>
                    <option value="SMA/SMK" class="dark:bg-slate-800" {{ $pegawai->jenjang_pendidikan == 'SMA/SMK' ? 'selected' : '' }}>SMA / SMK</option>
                    <option value="D3" class="dark:bg-slate-800" {{ $pegawai->jenjang_pendidikan == 'D3' ? 'selected' : '' }}>D3 (Diploma)</option>
                    <option value="S1" class="dark:bg-slate-800" {{ $pegawai->jenjang_pendidikan == 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
                    <option value="S2" class="dark:bg-slate-800" {{ $pegawai->jenjang_pendidikan == 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
                    <option value="S3" class="dark:bg-slate-800" {{ $pegawai->jenjang_pendidikan == 'S3' ? 'selected' : '' }}>S3 (Doktor)</option>
                </select>
                </select>
                @error('jenjang_pendidikan') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="jurusan" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Jurusan Pendidikan <span class="text-danger">*</span></label>
                <select id="jurusan" name="jurusan" class="w-full bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all @error('jurusan') border-red-500 dark:border-red-500 @enderror" required>
                    <option value="" class="dark:bg-slate-800">-- Pilih Jurusan (Pilih Pendidikan Terlebih Dahulu) --</option>
                </select>
                @error('jurusan') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="riwayat_diklat" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Riwayat Diklat</label>
                <textarea id="riwayat_diklat" name="riwayat_diklat" rows="3" placeholder="Sebutkan diklat yang pernah diikuti (jika ada)" class="w-full bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all @error('riwayat_diklat') border-red-500 dark:border-red-500 @enderror">{{ old('riwayat_diklat', $pegawai->riwayat_diklat) }}</textarea>
                @error('riwayat_diklat') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="riwayat_pekerjaan" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Riwayat Pekerjaan/Jabatan (Opsional)</label>
                <textarea id="riwayat_pekerjaan" name="riwayat_pekerjaan" rows="3" placeholder="Tuliskan riwayat jabatan/pekerjaan Anda sebelum menduduki jabatan saat ini" class="w-full bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all @error('riwayat_pekerjaan') border-red-500 dark:border-red-500 @enderror">{{ old('riwayat_pekerjaan', $pegawai->riwayat_pekerjaan) }}</textarea>
                @error('riwayat_pekerjaan') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="masa_kerja_bulan" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Masa Kerja (dalam bulan) <span class="text-danger">*</span></label>
                <input id="masa_kerja_bulan" type="number" name="masa_kerja_bulan" min="0" value="{{ old('masa_kerja_bulan', $pegawai->masa_kerja_bulan) }}" class="w-full bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all @error('masa_kerja_bulan') border-red-500 dark:border-red-500 @enderror" required>
                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1.5">Contoh: Jika Anda bekerja 2 tahun 6 bulan, masukkan 30.</p>
                @error('masa_kerja_bulan') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="skor_skp_terakhir" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Skor SKP Terakhir <span class="text-danger">*</span></label>
                <input id="skor_skp_terakhir" type="number" step="0.01" name="skor_skp_terakhir" min="0" max="100" value="{{ old('skor_skp_terakhir', $pegawai->skor_skp_terakhir) }}" class="w-full bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all @error('skor_skp_terakhir') border-red-500 dark:border-red-500 @enderror" required>
                @error('skor_skp_terakhir') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Upload File Ijazah / Dokumen (Opsional, PDF/JPG/PNG max 2MB)</label>
                
                @if($pegawai->file_ijazah)
                    <div class="mb-3">
                        <a href="{{ asset('storage/' . $pegawai->file_ijazah) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 bg-indigo-50 dark:bg-indigo-500/10 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-500/20 transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Lihat Dokumen Saat Ini
                        </a>
                    </div>
                @endif

                <div class="flex items-center justify-center w-full">
                    <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-200 dark:border-slate-700 border-dashed rounded-xl cursor-pointer bg-slate-50/50 dark:bg-slate-700/10 hover:bg-slate-100/50 dark:hover:bg-slate-700/20 transition-all">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-8 h-8 text-slate-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-semibold">Klik untuk mengunggah file</p>
                            <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">PDF, JPG, atau PNG (Maks. 2MB)</p>
                        </div>
                        <input type="file" name="file_ijazah" class="hidden">
                    </label>
                </div>
                @error('file_ijazah') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Upload File SKP (Opsional, PDF/JPG/PNG max 2MB)</label>
                
                @if($pegawai->file_skp)
                    <div class="mb-3">
                        <a href="{{ asset('storage/' . $pegawai->file_skp) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 bg-indigo-50 dark:bg-indigo-500/10 rounded-lg hover:bg-indigo-100 dark:hover:bg-indigo-500/20 transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Lihat Dokumen Saat Ini
                        </a>
                    </div>
                @endif

                <div class="flex items-center justify-center w-full">
                    <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-200 dark:border-slate-700 border-dashed rounded-xl cursor-pointer bg-slate-50/50 dark:bg-slate-700/10 hover:bg-slate-100/50 dark:hover:bg-slate-700/20 transition-all">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-8 h-8 text-slate-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-semibold">Klik untuk mengunggah file SKP</p>
                            <p class="text-[10px] text-slate-450 dark:text-slate-500 mt-0.5">PDF, JPG, atau PNG (Maks. 2MB)</p>
                        </div>
                        <input type="file" name="file_skp" class="hidden" accept=".pdf,.jpg,.jpeg,.png">
                    </label>
                </div>
                @error('file_skp') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            @if($pegawai->observasi)
            <hr class="border-slate-100 dark:border-slate-700/50">
            <h3 class="font-bold text-slate-800 dark:text-white text-base">Nilai Observasi Subjektif (Dari Kasi)</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Nilai ini diberikan oleh Kasi penilai dan tidak dapat diubah oleh Anda.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-4">
                <div class="bg-indigo-50/50 dark:bg-indigo-500/5 border border-indigo-100 dark:border-indigo-500/10 rounded-xl p-4">
                    <div class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Skor Inisiatif</div>
                    <div class="text-2xl font-black text-indigo-600 dark:text-indigo-400">{{ $pegawai->observasi->nilai_inisiatif }} <span class="text-sm font-medium text-slate-500">/ 5</span></div>
                </div>
                <div class="bg-indigo-50/50 dark:bg-indigo-500/5 border border-indigo-100 dark:border-indigo-500/10 rounded-xl p-4">
                    <div class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Skor Kerjasama</div>
                    <div class="text-2xl font-black text-indigo-600 dark:text-indigo-400">{{ $pegawai->observasi->nilai_kerjasama }} <span class="text-sm font-medium text-slate-500">/ 5</span></div>
                </div>
            </div>
            @endif

            <div class="pt-4">
                <button type="submit" class="w-full inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-xl shadow-md shadow-indigo-100 dark:shadow-none hover:shadow-lg transition duration-200 cursor-pointer">
                    Simpan Data & Ajukan Validasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jenjangSelect = document.getElementById('jenjang_pendidikan');
        const jurusanSelect = document.getElementById('jurusan');
        const jurusanMapping = @json(config('jurusan.levels'));
        const oldJurusan = "{{ old('jurusan', $pegawai->jurusan) }}";

        function updateJurusan() {
            const selectedJenjang = jenjangSelect.value;
            jurusanSelect.innerHTML = '';

            if (!selectedJenjang) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = '-- Pilih Jurusan (Pilih Pendidikan Terlebih Dahulu) --';
                opt.className = 'dark:bg-slate-800';
                jurusanSelect.appendChild(opt);
                return;
            }

            const optDefault = document.createElement('option');
            optDefault.value = '';
            optDefault.textContent = '-- Pilih Jurusan --';
            optDefault.className = 'dark:bg-slate-800';
            jurusanSelect.appendChild(optDefault);

            const listJurusan = jurusanMapping[selectedJenjang] || [];
            listJurusan.forEach(function(j) {
                const opt = document.createElement('option');
                opt.value = j;
                opt.textContent = j;
                opt.className = 'dark:bg-slate-800';
                if (oldJurusan === j) {
                    opt.selected = true;
                }
                jurusanSelect.appendChild(opt);
            });

            // Add "Lainnya" option
            const optLainnya = document.createElement('option');
            optLainnya.value = 'Lainnya';
            optLainnya.textContent = 'Lainnya (Umum)';
            optLainnya.className = 'dark:bg-slate-800';
            if (oldJurusan === 'Lainnya') {
                optLainnya.selected = true;
            }
            jurusanSelect.appendChild(optLainnya);
        }

        jenjangSelect.addEventListener('change', updateJurusan);

        // Run initial update on load
        if (jenjangSelect.value) {
            updateJurusan();
        }

        const formProfil = document.getElementById('form-profil');
        const statusValidasi = '{{ $pegawai->status_validasi }}';

        if (formProfil) {
            formProfil.addEventListener('submit', function(e) {
                if (statusValidasi === 'approved') {
                    e.preventDefault();
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Peringatan',
                            text: 'Profil Anda saat ini sudah divalidasi (Approved). Jika Anda menyimpan perubahan, status profil Anda akan kembali menjadi "Menunggu Validasi" dan Anda tidak bisa melamar bursa jabatan hingga divalidasi ulang oleh Admin.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Ya, Simpan Perubahan',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                formProfil.submit();
                            }
                        });
                    } else {
                        if (confirm('Profil Anda saat ini sudah divalidasi (Approved). Jika Anda menyimpan perubahan, status profil Anda akan kembali menjadi "Menunggu Validasi" dan Anda tidak bisa melamar bursa jabatan hingga divalidasi ulang oleh Admin.\n\nLanjutkan?')) {
                            formProfil.submit();
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
