@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-800 dark:text-white transition-colors duration-300">Bursa Penugasan Internal</h1>
    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Berikut adalah daftar event penugasan yang tersedia saat ini. Anda dapat mengajukan diri (Self-Nomination) untuk event penugasan yang Anda minati.</p>
</div>

@if(session('success'))
    <div class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-800 dark:text-emerald-400 flex items-center gap-3 animate-in">
        <svg class="w-5 h-5 shrink-0 text-emerald-650" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-medium text-sm text-slate-700 dark:text-slate-350">{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="mb-6 p-4 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/20 text-rose-800 dark:text-rose-400 flex items-center gap-3 animate-in">
        <svg class="w-5 h-5 shrink-0 text-rose-650" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <span class="font-medium text-sm text-slate-700 dark:text-slate-350">{{ session('error') }}</span>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($events as $event)
        <div class="bg-white dark:bg-slate-800/80 backdrop-blur-xl rounded-2xl border border-slate-100 dark:border-slate-700/50 shadow-sm overflow-hidden flex flex-col hover:shadow-md hover:scale-[1.01] transition duration-300">
            <div class="p-6 flex-1 flex flex-col">
                <!-- Icon and Tag -->
                <div class="flex items-center justify-between mb-4">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-750 dark:bg-indigo-500/10 dark:text-indigo-400">
                        Penugasan BKO
                    </span>
                    <div class="w-10 h-10 rounded-xl bg-slate-50 dark:bg-slate-700/50 flex items-center justify-center text-slate-400 dark:text-slate-500 border border-slate-100 dark:border-slate-700">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>

                <!-- Job Title -->
                <h2 class="font-bold text-slate-850 dark:text-white text-lg tracking-tight mb-2">{{ $event->judul_event }}</h2>
                <p class="text-sm font-medium text-slate-600 dark:text-slate-300 mb-4">{{ $event->jabatan->nama_jabatan ?? 'Semua' }}</p>

                <!-- Job Details -->
                <div class="space-y-2.5 mb-6 text-sm text-slate-500 dark:text-slate-400">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <span>Kuota: <strong class="text-slate-700 dark:text-slate-200">{{ $event->kuota }} Orang</strong></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <span>Kebutuhan Jurusan: <strong class="text-slate-700 dark:text-slate-200">{{ $event->kebutuhan_jurusan }}</strong></span>
                    </div>
                    @if($event->deskripsi)
                    <div class="mt-2 text-xs italic">
                        "{{ \Illuminate\Support\Str::limit($event->deskripsi, 80) }}"
                    </div>
                    @endif
                </div>

                <!-- Action Button -->
                <div class="mt-auto pt-4 border-t border-slate-100 dark:border-slate-700/50">
                    @if(in_array($event->id, $appliedEvents))
                        <button class="w-full inline-flex items-center justify-center gap-2 bg-slate-100 dark:bg-slate-700 text-slate-400 dark:text-slate-500 font-semibold py-3 px-4 rounded-xl cursor-not-allowed text-sm" disabled>
                            <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Sudah Mendaftar
                        </button>
                    @else
                        <button type="button" onclick="openApplyModal('{{ $event->id }}', '{{ addslashes($event->judul_event) }}')" class="w-full inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-xl shadow-md shadow-indigo-100 dark:shadow-none hover:shadow-lg transition duration-200 cursor-pointer text-sm">
                            Ajukan Penugasan (Apply)
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="md:col-span-2 lg:col-span-3">
            <div class="flex flex-col items-center justify-center p-12 bg-white dark:bg-slate-800/80 border border-slate-100 dark:border-slate-700/50 rounded-2xl text-center shadow-sm">
                <div class="w-16 h-16 rounded-full bg-slate-50 dark:bg-slate-700 flex items-center justify-center text-slate-400 dark:text-slate-500 mb-4 border border-slate-100 dark:border-slate-600">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">Tidak Ada Event Penugasan</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-2 max-w-md">Saat ini tidak ada event penugasan internal (BKO) yang sedang dibuka atau aktif.</p>
            </div>
        </div>
    @endforelse
</div>

<!-- Apply Modal -->
<div id="applyModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/50 backdrop-blur-sm transition-opacity opacity-0 duration-300">
    <div class="bg-white dark:bg-slate-800 rounded-2xl w-full max-w-md mx-4 overflow-hidden shadow-2xl transform scale-95 transition-transform duration-300" id="applyModalContent">
        <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
            <h3 class="text-lg font-bold text-slate-800 dark:text-white" id="modalTitle">Form Pengajuan</h3>
            <button type="button" onclick="closeApplyModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <form action="{{ route('bursa-jabatan.apply') }}" method="POST">
            @csrf
            <div class="p-6">
                <input type="hidden" name="id_event" id="modal_id_event" value="">
                
                <label for="alasan_peminatan" class="block text-sm font-bold text-slate-700 dark:text-slate-300 mb-2">Alasan Peminatan (Essay Singkat) <span class="text-rose-500">*</span></label>
                <p class="text-xs text-slate-500 dark:text-slate-400 mb-3">Tuliskan alasan mengapa Anda berminat dan merasa cocok untuk ditempatkan pada penugasan ini. (Hal ini akan menjadi bahan pertimbangan Atasan).</p>
                <textarea name="alasan_peminatan" id="alasan_peminatan" rows="4" class="w-full px-4 py-3 bg-slate-50 dark:bg-slate-700/50 border border-slate-200 dark:border-slate-600 rounded-xl text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-colors text-sm" placeholder="Contoh: Saya memiliki pengalaman dalam bidang ini dan siap berkontribusi..." required></textarea>
            </div>
            <div class="px-6 py-4 bg-slate-50 dark:bg-slate-700/20 border-t border-slate-100 dark:border-slate-700 flex justify-end gap-3">
                <button type="button" onclick="closeApplyModal()" class="px-4 py-2 bg-white dark:bg-slate-700 border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 rounded-xl font-medium text-sm hover:bg-slate-50 transition-colors">Batal</button>
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-medium text-sm shadow-md transition-colors">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openApplyModal(eventId, eventName) {
        document.getElementById('modal_id_event').value = eventId;
        document.getElementById('modalTitle').innerText = 'Pengajuan: ' + eventName;
        document.getElementById('alasan_peminatan').value = '';
        
        const modal = document.getElementById('applyModal');
        const modalContent = document.getElementById('applyModalContent');
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // Trigger reflow
        void modal.offsetWidth;
        
        modal.classList.remove('opacity-0');
        modalContent.classList.remove('scale-95');
    }

    function closeApplyModal() {
        const modal = document.getElementById('applyModal');
        const modalContent = document.getElementById('applyModalContent');
        
        modal.classList.add('opacity-0');
        modalContent.classList.add('scale-95');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }
</script>
@endpush
@endsection
