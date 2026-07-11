@extends('layouts.app')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-slate-800 dark:text-white transition-colors duration-300">Edit Data Pegawai</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-1 transition-colors duration-300">Ubah data profil pegawai yang sudah ada.</p>
    </div>
    <a href="{{ route('pegawai.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 rounded-xl transition-colors font-semibold flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali
    </a>
</div>

<div class="bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700/50 shadow-sm p-8 rounded-3xl max-w-xl transition-colors duration-300">
    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- NIP Input -->
        <div>
            <label class="block mb-2 text-sm font-bold text-slate-700 dark:text-slate-300" for="nip">NIP (Nomor Induk Pegawai)</label>
            <input type="text" id="nip" name="nip" value="{{ old('nip', $pegawai->nip) }}"
                class="w-full border @error('nip') border-red-500 focus:ring-red-500 @else border-slate-300 dark:border-slate-600 focus:ring-indigo-500 @enderror bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:border-transparent transition-all shadow-sm"
                placeholder="Contoh: 19800101XXXXXXXXXX" required>
            @error('nip')
                <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nama Input -->
        <div>
            <label class="block mb-2 text-sm font-bold text-slate-700 dark:text-slate-300" for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $pegawai->nama) }}"
                class="w-full border @error('nama') border-red-500 focus:ring-red-500 @else border-slate-300 dark:border-slate-600 focus:ring-indigo-500 @enderror bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:border-transparent transition-all shadow-sm"
                placeholder="Masukkan nama lengkap beserta gelar..." required>
            @error('nama')
                <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Pangkat Input -->
            <div>
                <label class="block mb-2 text-sm font-bold text-slate-700 dark:text-slate-300" for="pangkat">Pangkat</label>
                <select id="pangkat" name="pangkat"
                    class="w-full border @error('pangkat') border-red-500 focus:ring-red-500 @else border-slate-300 dark:border-slate-600 focus:ring-indigo-500 @enderror bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:border-transparent transition-all shadow-sm" required>
                    <option value="">-- Pilih Pangkat --</option>
                    <optgroup label="Golongan I (Juru)">
                        <option value="Juru Muda" {{ old('pangkat', $pegawai->pangkat) == 'Juru Muda' ? 'selected' : '' }}>Juru Muda (I/a)</option>
                        <option value="Juru Muda Tingkat I" {{ old('pangkat', $pegawai->pangkat) == 'Juru Muda Tingkat I' ? 'selected' : '' }}>Juru Muda Tingkat I (I/b)</option>
                        <option value="Juru" {{ old('pangkat', $pegawai->pangkat) == 'Juru' ? 'selected' : '' }}>Juru (I/c)</option>
                        <option value="Juru Tingkat I" {{ old('pangkat', $pegawai->pangkat) == 'Juru Tingkat I' ? 'selected' : '' }}>Juru Tingkat I (I/d)</option>
                    </optgroup>
                    <optgroup label="Golongan II (Pengatur)">
                        <option value="Pengatur Muda" {{ old('pangkat', $pegawai->pangkat) == 'Pengatur Muda' ? 'selected' : '' }}>Pengatur Muda (II/a)</option>
                        <option value="Pengatur Muda Tingkat I" {{ old('pangkat', $pegawai->pangkat) == 'Pengatur Muda Tingkat I' ? 'selected' : '' }}>Pengatur Muda Tingkat I (II/b)</option>
                        <option value="Pengatur" {{ old('pangkat', $pegawai->pangkat) == 'Pengatur' ? 'selected' : '' }}>Pengatur (II/c)</option>
                        <option value="Pengatur Tingkat I" {{ old('pangkat', $pegawai->pangkat) == 'Pengatur Tingkat I' ? 'selected' : '' }}>Pengatur Tingkat I (II/d)</option>
                    </optgroup>
                    <optgroup label="Golongan III (Penata)">
                        <option value="Penata Muda" {{ old('pangkat', $pegawai->pangkat) == 'Penata Muda' ? 'selected' : '' }}>Penata Muda (III/a)</option>
                        <option value="Penata Muda Tingkat I" {{ old('pangkat', $pegawai->pangkat) == 'Penata Muda Tingkat I' ? 'selected' : '' }}>Penata Muda Tingkat I (III/b)</option>
                        <option value="Penata" {{ old('pangkat', $pegawai->pangkat) == 'Penata' ? 'selected' : '' }}>Penata (III/c)</option>
                        <option value="Penata Tingkat I" {{ old('pangkat', $pegawai->pangkat) == 'Penata Tingkat I' ? 'selected' : '' }}>Penata Tingkat I (III/d)</option>
                    </optgroup>
                    <optgroup label="Golongan IV (Pembina)">
                        <option value="Pembina" {{ old('pangkat', $pegawai->pangkat) == 'Pembina' ? 'selected' : '' }}>Pembina (IV/a)</option>
                        <option value="Pembina Tingkat I" {{ old('pangkat', $pegawai->pangkat) == 'Pembina Tingkat I' ? 'selected' : '' }}>Pembina Tingkat I (IV/b)</option>
                        <option value="Pembina Utama Muda" {{ old('pangkat', $pegawai->pangkat) == 'Pembina Utama Muda' ? 'selected' : '' }}>Pembina Utama Muda (IV/c)</option>
                        <option value="Pembina Utama Madya" {{ old('pangkat', $pegawai->pangkat) == 'Pembina Utama Madya' ? 'selected' : '' }}>Pembina Utama Madya (IV/d)</option>
                        <option value="Pembina Utama" {{ old('pangkat', $pegawai->pangkat) == 'Pembina Utama' ? 'selected' : '' }}>Pembina Utama (IV/e)</option>
                    </optgroup>
                </select>
                @error('pangkat')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Golongan Input -->
            <div>
                <label class="block mb-2 text-sm font-bold text-slate-700 dark:text-slate-300" for="golongan">Golongan / Ruang</label>
                <select id="golongan" name="golongan"
                    class="w-full border @error('golongan') border-red-500 focus:ring-red-500 @else border-slate-300 dark:border-slate-600 focus:ring-indigo-500 @enderror bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:border-transparent transition-all shadow-sm" required>
                    <option value="">-- Pilih Golongan --</option>
                    <option value="I/a" {{ old('golongan', $pegawai->golongan) == 'I/a' ? 'selected' : '' }}>I/a</option>
                    <option value="I/b" {{ old('golongan', $pegawai->golongan) == 'I/b' ? 'selected' : '' }}>I/b</option>
                    <option value="I/c" {{ old('golongan', $pegawai->golongan) == 'I/c' ? 'selected' : '' }}>I/c</option>
                    <option value="I/d" {{ old('golongan', $pegawai->golongan) == 'I/d' ? 'selected' : '' }}>I/d</option>
                    <option value="II/a" {{ old('golongan', $pegawai->golongan) == 'II/a' ? 'selected' : '' }}>II/a</option>
                    <option value="II/b" {{ old('golongan', $pegawai->golongan) == 'II/b' ? 'selected' : '' }}>II/b</option>
                    <option value="II/c" {{ old('golongan', $pegawai->golongan) == 'II/c' ? 'selected' : '' }}>II/c</option>
                    <option value="II/d" {{ old('golongan', $pegawai->golongan) == 'II/d' ? 'selected' : '' }}>II/d</option>
                    <option value="III/a" {{ old('golongan', $pegawai->golongan) == 'III/a' ? 'selected' : '' }}>III/a</option>
                    <option value="III/b" {{ old('golongan', $pegawai->golongan) == 'III/b' ? 'selected' : '' }}>III/b</option>
                    <option value="III/c" {{ old('golongan', $pegawai->golongan) == 'III/c' ? 'selected' : '' }}>III/c</option>
                    <option value="III/d" {{ old('golongan', $pegawai->golongan) == 'III/d' ? 'selected' : '' }}>III/d</option>
                    <option value="IV/a" {{ old('golongan', $pegawai->golongan) == 'IV/a' ? 'selected' : '' }}>IV/a</option>
                    <option value="IV/b" {{ old('golongan', $pegawai->golongan) == 'IV/b' ? 'selected' : '' }}>IV/b</option>
                    <option value="IV/c" {{ old('golongan', $pegawai->golongan) == 'IV/c' ? 'selected' : '' }}>IV/c</option>
                    <option value="IV/d" {{ old('golongan', $pegawai->golongan) == 'IV/d' ? 'selected' : '' }}>IV/d</option>
                    <option value="IV/e" {{ old('golongan', $pegawai->golongan) == 'IV/e' ? 'selected' : '' }}>IV/e</option>
                </select>
                @error('golongan')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Jabatan Select -->
        <div>
            <label class="block mb-2 text-sm font-bold text-slate-700 dark:text-slate-300" for="id_jabatan">Jabatan Saat Ini</label>
            <select id="id_jabatan" name="id_jabatan"
                class="w-full border @error('id_jabatan') border-red-500 focus:ring-red-500 @else border-slate-300 dark:border-slate-600 focus:ring-indigo-500 @enderror bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:border-transparent transition-all shadow-sm" required>
                <option value="">-- Pilih Jabatan --</option>
                @foreach($jabatans as $j)
                    <option value="{{ $j->id }}" {{ old('id_jabatan', $pegawai->id_jabatan) == $j->id ? 'selected' : '' }}>{{ $j->nama_jabatan }}</option>
                @endforeach
            </select>
            @error('id_jabatan')
                <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- TMT Jabatan Input -->
            <div>
                <label class="block mb-2 text-sm font-bold text-slate-700 dark:text-slate-300" for="tmt_jabatan">TMT Jabatan (Tanggal Mulai Menjabat)</label>
                <input type="date" id="tmt_jabatan" name="tmt_jabatan" value="{{ old('tmt_jabatan', optional($pegawai->tmt_jabatan)->format('Y-m-d')) }}"
                    class="w-full border @error('tmt_jabatan') border-red-500 focus:ring-red-500 @else border-slate-300 dark:border-slate-600 focus:ring-indigo-500 @enderror bg-white dark:bg-slate-700 text-slate-800 dark:text-white px-4 py-2.5 rounded-xl focus:outline-none focus:ring-2 focus:border-transparent transition-all shadow-sm" required>
                @error('tmt_jabatan')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Hukuman Disiplin Input -->
            <div>
                <label class="block mb-2 text-sm font-bold text-slate-700 dark:text-slate-300" for="hukuman_disiplin">Status Hukuman Disiplin</label>
                <div class="flex items-center gap-4 h-[42px]">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="hukuman_disiplin" value="1" {{ old('hukuman_disiplin', $pegawai->hukuman_disiplin ? '1' : '0') == '1' ? 'checked' : '' }}
                            class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <span class="text-sm text-slate-700 dark:text-slate-300">Ya (Sedang Dihukum)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="hukuman_disiplin" value="0" {{ old('hukuman_disiplin', $pegawai->hukuman_disiplin ? '1' : '0') == '0' ? 'checked' : '' }}
                            class="w-4 h-4 text-indigo-600 bg-gray-100 border-gray-300 focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <span class="text-sm text-slate-700 dark:text-slate-300">Tidak</span>
                    </label>
                </div>
                @error('hukuman_disiplin')
                    <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3 mt-8 pt-4 border-t border-slate-100 dark:border-slate-700/50">
            <a href="{{ route('pegawai.index') }}"
                class="px-5 py-2.5 text-slate-600 bg-slate-100 hover:bg-slate-200 dark:text-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 rounded-xl font-semibold transition-colors">Batal</a>
            <button type="submit"
                class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-200 dark:shadow-indigo-900/20">Update Pegawai</button>
        </div>
    </form>
</div>
@endsection
