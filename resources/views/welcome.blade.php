<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Rotasi - Kejaksaan Negeri Banjarmasin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            gold: '#FFD662',
                            blue: '#00539C',
                            darkbg: '#030712',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            overflow-x: hidden;
        }

        /* Ambient Aurora Glows */
        .aurora-glow-1 {
            position: fixed;
            top: -10%;
            right: -10%;
            width: 45vw;
            height: 45vw;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(99, 102, 241, 0) 70%);
            filter: blur(100px);
            pointer-events: none;
            z-index: -10;
        }
        
        .aurora-glow-2 {
            position: fixed;
            bottom: -10%;
            left: -10%;
            width: 40vw;
            height: 40vw;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.12) 0%, rgba(16, 185, 129, 0) 70%);
            filter: blur(100px);
            pointer-events: none;
            z-index: -10;
        }

        /* Floating Parallax Mockup Animations */
        @keyframes float-slow {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(1deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        @keyframes float-medium {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-18px) rotate(-1.5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        .animate-float-1 {
            animation: float-slow 7s ease-in-out infinite;
        }

        .animate-float-2 {
            animation: float-medium 8s ease-in-out infinite;
            animation-delay: 1.5s;
        }

        /* Hero Text Entry Animation */
        @keyframes text-reveal {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .reveal-1 { animation: text-reveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .reveal-2 { animation: text-reveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.15s forwards; opacity: 0; }
        .reveal-3 { animation: text-reveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards; opacity: 0; }
        .reveal-4 { animation: text-reveal 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.45s forwards; opacity: 0; }

        /* Custom SweetAlert2 Modern Theme */
        .swal2-container {
            backdrop-filter: blur(8px) !important;
            -webkit-backdrop-filter: blur(8px) !important;
            background-color: rgba(15, 23, 42, 0.3) !important;
        }

        .swal2-popup {
            font-family: 'Outfit', sans-serif !important;
            border-radius: 1.5rem !important;
            padding: 2.25rem 1.75rem !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15) !important;
            background: #ffffff !important;
            border: 1px solid rgba(226, 232, 240, 0.8) !important;
        }

        /* Glass Floating Navbar */
        .glass-header {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(226, 232, 240, 0.9);
        }
    </style>
</head>
<body id="top" class="text-slate-800 min-h-screen flex flex-col relative">

    <!-- Ambient glows -->
    <div class="aurora-glow-1"></div>
    <div class="aurora-glow-2"></div>

    <!-- Floating Navigation Bar -->
    <div class="fixed w-full z-50 top-0 pt-5 px-6 sm:px-10 lg:px-16">
        <header class="max-w-7xl mx-auto rounded-full h-[76px] flex items-center justify-between px-8 glass-header shadow-[0_10px_35px_rgba(0,0,0,0.05)]">
            <!-- Logo & Brand -->
            <a href="/" class="flex items-center gap-3 group transition-transform duration-350 active:scale-95 shrink-0">
                <div class="w-10 h-10 bg-white/80 rounded-xl shadow-sm flex items-center justify-center p-1.5 border border-slate-100 group-hover:scale-105 transition-transform duration-300">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo Kejaksaan RI" class="w-full h-full object-contain">
                </div>
                <div class="flex flex-col">
                    <span class="font-display font-bold text-sm tracking-tight text-slate-800 leading-none">Kejaksaan Negeri</span>
                    <span class="text-[10px] text-emerald-600 font-bold mt-0.5 tracking-wider uppercase">Banjarmasin</span>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8 font-semibold text-sm">
                <a href="#top" class="text-indigo-650 hover:text-indigo-700 transition-colors">Beranda</a>
                <a href="#cara-kerja" class="text-slate-500 hover:text-slate-800 transition-colors">Cara Kerja</a>
                <a href="#hasil-rotasi" class="text-slate-500 hover:text-slate-800 transition-colors">Hasil Rotasi</a>
            </nav>

            <!-- Actions -->
            <div class="flex items-center gap-3 shrink-0">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 justify-center px-6 py-2.5 text-xs font-bold rounded-full text-white bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-150 transition-all hover:-translate-y-0.5 active:translate-y-0">
                        <span>Dashboard</span>
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-4 py-2.5 text-xs font-bold rounded-full text-slate-600 hover:text-slate-900 transition-colors">
                        Daftar Akun
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 justify-center px-6 py-2.5 text-xs font-bold rounded-full text-white bg-slate-900 hover:bg-slate-800 shadow-sm transition-all hover:-translate-y-0.5 active:translate-y-0">
                        <span>Masuk Sistem</span>
                    </a>
                @endauth
            </div>
        </header>
    </div>

    <!-- Main Container (With generous side paddings) -->
    <div class="max-w-7xl mx-auto px-6 sm:px-10 lg:px-16 w-full flex-grow">
        
        <!-- Hero Section -->
        <section class="min-h-[85vh] flex items-center justify-center pt-32 pb-16">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center w-full">
                
                <!-- Hero Left: Text & CTA -->
                <div class="lg:col-span-7 text-center lg:text-left flex flex-col justify-center">
                    <div class="reveal-1 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 font-bold text-xs mb-6 mx-auto lg:mx-0 shadow-sm w-fit">
                        <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span>
                        Sistem Pendukung Keputusan Jabatan
                    </div>
                    
                    <h1 class="reveal-2 text-[2.5rem] sm:text-5xl md:text-6xl font-display font-extrabold text-slate-900 tracking-tight leading-[1.1] mb-6">
                        Rotasi Jabatan Pegawai <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-purple-600 to-emerald-500">Lebih Objektif & Transparan</span>
                    </h1>
                    
                    <p class="reveal-3 text-base sm:text-lg text-slate-600 mb-8 max-w-xl mx-auto lg:mx-0 leading-relaxed font-normal">
                        Menggunakan metode algoritma <strong class="text-slate-800">Profile Matching</strong> untuk menyeimbangkan kompetensi nyata pegawai dengan profil target jabatan demi produktivitas organisasi.
                    </p>

                    <div class="reveal-4 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                        <a href="{{ route('login') }}" class="w-full sm:w-auto px-7 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-2xl shadow-lg shadow-indigo-200 transition-all transform hover:scale-102 active:scale-98 flex items-center justify-center gap-2">
                            Masuk Portal Sistem
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="{{ route('register') }}" class="w-full sm:w-auto px-7 py-4 bg-white border border-slate-200 text-slate-700 hover:text-indigo-600 font-bold rounded-2xl hover:bg-slate-50 transition-all flex items-center justify-center gap-2 shadow-sm transform hover:scale-102 active:scale-98">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m2 4.5L12 12m0 0l-1.5-1.5M12 12l1.5-1.5M12 12l-1.5 1.5M12 12V4" />
                            </svg>
                            Registrasi Pegawai Baru
                        </a>
                    </div>
                </div>
                
                <!-- Hero Right: Floating Interface Parallax -->
                <div class="lg:col-span-5 relative w-full h-[400px] flex items-center justify-center lg:justify-end mt-12 lg:mt-0">
                    
                    <!-- Floating Card 1: Candidate Score -->
                    <div class="absolute left-4 top-4 z-20 animate-float-1">
                        <div class="bg-gradient-to-br from-indigo-650 to-indigo-700 text-white rounded-3xl p-5 shadow-2xl w-60 border border-indigo-400/20">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-white/20 backdrop-blur rounded-xl flex items-center justify-center text-white shrink-0">
                                    🏆
                                </div>
                                <div class="text-left">
                                    <div class="font-bold text-xs">Peringkat #1 Penugasan</div>
                                    <div class="text-[9px] text-indigo-150 mt-0.5 font-medium">Staf Intelijen</div>
                                </div>
                            </div>
                            <div class="mt-4 flex items-baseline gap-2">
                                <span class="text-3xl font-black font-display text-white">4.78</span>
                                <span class="text-[10px] text-indigo-200">Kesesuaian Target</span>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Card 2: GAP analysis diagram mockup -->
                    <div class="absolute right-4 bottom-8 z-10 animate-float-2">
                        <div class="bg-white rounded-3xl p-5 shadow-2xl border border-slate-100 w-56 flex flex-col">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Metode Profile Matching</span>
                            <span class="font-bold text-slate-800 text-xs mt-1 mb-4">Pemetaan Selisih GAP</span>
                            
                            <div class="space-y-2.5">
                                <div>
                                    <div class="flex justify-between text-[9px] font-bold mb-1 text-slate-600">
                                        <span>Core Factors (60%)</span>
                                        <span>Selisih 0</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-2">
                                        <div class="bg-emerald-500 h-2 rounded-full" style="width: 85%"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between text-[9px] font-bold mb-1 text-slate-600">
                                        <span>Secondary (40%)</span>
                                        <span>Selisih -1</span>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-2">
                                        <div class="bg-indigo-500 h-2 rounded-full" style="width: 65%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Background Graphic (Sleek Circle) -->
                    <div class="absolute w-72 h-72 bg-gradient-to-tr from-indigo-100 to-emerald-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 -z-10"></div>
                    
                    <!-- Mockup App Frame/Screen (Premium Glassmorphism Backdrop) -->
                    <div class="w-[380px] h-[320px] bg-white/40 backdrop-blur-2xl border border-white/60 rounded-[2.5rem] shadow-xl p-6 hidden sm:block relative overflow-hidden">
                        <div class="flex items-center gap-1.5 mb-6">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                        </div>
                        <div class="space-y-4">
                            <div class="h-8 bg-white/70 rounded-xl border border-slate-100"></div>
                            <div class="h-32 bg-white/70 rounded-2xl border border-slate-100 p-4 flex flex-col justify-between">
                                <div class="space-y-2">
                                    <div class="h-3 w-1/3 bg-slate-200 rounded-full"></div>
                                    <div class="h-2 w-2/3 bg-slate-100 rounded-full"></div>
                                </div>
                                <div class="flex gap-2">
                                    <div class="h-6 w-12 bg-indigo-50 rounded-lg"></div>
                                    <div class="h-6 w-16 bg-slate-50 rounded-lg"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Cara Kerja Section -->
        <section id="cara-kerja" class="py-24 border-t border-slate-100">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl sm:text-4xl font-display font-extrabold text-slate-900 tracking-tight mb-4">
                    Bagaimana Sistem Ini Bekerja?
                </h2>
                <p class="text-slate-600 text-sm sm:text-base">
                    Prosedur analisis obyektif dalam penempatan pegawai sesuai alur keputusan organisasi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Langkah 1 -->
                <div class="bg-white p-6 rounded-3xl border border-slate-150 shadow-[0_4px_20px_rgba(0,0,0,0.02)] transition hover:shadow-md hover:border-indigo-100">
                    <div class="w-12 h-12 bg-indigo-50 rounded-2xl text-indigo-600 flex items-center justify-center font-bold text-lg mb-5">1</div>
                    <h3 class="font-bold text-slate-800 mb-2">Registrasi & Profiling</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Pegawai mendaftar dan melengkapi berkas biodata, kepangkatan, dan riwayat kedinasan di portal.</p>
                </div>
                <!-- Langkah 2 -->
                <div class="bg-white p-6 rounded-3xl border border-slate-150 shadow-[0_4px_20px_rgba(0,0,0,0.02)] transition hover:shadow-md hover:border-indigo-100">
                    <div class="w-12 h-12 bg-indigo-50 rounded-2xl text-indigo-600 flex items-center justify-center font-bold text-lg mb-5">2</div>
                    <h3 class="font-bold text-slate-800 mb-2">Penilaian Objektif & Subjektif</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Penyusunan berkas Arsip (Kinerja/SKP, Disiplin) dan Observasi (Kerjasama, Inisiatif) oleh Kasi.</p>
                </div>
                <!-- Langkah 3 -->
                <div class="bg-white p-6 rounded-3xl border border-slate-150 shadow-[0_4px_20px_rgba(0,0,0,0.02)] transition hover:shadow-md hover:border-indigo-100">
                    <div class="w-12 h-12 bg-indigo-50 rounded-2xl text-indigo-600 flex items-center justify-center font-bold text-lg mb-5">3</div>
                    <h3 class="font-bold text-slate-800 mb-2">Profile Matching</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Sistem membandingkan nilai pegawai dengan profil jabatan sasaran untuk menghasilkan bobot GAP.</p>
                </div>
                <!-- Langkah 4 -->
                <div class="bg-white p-6 rounded-3xl border border-slate-150 shadow-[0_4px_20px_rgba(0,0,0,0.02)] transition hover:shadow-md hover:border-indigo-100">
                    <div class="w-12 h-12 bg-indigo-50 rounded-2xl text-indigo-600 flex items-center justify-center font-bold text-lg mb-5">4</div>
                    <h3 class="font-bold text-slate-800 mb-2">Validasi & SPT Resmi</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">Pimpinan menyetujui hasil rotasi, lalu Surat Perintah Tugas (SPT) resmi dapat diterbitkan.</p>
                </div>
            </div>
        </section>

        <!-- Pengumuman Hasil Rotasi Section (Dynamic/Eloquent) -->
        <section id="hasil-rotasi" class="py-24 border-t border-slate-100">
            @php
                $latestEventId = \App\Models\HasilRotasi::whereIn('status_validasi', ['Disetujui', 'Dieksekusi'])
                    ->orderBy('id', 'desc')
                    ->value('id_event');

                $latestEventName = null;
                $announcements = collect();
                if ($latestEventId) {
                    $eventObj = \App\Models\EventPenugasan::find($latestEventId);
                    if($eventObj) {
                        $latestEventName = $eventObj->judul_event;
                    }

                    $announcements = \App\Models\HasilRotasi::with(['pegawai', 'jabatan'])
                        ->where('id_event', $latestEventId)
                        ->whereIn('status_validasi', ['Disetujui', 'Dieksekusi'])
                        ->orderBy('nilai_total', 'desc')
                        ->get()
                        ->groupBy('id_jabatan_tujuan');
                }
            @endphp

            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl sm:text-4xl font-display font-extrabold text-slate-900 tracking-tight mb-4">
                    Pengumuman Hasil Rotasi
                </h2>
                @if($latestEventName)
                    <p class="text-slate-600 text-sm sm:text-base">
                        Keputusan Penugasan Jabatan Baru yang Telah Divalidasi Pimpinan (Event: <strong class="text-indigo-600">{{ $latestEventName }}</strong>).
                    </p>
                @else
                    <p class="text-slate-600 text-sm sm:text-base">
                        Belum ada keputusan penugasan yang divalidasi oleh pimpinan pada event saat ini.
                    </p>
                @endif
            </div>

            @if($announcements->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($announcements as $jabatanId => $kandidats)
                        @php
                            $targetJabatan = $kandidats->first()->jabatan->nama_jabatan ?? 'Jabatan';
                        @endphp
                        <div class="bg-white rounded-3xl border border-slate-100 p-6 shadow-[0_4px_30px_rgba(0,0,0,0.015)]">
                            <h3 class="font-bold text-slate-800 text-base mb-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                                <span>🎯 Posisi: {{ $targetJabatan }}</span>
                                <span class="text-[10px] bg-emerald-50 text-emerald-700 font-bold px-2 py-0.5 rounded-full">Ditetapkan</span>
                            </h3>
                            <div class="space-y-3">
                                @foreach($kandidats as $idx => $k)
                                    <div class="flex items-center justify-between p-3 rounded-2xl hover:bg-slate-50 transition">
                                        <div class="flex items-center gap-3">
                                            <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center font-bold text-[10px]">
                                                {{ $idx + 1 }}
                                            </span>
                                            <div>
                                                <p class="text-xs font-bold text-slate-800">{{ $k->user->nama ?? 'Pegawai' }}</p>
                                                <p class="text-[9px] text-slate-450 mt-0.5">NIP: {{ $k->user->nip ?? '-' }}</p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-xs font-black text-indigo-650">{{ number_format($k->nilai_total, 3) }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="max-w-md mx-auto text-center py-12 bg-white rounded-3xl border border-slate-150 p-8 shadow-sm">
                    <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">📢</div>
                    <h3 class="font-bold text-slate-700 mb-1">Pengumuman Belum Tersedia</h3>
                    <p class="text-xs text-slate-500">Hasil perhitungan rotasi jabatan baru akan ditampilkan di sini setelah mendapatkan otorisasi resmi dari Pimpinan Kejaksaan.</p>
                </div>
            @endif
        </section>

    </div>

    <!-- Footer -->
    <footer class="border-t border-slate-100 bg-white/50 backdrop-blur mt-12 py-8">
        <div class="max-w-7xl mx-auto px-6 sm:px-10 lg:px-16 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400 font-medium">
            <p>&copy; 2026 Kejaksaan Negeri Banjarmasin. All rights reserved.</p>
            <p>Sistem Pendukung Keputusan Rotasi v1.0.0</p>
        </div>
    </footer>

    <!-- SweetAlert2 for Notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonText: 'Tutup'
            });
        });
    </script>
    @endif

</body>
</html>
