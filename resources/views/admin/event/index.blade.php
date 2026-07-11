@extends('layouts.app')

@section('title', 'Manajemen Event Penugasan')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-3xl font-extrabold text-slate-800 dark:text-white transition-colors duration-300">Manajemen Event Penugasan BKO</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-2 transition-colors duration-300">Buat dan kelola event penugasan personil ke seksi/bidang yang membutuhkan.</p>
    </div>
    <div>
        <a href="{{ route('event.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl transition-all font-bold text-sm shadow-md hover:shadow-lg active:scale-95">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Buat Event Baru
        </a>
    </div>
</div>

@if(session('success'))
    <div class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-900/50 rounded-2xl text-emerald-800 dark:text-emerald-300 text-sm font-semibold flex items-center gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-6 p-4 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900/50 rounded-2xl text-red-800 dark:text-red-300 text-sm font-semibold flex items-center gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
        </svg>
        {{ session('error') }}
    </div>
@endif

<div class="bg-white dark:bg-slate-800/80 rounded-[2rem] border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden transition-all duration-300">
    <div class="p-6 border-b border-slate-100 dark:border-slate-700/50 flex justify-between items-center">
        <h3 class="font-bold text-lg text-slate-800 dark:text-white">Daftar Event Rekrutmen BKO</h3>
        <span class="text-xs text-slate-500 dark:text-slate-400 font-semibold">{{ $events->count() }} Event</span>
    </div>

    @if($events->isEmpty())
        <div class="p-12 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-slate-300 dark:text-slate-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <h4 class="text-base font-bold text-slate-700 dark:text-slate-300 mb-1">Belum Ada Event</h4>
            <p class="text-xs text-slate-500 dark:text-slate-400">Silakan buat event baru untuk memulai perekrutan internal BKO.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-700/30">
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider w-16">No</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Judul Event</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Seberan Bidang</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center">Kuota</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Batas Waktu</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center">Fase Status</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    @foreach($events as $key => $p)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition">
                            <td class="py-4 px-6 text-sm text-slate-600 dark:text-slate-400 font-semibold">{{ $key + 1 }}</td>
                            <td class="py-4 px-6">
                                <span class="font-bold text-slate-800 dark:text-white block text-sm">{{ $p->judul_event }}</span>
                                <span class="text-xs text-slate-500 dark:text-slate-400 line-clamp-1 mt-1">{{ $p->deskripsi }}</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                                {{ $p->jabatan->nama_jabatan ?? 'Semua Bidang' }}
                            </td>
                            <td class="py-4 px-6 text-center text-sm font-bold text-slate-800 dark:text-slate-200">
                                <span class="bg-indigo-50 dark:bg-indigo-950/40 text-indigo-700 dark:text-indigo-300 px-2.5 py-1 rounded-xl">
                                    {{ $p->kuota }} Orang
                                </span>
                            </td>
                            <td class="py-4 px-6 text-xs font-semibold text-slate-600 dark:text-slate-300">
                                <span class="block">Mulai: {{ $p->tgl_mulai->format('d M Y') }}</span>
                                <span class="block text-slate-500 dark:text-slate-400 mt-1">Selesai: {{ $p->tgl_akhir->format('d M Y') }}</span>
                            </td>
                            <td class="py-4 px-6 text-center">
                                @php
                                    $badges = [
                                        'Draft' => 'bg-slate-100 text-slate-600 dark:bg-slate-700/50 dark:text-slate-300',
                                        'Pendaftaran' => 'bg-cyan-50 text-cyan-700 dark:bg-cyan-950/30 dark:text-cyan-400',
                                        'Perhitungan' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/30 dark:text-amber-400',
                                        'Validasi' => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/30 dark:text-indigo-400',
                                        'Selesai' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400'
                                    ];
                                    $badgeClass = $badges[$p->status] ?? 'bg-slate-100 text-slate-700';
                                @endphp
                                <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-extrabold tracking-wider {{ $badgeClass }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Edit Button -->
                                    <a href="{{ route('event.edit', $p->id) }}" class="p-2 text-amber-600 hover:bg-amber-50 dark:hover:bg-amber-950/20 rounded-xl transition" title="Edit Event">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    <!-- Status / Fase Controller Dropdown -->
                                    <div class="relative dropdown-container">
                                        <button onclick="toggleDropdown(this)" class="px-3 py-1.5 bg-slate-100 dark:bg-slate-700 hover:bg-indigo-50 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 rounded-xl font-bold text-xs flex items-center gap-1.5 transition">
                                            Ubah Fase
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                        <div class="dropdown-menu-list hidden absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-2xl shadow-xl z-30 overflow-hidden">
                                            <form action="{{ route('event.status', $p->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" name="status" value="Draft" class="w-full text-left px-4 py-2 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700/50">Set Draft</button>
                                                <button type="submit" name="status" value="Pendaftaran" class="w-full text-left px-4 py-2 text-xs font-bold text-cyan-600 dark:text-cyan-400 hover:bg-cyan-50 dark:hover:bg-cyan-950/20">Buka Pendaftaran</button>
                                                <button type="submit" name="status" value="Perhitungan" class="w-full text-left px-4 py-2 text-xs font-bold text-amber-600 dark:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-950/20">Hitung SPK</button>
                                                <button type="submit" name="status" value="Validasi" class="w-full text-left px-4 py-2 text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:bg-indigo-50 dark:hover:bg-indigo-950/20">Validasi Pimpinan</button>
                                                <button type="submit" name="status" value="Selesai" class="w-full text-left px-4 py-2 text-xs font-bold text-emerald-600 dark:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-950/20">Selesai (Tutup)</button>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Delete Button (Only for Draft and Selesai) -->
                                    @if(in_array($p->status, ['Draft', 'Selesai']))
                                        <form action="{{ route('event.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus event penugasan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-red-600 hover:bg-red-50 dark:hover:bg-red-950/20 rounded-xl transition" title="Hapus Event">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function toggleDropdown(button) {
        // Close other dropdowns
        document.querySelectorAll('.dropdown-menu-list').forEach(menu => {
            if (menu !== button.nextElementSibling) {
                menu.classList.add('hidden');
            }
        });
        
        // Toggle current
        button.nextElementSibling.classList.toggle('hidden');
    }

    // Close dropdown on click outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.dropdown-container')) {
            document.querySelectorAll('.dropdown-menu-list').forEach(menu => {
                menu.classList.add('hidden');
            });
        }
    });
</script>
@endpush
