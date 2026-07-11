<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pegawai - SPK Rotasi Jabatan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 min-h-screen py-12 px-4 sm:px-6 lg:px-8 transition-colors duration-300">

    <div class="max-w-2xl mx-auto">
        <!-- Logo & Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white dark:bg-slate-800 rounded-2xl shadow-md p-3 mb-4 border border-slate-100 dark:border-slate-700/50">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Kejari" class="w-full h-full object-contain">
            </div>
            <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Pendaftaran Akun Pegawai</h2>
            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                Silakan lengkapi formulir pendaftaran di bawah ini untuk mengajukan akun pegawai baru.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 p-4 rounded-2xl flex items-start gap-3 animate-in">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <div class="text-sm text-rose-800 dark:text-rose-450 font-medium">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="space-y-8 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/50 shadow-sm rounded-[2rem] p-8 sm:p-10 transition-colors duration-300">
            @csrf

            <!-- SECTION 1: Kredensial Akun -->
            <div>
                <div class="flex items-center gap-2 mb-5 pb-2 border-b border-slate-100 dark:border-slate-700/50">
                    <div class="w-8 h-8 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-650 dark:text-indigo-400 rounded-lg flex items-center justify-center text-sm font-bold">1</div>
                    <h3 class="text-base font-bold text-slate-800 dark:text-white">Kredensial Akun Login</h3>
                </div>
                
                <div class="grid grid-cols-1 gap-5">
                    <!-- NIP otomatis menjadi Username -->

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Password <span class="text-rose-500">*</span></label>
                            <input type="password" name="password" id="password" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all text-sm" placeholder="Minimal 6 karakter" required>
                        </div>
                        
                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Konfirmasi Password <span class="text-rose-500">*</span></label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all text-sm" placeholder="Ulangi password" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: Data Diri & Kepegawaian -->
            <div>
                <div class="flex items-center gap-2 mb-5 pb-2 border-b border-slate-100 dark:border-slate-700/50">
                    <div class="w-8 h-8 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-650 dark:text-indigo-400 rounded-lg flex items-center justify-center text-sm font-bold">2</div>
                    <h3 class="text-base font-bold text-slate-800 dark:text-white">Data Diri & Kepegawaian</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- NIP -->
                    <div>
                        <label for="nip" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">NIP Pegawai <span class="text-rose-500">*</span></label>
                        <input type="text" name="nip" id="nip" value="{{ old('nip') }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all text-sm" placeholder="Masukkan NIP Anda" required>
                    </div>

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="nama" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all text-sm" placeholder="Nama Lengkap dengan Gelar" required>
                    </div>

                    <!-- Pangkat -->
                    <div>
                        <label for="pangkat" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Pangkat <span class="text-rose-500">*</span></label>
                        <select name="pangkat" id="pangkat" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all text-sm" required>
                            <option value="" class="dark:bg-slate-800">-- Pilih Pangkat --</option>
                            <optgroup label="Golongan I (Juru)" class="dark:bg-slate-800 text-slate-500">
                                <option value="Juru Muda" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Juru Muda' ? 'selected' : '' }}>Juru Muda (I/a)</option>
                                <option value="Juru Muda Tingkat I" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Juru Muda Tingkat I' ? 'selected' : '' }}>Juru Muda Tingkat I (I/b)</option>
                                <option value="Juru" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Juru' ? 'selected' : '' }}>Juru (I/c)</option>
                                <option value="Juru Tingkat I" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Juru Tingkat I' ? 'selected' : '' }}>Juru Tingkat I (I/d)</option>
                            </optgroup>
                            <optgroup label="Golongan II (Pengatur)" class="dark:bg-slate-800 text-slate-500">
                                <option value="Pengatur Muda" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Pengatur Muda' ? 'selected' : '' }}>Pengatur Muda (II/a)</option>
                                <option value="Pengatur Muda Tingkat I" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Pengatur Muda Tingkat I' ? 'selected' : '' }}>Pengatur Muda Tingkat I (II/b)</option>
                                <option value="Pengatur" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Pengatur' ? 'selected' : '' }}>Pengatur (II/c)</option>
                                <option value="Pengatur Tingkat I" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Pengatur Tingkat I' ? 'selected' : '' }}>Pengatur Tingkat I (II/d)</option>
                            </optgroup>
                            <optgroup label="Golongan III (Penata)" class="dark:bg-slate-800 text-slate-500">
                                <option value="Penata Muda" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Penata Muda' ? 'selected' : '' }}>Penata Muda (III/a)</option>
                                <option value="Penata Muda Tingkat I" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Penata Muda Tingkat I' ? 'selected' : '' }}>Penata Muda Tingkat I (III/b)</option>
                                <option value="Penata" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Penata' ? 'selected' : '' }}>Penata (III/c)</option>
                                <option value="Penata Tingkat I" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Penata Tingkat I' ? 'selected' : '' }}>Penata Tingkat I (III/d)</option>
                            </optgroup>
                            <optgroup label="Golongan IV (Pembina)" class="dark:bg-slate-800 text-slate-500">
                                <option value="Pembina" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Pembina' ? 'selected' : '' }}>Pembina (IV/a)</option>
                                <option value="Pembina Tingkat I" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Pembina Tingkat I' ? 'selected' : '' }}>Pembina Tingkat I (IV/b)</option>
                                <option value="Pembina Utama Muda" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Pembina Utama Muda' ? 'selected' : '' }}>Pembina Utama Muda (IV/c)</option>
                                <option value="Pembina Utama Madya" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Pembina Utama Madya' ? 'selected' : '' }}>Pembina Utama Madya (IV/d)</option>
                                <option value="Pembina Utama" class="dark:bg-slate-800 text-slate-800 dark:text-slate-200" {{ old('pangkat') == 'Pembina Utama' ? 'selected' : '' }}>Pembina Utama (IV/e)</option>
                            </optgroup>
                        </select>
                    </div>

                    <!-- Golongan -->
                    <div>
                        <label for="golongan" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Golongan <span class="text-rose-500">*</span></label>
                        <select name="golongan" id="golongan" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all text-sm" required>
                            <option value="" class="dark:bg-slate-800">-- Pilih Golongan --</option>
                            <option value="I/a" class="dark:bg-slate-800" {{ old('golongan') == 'I/a' ? 'selected' : '' }}>I/a</option>
                            <option value="I/b" class="dark:bg-slate-800" {{ old('golongan') == 'I/b' ? 'selected' : '' }}>I/b</option>
                            <option value="I/c" class="dark:bg-slate-800" {{ old('golongan') == 'I/c' ? 'selected' : '' }}>I/c</option>
                            <option value="I/d" class="dark:bg-slate-800" {{ old('golongan') == 'I/d' ? 'selected' : '' }}>I/d</option>
                            <option value="II/a" class="dark:bg-slate-800" {{ old('golongan') == 'II/a' ? 'selected' : '' }}>II/a</option>
                            <option value="II/b" class="dark:bg-slate-800" {{ old('golongan') == 'II/b' ? 'selected' : '' }}>II/b</option>
                            <option value="II/c" class="dark:bg-slate-800" {{ old('golongan') == 'II/c' ? 'selected' : '' }}>II/c</option>
                            <option value="II/d" class="dark:bg-slate-800" {{ old('golongan') == 'II/d' ? 'selected' : '' }}>II/d</option>
                            <option value="III/a" class="dark:bg-slate-800" {{ old('golongan') == 'III/a' ? 'selected' : '' }}>III/a</option>
                            <option value="III/b" class="dark:bg-slate-800" {{ old('golongan') == 'III/b' ? 'selected' : '' }}>III/b</option>
                            <option value="III/c" class="dark:bg-slate-800" {{ old('golongan') == 'III/c' ? 'selected' : '' }}>III/c</option>
                            <option value="III/d" class="dark:bg-slate-800" {{ old('golongan') == 'III/d' ? 'selected' : '' }}>III/d</option>
                            <option value="IV/a" class="dark:bg-slate-800" {{ old('golongan') == 'IV/a' ? 'selected' : '' }}>IV/a</option>
                            <option value="IV/b" class="dark:bg-slate-800" {{ old('golongan') == 'IV/b' ? 'selected' : '' }}>IV/b</option>
                            <option value="IV/c" class="dark:bg-slate-800" {{ old('golongan') == 'IV/c' ? 'selected' : '' }}>IV/c</option>
                            <option value="IV/d" class="dark:bg-slate-800" {{ old('golongan') == 'IV/d' ? 'selected' : '' }}>IV/d</option>
                            <option value="IV/e" class="dark:bg-slate-800" {{ old('golongan') == 'IV/e' ? 'selected' : '' }}>IV/e</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- SECTION 3: Kompetensi & Pendukung SPK -->
            <div>
                <div class="flex items-center gap-2 mb-5 pb-2 border-b border-slate-100 dark:border-slate-700/50">
                    <div class="w-8 h-8 bg-indigo-50 dark:bg-indigo-500/10 text-indigo-650 dark:text-indigo-400 rounded-lg flex items-center justify-center text-sm font-bold">3</div>
                    <h3 class="text-base font-bold text-slate-800 dark:text-white">Kompetensi & Pendukung SPK</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Pendidikan -->
                    <div>
                        <label for="jenjang_pendidikan" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Pendidikan Terakhir <span class="text-rose-500">*</span></label>
                        <select name="jenjang_pendidikan" id="jenjang_pendidikan" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all text-sm" required>
                            <option value="" class="dark:bg-slate-800">-- Pilih --</option>
                            <option value="SMA/SMK" class="dark:bg-slate-800" {{ old('jenjang_pendidikan') == 'SMA/SMK' ? 'selected' : '' }}>SMA / SMK</option>
                            <option value="D3" class="dark:bg-slate-800" {{ old('jenjang_pendidikan') == 'D3' ? 'selected' : '' }}>D3 (Diploma)</option>
                            <option value="S1" class="dark:bg-slate-800" {{ old('jenjang_pendidikan') == 'S1' ? 'selected' : '' }}>S1 (Sarjana)</option>
                            <option value="S2" class="dark:bg-slate-800" {{ old('jenjang_pendidikan') == 'S2' ? 'selected' : '' }}>S2 (Magister)</option>
                            <option value="S3" class="dark:bg-slate-800" {{ old('jenjang_pendidikan') == 'S3' ? 'selected' : '' }}>S3 (Doktor)</option>
                        </select>
                    </div>

                    <!-- Jurusan -->
                    <div>
                        <label for="jurusan" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Jurusan Pendidikan <span class="text-rose-500">*</span></label>
                        <select name="jurusan" id="jurusan" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all text-sm" required>
                            <option value="" class="dark:bg-slate-800">-- Pilih Jurusan (Pilih Pendidikan Terlebih Dahulu) --</option>
                        </select>
                    </div>

                    <!-- Masa Kerja -->
                    <div>
                        <label for="masa_kerja_bulan" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Masa Kerja (Bulan) <span class="text-rose-500">*</span></label>
                        <input type="number" name="masa_kerja_bulan" id="masa_kerja_bulan" min="0" value="{{ old('masa_kerja_bulan') }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all text-sm" placeholder="Total masa kerja dalam bulan" required>
                    </div>

                    <!-- Skor SKP Terakhir -->
                    <div>
                        <label for="skor_skp_terakhir" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Skor SKP Terakhir <span class="text-rose-500">*</span></label>
                        <input type="number" step="0.01" name="skor_skp_terakhir" id="skor_skp_terakhir" min="0" max="100" value="{{ old('skor_skp_terakhir') }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all text-sm" placeholder="Misal: 90.50" required>
                    </div>

                    <!-- Riwayat Diklat -->
                    <div class="md:col-span-2">
                        <label for="riwayat_diklat" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Riwayat Diklat (Opsional)</label>
                        <textarea name="riwayat_diklat" id="riwayat_diklat" rows="3" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all text-sm placeholder:text-slate-400" placeholder="Tuliskan riwayat diklat yang pernah diikuti jika ada">{{ old('riwayat_diklat') }}</textarea>
                    </div>

                    <!-- Riwayat Pekerjaan/Jabatan Sebelumnya -->
                    <div class="md:col-span-2">
                        <label for="riwayat_pekerjaan" class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Riwayat Pekerjaan/Jabatan (Opsional)</label>
                        <textarea name="riwayat_pekerjaan" id="riwayat_pekerjaan" rows="3" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:focus:ring-indigo-600 focus:border-transparent transition-all text-sm placeholder:text-slate-400" placeholder="Tuliskan riwayat jabatan/pekerjaan Anda sebelum menduduki jabatan saat ini">{{ old('riwayat_pekerjaan') }}</textarea>
                    </div>

                    <!-- Upload Ijazah -->
                    <div>
                        <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Upload File Ijazah (Max 2MB) <span class="text-rose-500">*</span></label>
                        <input type="file" name="file_ijazah" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none text-sm cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 dark:file:bg-indigo-500/10 file:text-indigo-700 dark:file:text-indigo-400 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-500/20" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>

                    <!-- Upload SKP -->
                    <div>
                        <label class="block text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-2">Upload File SKP (Max 2MB) <span class="text-rose-500">*</span></label>
                        <input type="file" name="file_skp" class="w-full px-4 py-2 bg-slate-50 dark:bg-slate-700/30 border border-slate-200 dark:border-slate-700/80 rounded-xl text-slate-800 dark:text-white focus:outline-none text-sm cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 dark:file:bg-indigo-500/10 file:text-indigo-700 dark:file:text-indigo-400 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-500/20" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6">
                <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-md shadow-indigo-100 dark:shadow-none text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all cursor-pointer">
                    Daftar & Ajukan Akun
                </button>
            </div>
        </form>
        
        <p class="mt-6 text-center text-sm text-slate-650 dark:text-slate-400">
            Sudah memiliki akun? <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-500 transition-colors">Masuk di sini</a>
        </p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const jenjangSelect = document.getElementById('jenjang_pendidikan');
            const jurusanSelect = document.getElementById('jurusan');
            const jurusanMapping = @json(config('jurusan.levels'));
            const oldJurusan = "{{ old('jurusan') }}";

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

            // Run initial update on load (for old input values)
            if (jenjangSelect.value) {
                updateJurusan();
            }
        });
    </script>
</body>
</html>
