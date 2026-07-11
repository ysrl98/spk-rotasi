@extends('layouts.app')

@section('title', 'Edit Event Penugasan')

@section('content')
<div class="mb-8 flex items-center justify-between">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-800 dark:text-white transition-colors duration-300">Edit Event Penugasan</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-2 transition-colors duration-300">Perbarui detail kuota, jurusan, deskripsi, atau tanggal tenggat event.</p>
    </div>
    <a href="{{ route('event.index') }}" class="px-5 py-2.5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 rounded-2xl hover:bg-slate-50 dark:hover:bg-slate-700 transition font-semibold text-sm flex items-center gap-2 shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Kembali
    </a>
</div>

<div class="bg-white dark:bg-slate-800/80 rounded-[2rem] border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden transition-all duration-300">
    <div class="p-6 border-b border-slate-100 dark:border-slate-700/50">
        <h3 class="font-bold text-lg text-slate-800 dark:text-white">Form Edit Event Penugasan BKO</h3>
    </div>
    
    <div class="p-8">
        <form action="{{ route('event.update', $event->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">Judul Event</label>
                <input type="text" name="judul_event" class="w-full bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('judul_event') border-red-500 @enderror" required value="{{ old('judul_event', $event->judul_event) }}">
                @error('judul_event') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">Jabatan/Bidang yang Dibutuhkan</label>
                    <select name="id_jabatan" class="w-full bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('id_jabatan') border-red-500 @enderror" required>
                        <option value="">-- Pilih Jabatan --</option>
                        @foreach($jabatans as $jabatan)
                            <option value="{{ $jabatan->id }}" {{ (old('id_jabatan', $event->id_jabatan) == $jabatan->id) ? 'selected' : '' }}>{{ $jabatan->nama_jabatan }}</option>
                        @endforeach
                    </select>
                    @error('id_jabatan') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>
                
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">Kuota (Jumlah Kebutuhan)</label>
                    <input type="number" name="kuota" class="w-full bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('kuota') border-red-500 @enderror" min="1" required value="{{ old('kuota', $event->kuota) }}">
                    @error('kuota') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">Kebutuhan Jurusan (Diutamakan)</label>
                <select name="kebutuhan_jurusan" class="w-full bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('kebutuhan_jurusan') border-red-500 @enderror">
                    <option value="Lainnya" {{ old('kebutuhan_jurusan', $event->kebutuhan_jurusan) == 'Lainnya' ? 'selected' : '' }}>Tidak Spesifik (Bebas / Semua Jurusan)</option>
                    @foreach(config('jurusan.list') as $j)
                        <option value="{{ $j }}" {{ old('kebutuhan_jurusan', $event->kebutuhan_jurusan) == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-400 font-semibold mt-1">Akan memberi poin tambahan pada nilai kriteria pendidikan bagi kandidat dengan jurusan ini.</p>
                @error('kebutuhan_jurusan') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
            </div>
            
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">Deskripsi Tambahan</label>
                <textarea name="deskripsi" class="w-full bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('deskripsi') border-red-500 @enderror" rows="3" placeholder="Informasi tambahan mengenai event atau tugas">{{ old('deskripsi', $event->deskripsi) }}</textarea>
                @error('deskripsi') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">Tanggal Mulai Pendaftaran</label>
                    <input type="date" name="tgl_mulai" class="w-full bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('tgl_mulai') border-red-500 @enderror" required value="{{ old('tgl_mulai', $event->tgl_mulai->format('Y-m-d')) }}">
                    @error('tgl_mulai') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>
                
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700 dark:text-slate-300">Batas Akhir Pendaftaran</label>
                    <input type="date" name="tgl_akhir" class="w-full bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 py-3 text-sm text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('tgl_akhir') border-red-500 @enderror" required value="{{ old('tgl_akhir', $event->tgl_akhir->format('Y-m-d')) }}">
                    @error('tgl_akhir') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold text-sm shadow-md hover:shadow-lg transition active:scale-95">
                    Simpan Perubahan
                </button>
                <a href="{{ route('event.index') }}" class="px-6 py-3 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-2xl font-bold text-sm transition active:scale-95">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
