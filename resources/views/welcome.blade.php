<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->full_name ?? 'Ismail' }} | Portofolio D-III Teknik Informatika Politeknik Negeri Pontianak</title>
    <meta name="description" content="Portofolio resmi {{ $profile->full_name ?? 'Ismail' }} - Lulusan D-III Teknik Informatika Politeknik Negeri Pontianak (IPK 3,73), Web Developer (Laravel, PHP, MySQL, Python) & Data Specialist.">
    <meta name="keywords" content="Ismail, Portofolio, Teknik Informatika, Politeknik Negeri Pontianak, POLNEP, Web Developer, Laravel, PHP, MySQL, Python, IKMADIKSI">

    <!-- Open Graph Meta -->
    <meta property="og:title" content="{{ $profile->full_name ?? 'Ismail' }} | Portofolio D-III Teknik Informatika Politeknik Negeri Pontianak">
    <meta property="og:description" content="Portofolio resmi {{ $profile->full_name ?? 'Ismail' }} - Web Developer & Lulusan D-III Teknik Informatika Politeknik Negeri Pontianak.">
    <meta property="og:type" content="website">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Tailwind CSS CDN as reliable base + Modern Styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        dark: {
                            950: '#07090E',
                            900: '#0B0F17',
                            850: '#101622',
                            800: '#151D2C',
                            700: '#1E293B',
                            600: '#334155',
                        },
                        primary: {
                            50: '#EEF2FF',
                            100: '#E0E7FF',
                            400: '#818CF8',
                            500: '#6366F1',
                            600: '#4F46E5',
                        },
                        accent: {
                            cyan: '#06B6D4',
                            emerald: '#10B981',
                            amber: '#F59E0B',
                            purple: '#A855F7',
                        }
                    },
                    animation: {
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 3s ease-in-out infinite alternate',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        glow: {
                            '0%': { opacity: '0.4', filter: 'blur(30px)' },
                            '100%': { opacity: '0.8', filter: 'blur(50px)' },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #07090E;
            color: #E2E8F0;
            overflow-x: hidden;
        }

        /* Glassmorphism effects */
        .glass-card {
            background: rgba(16, 22, 34, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
        }

        .glass-card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card-hover:hover {
            transform: translateY(-4px);
            background: rgba(21, 29, 44, 0.85);
            border-color: rgba(99, 102, 241, 0.35);
            box-shadow: 0 25px 50px -12px rgba(99, 102, 241, 0.15);
        }

        .glass-nav {
            background: rgba(11, 15, 23, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #6366F1 0%, #A855F7 50%, #06B6D4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gradient-text-amber {
            background: linear-gradient(135deg, #F59E0B 0%, #EF4444 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Ambient Glow Spheres */
        .glow-orb-1 {
            position: absolute;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, rgba(99, 102, 241, 0) 70%);
            filter: blur(60px);
            pointer-events: none;
            z-index: 0;
        }

        .glow-orb-2 {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.2) 0%, rgba(6, 182, 212, 0) 70%);
            filter: blur(60px);
            pointer-events: none;
            z-index: 0;
        }

        /* Grid Background Pattern */
        .grid-bg {
            background-image: radial-gradient(rgba(255, 255, 255, 0.07) 1px, transparent 1px);
            background-size: 32px 32px;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #07090E;
        }
        ::-webkit-scrollbar-thumb {
            background: #1E293B;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #4F46E5;
        }
    </style>
</head>
<body class="bg-dark-950 text-slate-200 antialiased selection:bg-primary-500 selection:text-white relative min-h-screen">

    <!-- Grid Background Layer -->
    <div class="fixed inset-0 grid-bg pointer-events-none z-0 opacity-40"></div>

    <!-- Ambient Glowing Lights -->
    <div class="glow-orb-1 top-10 left-1/4 animate-glow"></div>
    <div class="glow-orb-2 top-96 right-10 animate-glow" style="animation-delay: 2s;"></div>
    <div class="glow-orb-1 bottom-40 left-10 animate-glow" style="animation-delay: 4s;"></div>

    <!-- Navigation Bar -->
    <header class="fixed top-0 left-0 right-0 z-50 glass-nav transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand / Logo -->
            <a href="#hero" class="flex items-center gap-3.5 group">
                <div class="relative w-11 h-11 rounded-xl p-0.5 bg-gradient-to-tr from-primary-600 via-accent-purple to-accent-cyan shadow-lg shadow-primary-600/25 group-hover:shadow-primary-600/40 transition-all duration-300">
                    <img 
                        src="{{ asset($profile->avatar_path ?? 'images/profile_ismail.jpg') }}?v={{ @filemtime(public_path($profile->avatar_path ?? 'images/profile_ismail.jpg')) ?: time() }}" 
                        alt="{{ $profile->full_name ?? 'Ismail' }}" 
                        class="w-full h-full object-cover object-top rounded-[10px]"
                        onerror="this.src='https://ui-avatars.com/api/?name=Ismail&background=0D8ABC&color=fff'"
                    >
                    <span class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-emerald-500 border-2 border-dark-900 rounded-full"></span>
                </div>
                <div>
                    <div class="font-bold text-lg tracking-tight text-white flex items-center gap-2">
                        {{ $profile->full_name ?? 'Ismail' }}
                        <span class="text-[11px] font-mono px-2 py-0.5 rounded-full bg-primary-500/15 text-primary-400 border border-primary-500/30">POLNEP</span>
                    </div>
                    <p class="text-xs text-slate-400 hidden sm:block">D-III Teknik Informatika</p>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <nav class="hidden md:flex items-center gap-1.5 p-1 rounded-full bg-dark-900/80 border border-white/5 shadow-inner">
                <a href="#tentang" class="px-4 py-2 text-sm text-slate-300 hover:text-white rounded-full hover:bg-white/5 transition-all">Tentang</a>
                <a href="#keahlian" class="px-4 py-2 text-sm text-slate-300 hover:text-white rounded-full hover:bg-white/5 transition-all">Keahlian</a>
                <a href="#proyek" class="px-4 py-2 text-sm text-slate-300 hover:text-white rounded-full hover:bg-white/5 transition-all">Proyek</a>
                <a href="#pengalaman" class="px-4 py-2 text-sm text-slate-300 hover:text-white rounded-full hover:bg-white/5 transition-all">Pengalaman</a>
                <a href="#pendidikan" class="px-4 py-2 text-sm text-slate-300 hover:text-white rounded-full hover:bg-white/5 transition-all">Pendidikan</a>
                <a href="#kontak" class="px-4 py-2 text-sm text-slate-300 hover:text-white rounded-full hover:bg-white/5 transition-all">Kontak</a>
            </nav>

            <!-- Actions -->
            <div class="flex items-center gap-2.5">
                @if(auth()->check() && auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-amber-300 bg-amber-500/15 hover:bg-amber-500/25 border border-amber-500/30 transition-all">
                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                        <span>Admin: Kelola Foto & Deskripsi</span>
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="p-2 rounded-xl bg-dark-850 hover:bg-red-500/20 text-slate-400 hover:text-red-300 border border-white/10 transition-colors" title="Keluar Mode Admin">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                @endif

                <a 
                    href="#kontak" 
                    class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 shadow-lg shadow-primary-600/30 hover:shadow-primary-600/50 hover:scale-[1.02] active:scale-[0.98] transition-all duration-200"
                >
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Hubungi Saya</span>
                </a>

                <!-- Mobile Menu Button -->
                <button 
                    id="mobileMenuBtn"
                    type="button" 
                    class="md:hidden p-2.5 rounded-xl bg-dark-850 border border-white/10 text-slate-300 hover:text-white hover:bg-dark-800 transition-colors"
                    aria-label="Toggle Menu"
                >
                    <i data-lucide="menu" class="w-6 h-6" id="menuIcon"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Menu Dropdown -->
        <div id="mobileMenu" class="md:hidden hidden px-4 pt-2 pb-6 glass-card border-t border-white/10 space-y-2">
            <a href="#tentang" class="block px-4 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors">Tentang Saya</a>
            <a href="#keahlian" class="block px-4 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors">Keahlian & Teknologi</a>
            <a href="#proyek" class="block px-4 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors">Proyek Pilihan</a>
            <a href="#pengalaman" class="block px-4 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors">Pengalaman & Organisasi</a>
            <a href="#pendidikan" class="block px-4 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors">Pendidikan & Sertifikasi</a>
            <a href="#kontak" class="block px-4 py-2.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/5 transition-colors">Kontak</a>
            <div class="pt-2">
                <a href="#kontak" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl text-sm font-semibold text-white bg-primary-600 hover:bg-primary-500">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Kirim Pesan</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="relative z-10 pt-28 sm:pt-32">

        <!-- Flash Message Alert (if redirected) -->
        @if(session('success_message'))
            <div class="max-w-4xl mx-auto px-4 mb-6">
                <div class="p-4 rounded-2xl bg-emerald-950/80 border border-emerald-500/40 text-emerald-200 flex items-center justify-between shadow-xl shadow-emerald-950/50 backdrop-blur-md">
                    <div class="flex items-center gap-3">
                        <i data-lucide="check-circle-2" class="w-6 h-6 text-emerald-400 shrink-0"></i>
                        <p class="text-sm font-medium">{{ session('success_message') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-200">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
        @endif

        <!-- ============================================== -->
        <!-- 1. HERO SECTION                               -->
        <!-- ============================================== -->
        <section id="hero" class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                
                <!-- Left Column: Presentation & CTA -->
                <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    
                    <!-- Availability & Badge -->
                    <div class="inline-flex flex-wrap items-center justify-center lg:justify-start gap-2.5 p-1.5 pr-4 rounded-full bg-dark-850/90 border border-white/10 shadow-lg backdrop-blur-md">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-xs font-semibold">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            <span>Tersedia untuk Magang & Project</span>
                        </span>
                        <span class="text-xs font-mono text-slate-400 flex items-center gap-1">
                            <i data-lucide="terminal" class="w-3.5 h-3.5 text-primary-400"></i>
                            {{ $profile->hero_badge ?? '3C Teknik Informatika' }}
                        </span>
                    </div>

                    <!-- Main Hero Title -->
                    <div class="space-y-3">
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-tight">
                            Halo, saya <span class="gradient-text">{{ $profile->full_name ?? 'Ismail' }}</span>
                        </h1>
                        <p class="text-xl sm:text-2xl font-semibold text-slate-300">
                            {{ $profile->headline ?? 'Full-Stack Web Developer & Tech Enthusiast' }}
                        </p>
                    </div>

                    <!-- Bio -->
                    <p class="text-base sm:text-lg text-slate-400 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                        {{ $profile->bio ?? 'Saya adalah mahasiswa Teknik Informatika tingkat akhir yang antusias membangun solusi perangkat lunak yang cepat, intuitif, dan berdampak. Berpengalaman dalam pengembangan aplikasi web modern berbasis Laravel, MySQL, RESTful API, dan antarmuka web responsif.' }}
                    </p>

                    <!-- Tech Pill Quick Bar -->
                    <div class="pt-2">
                        <p class="text-xs font-mono uppercase tracking-wider text-slate-500 mb-2">Fokus Keahlian & Teknologi Utama</p>
                        <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2">
                            <span class="px-3 py-1 text-xs font-medium rounded-lg bg-red-500/10 text-red-400 border border-red-500/20 flex items-center gap-1.5">
                                <i data-lucide="layers" class="w-3.5 h-3.5"></i> Laravel & PHP
                            </span>
                            <span class="px-3 py-1 text-xs font-medium rounded-lg bg-cyan-500/10 text-cyan-400 border border-cyan-500/20 flex items-center gap-1.5">
                                <i data-lucide="database" class="w-3.5 h-3.5"></i> MySQL & Data
                            </span>
                            <span class="px-3 py-1 text-xs font-medium rounded-lg bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 flex items-center gap-1.5">
                                <i data-lucide="file-spreadsheet" class="w-3.5 h-3.5"></i> Administrasi & Ms. Office
                            </span>
                            <span class="px-3 py-1 text-xs font-medium rounded-lg bg-purple-500/10 text-purple-400 border border-purple-500/20 flex items-center gap-1.5">
                                <i data-lucide="palette" class="w-3.5 h-3.5"></i> UI/UX (Figma & Canva)
                            </span>
                            <span class="px-3 py-1 text-xs font-medium rounded-lg bg-amber-500/10 text-amber-400 border border-amber-500/20 flex items-center gap-1.5">
                                <i data-lucide="terminal" class="w-3.5 h-3.5"></i> Python & Networking
                            </span>
                        </div>
                    </div>

                    <!-- Call To Actions -->
                    <div class="pt-4 flex flex-wrap items-center justify-center lg:justify-start gap-4">
                        <a 
                            href="#proyek" 
                            class="px-7 py-3.5 rounded-xl font-semibold text-white bg-gradient-to-r from-primary-600 via-indigo-600 to-accent-purple hover:opacity-95 shadow-lg shadow-primary-600/35 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center gap-2.5"
                        >
                            <span>Lihat Portofolio Proyek</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>

                        <a 
                            href="#kontak" 
                            class="px-6 py-3.5 rounded-xl font-semibold text-slate-200 bg-dark-850 hover:bg-dark-800 border border-white/10 hover:border-white/20 transition-all flex items-center gap-2"
                        >
                            <i data-lucide="mail" class="w-4 h-4 text-primary-400"></i>
                            <span>Hubungi Saya</span>
                        </a>

                        @if(!empty($profile->resume_url) && $profile->resume_url !== '#')
                            <a 
                                href="{{ $profile->resume_url }}" 
                                target="_blank"
                                class="px-5 py-3.5 rounded-xl font-medium text-slate-300 hover:text-white bg-dark-900 border border-white/5 hover:border-white/15 transition-all flex items-center gap-2"
                            >
                                <i data-lucide="file-text" class="w-4 h-4 text-slate-400"></i>
                                <span>Unduh CV</span>
                            </a>
                        @endif
                    </div>

                    <!-- Social Media Links -->
                    <div class="pt-3 flex items-center justify-center lg:justify-start gap-3">
                        <span class="text-xs text-slate-500 font-mono">Sosial & Portofolio:</span>
                        @if(!empty($profile->github_url))
                            <a href="{{ $profile->github_url }}" target="_blank" class="p-2 rounded-lg bg-dark-850 hover:bg-dark-800 text-slate-400 hover:text-white transition-colors border border-white/5" title="GitHub">
                                <i data-lucide="github" class="w-4 h-4"></i>
                            </a>
                        @endif
                        @if(!empty($profile->linkedin_url))
                            <a href="{{ $profile->linkedin_url }}" target="_blank" class="p-2 rounded-lg bg-dark-850 hover:bg-dark-800 text-slate-400 hover:text-sky-400 transition-colors border border-white/5" title="LinkedIn">
                                <i data-lucide="linkedin" class="w-4 h-4"></i>
                            </a>
                        @endif
                        @if(!empty($profile->instagram_url))
                            <a href="{{ $profile->instagram_url }}" target="_blank" class="p-2 rounded-lg bg-dark-850 hover:bg-dark-800 text-slate-400 hover:text-pink-400 transition-colors border border-white/5" title="Instagram">
                                <i data-lucide="instagram" class="w-4 h-4"></i>
                            </a>
                        @endif
                        <a href="mailto:{{ $profile->email ?? 'ismail.informatika3c@gmail.com' }}" class="p-2 rounded-lg bg-dark-850 hover:bg-dark-800 text-slate-400 hover:text-primary-400 transition-colors border border-white/5" title="Email">
                            <i data-lucide="at-sign" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>

                <!-- Right Column: Visual Showcase Avatar & Floating Cards -->
                <div class="lg:col-span-5 relative flex justify-center items-center">
                    
                    <!-- Subtle Ambient Glow Behind Photo Card -->
                    <div class="absolute w-80 sm:w-96 h-80 sm:h-96 rounded-3xl bg-gradient-to-tr from-primary-600/20 via-indigo-500/10 to-emerald-500/15 blur-2xl pointer-events-none"></div>

                    <!-- Main Avatar Card (Clean Full-Bleed Frame with Bottom Gradient & Pill like Reference) -->
                    <div class="relative z-10 rounded-[24px] overflow-hidden max-w-[380px] w-full mx-auto shadow-[0_25px_60px_-15px_rgba(0,0,0,0.75)] border border-white/10 bg-[#0B111E] group">
                        
                        <!-- Portrait Image Frame -->
                        <div class="relative aspect-square w-full overflow-hidden bg-[#0B111E]">
                            <img 
                                src="{{ asset($profile->avatar_path ?? 'images/profile_ismail.jpg') }}?v={{ @filemtime(public_path($profile->avatar_path ?? 'images/profile_ismail.jpg')) ?: time() }}" 
                                alt="{{ $profile->full_name ?? 'Ismail' }}" 
                                class="w-full h-full object-cover object-[center_15%] transition-transform duration-700 group-hover:scale-105"
                                onerror="this.src='https://ui-avatars.com/api/?name=Ismail&size=512&background=0B0F17&color=6366F1'"
                            >
                            <!-- Smooth Dark Navy Bottom & Vignette Gradient Overlay matching reference -->
                            <div class="absolute inset-0 bg-gradient-to-t from-[#090E1A] via-[#090E1A]/50 via-35% to-[#090E1A]/15"></div>
                            <div class="absolute inset-x-0 bottom-0 h-36 bg-gradient-to-t from-[#090E1A] via-[#090E1A]/80 to-transparent"></div>

                            @if(auth()->check() && auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}#section-profil" class="absolute top-3 right-3 px-3 py-1.5 rounded-xl bg-dark-950/85 hover:bg-primary-600 text-xs font-semibold text-white border border-white/15 backdrop-blur-md flex items-center gap-1.5 shadow-lg transition-all">
                                    <i data-lucide="camera" class="w-3.5 h-3.5"></i>
                                    <span>Edit / Hapus Foto & Bio</span>
                                </a>
                            @endif
                            
                            <!-- Bottom Pill Bar: Politeknik Negeri Pontianak | 2023-2026 -->
                            <div class="absolute bottom-4 left-4 right-4 px-4 py-2.5 rounded-full bg-[#070B14]/85 backdrop-blur-md border border-white/[0.08] shadow-lg flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-[0_0_8px_#34d399]"></span>
                                    <span class="text-xs sm:text-[13px] font-medium text-slate-200 tracking-wide">
                                        {{ $educations->first()->institution ?? 'Politeknik Negeri Pontianak' }}
                                    </span>
                                </div>
                                <span class="text-xs sm:text-[13px] font-mono font-semibold text-emerald-400">
                                    2023–2026
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Quick Stats Metrics Strip -->
            <div class="mt-16 sm:mt-24 grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <div class="glass-card p-5 sm:p-6 rounded-2xl border-white/5 text-center sm:text-left">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white font-mono gradient-text mb-1">
                        3,73
                    </div>
                    <p class="text-sm font-semibold text-slate-300">IPK D-III Teknik Informatika</p>
                    <p class="text-xs text-slate-400 mt-0.5">Politeknik Negeri Pontianak (Skala 4,00)</p>
                </div>

                <div class="glass-card p-5 sm:p-6 rounded-2xl border-white/5 text-center sm:text-left">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white font-mono text-accent-cyan mb-1">
                        2.000+
                    </div>
                    <p class="text-sm font-semibold text-slate-300">Data Terverifikasi (99% Akurat)</p>
                    <p class="text-xs text-slate-400 mt-0.5">Magang PTPN IV Regional V Pontianak</p>
                </div>

                <div class="glass-card p-5 sm:p-6 rounded-2xl border-white/5 text-center sm:text-left">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white font-mono text-accent-purple mb-1">
                        113
                    </div>
                    <p class="text-sm font-semibold text-slate-300">Anggota & 54 Program Kerja</p>
                    <p class="text-xs text-slate-400 mt-0.5">Ketua Umum IKMADIKSI POLNEP 2025–2026</p>
                </div>

                <div class="glass-card p-5 sm:p-6 rounded-2xl border-white/5 text-center sm:text-left">
                    <div class="text-3xl sm:text-4xl font-extrabold text-white font-mono text-emerald-400 mb-1">
                        BNSP
                    </div>
                    <p class="text-sm font-semibold text-slate-300">Junior Network Administrator</p>
                    <p class="text-xs text-slate-400 mt-0.5">Tersertifikasi Resmi BNSP - KOMDIGI</p>
                </div>
            </div>
        </section>


        <!-- ============================================== -->
        <!-- 2. ABOUT ME SECTION                           -->
        <!-- ============================================== -->
        <section id="tentang" class="py-20 relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="px-3.5 py-1 rounded-full bg-primary-500/10 border border-primary-500/20 text-primary-400 text-xs font-mono font-semibold uppercase tracking-wider">
                    Tentang Saya
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold text-white mt-3 mb-4">
                    Membangun Solusi Digital dengan <span class="gradient-text">Passion & Presisi</span>
                </h2>
                <p class="text-slate-400 text-base sm:text-lg">
                    Dedikasi dalam rekayasa perangkat lunak, eksplorasi teknologi modern, dan pemecahan masalah secara terstruktur.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Story Card -->
                <div class="lg:col-span-7 glass-card p-6 sm:p-8 rounded-3xl flex flex-col justify-between">
                    <div class="space-y-5">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 rounded-xl bg-primary-500/15 text-primary-400">
                                <i data-lucide="user-check" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-white">Profil Profesional</h3>
                                <p class="text-xs text-slate-400 font-mono">D-III Teknik Informatika • Politeknik Negeri Pontianak</p>
                            </div>
                        </div>

                        <p class="text-slate-300 leading-relaxed text-sm sm:text-base">
                            {{ $profile->bio ?? 'Profesional muda lulusan D-III Teknik Informatika Politeknik Negeri Pontianak (IPK 3,73) yang memadukan keahlian pengembangan perangkat lunak, desain kreatif, dan ketelitian administrasi data.' }}
                        </p>

                        <p class="text-slate-400 leading-relaxed text-sm">
                            Portofolio saya mencakup pembangunan aplikasi web <strong>Sistem Monitoring KIP-Kuliah</strong> dengan pelaporan PDF/Excel otomatis, perancangan <strong>UI/UX Aplikasi Mobile PMB (Figma)</strong> dan <strong>Desain Grafis Visual (Canva)</strong>, serta optimalisasi verifikasi ribuan data database dan automasi surat di <strong>PT Perkebunan Nusantara IV Regional V</strong>.
                        </p>

                        <!-- Key Highlights Bullet Points -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                            <div class="flex items-start gap-2.5 p-3 rounded-xl bg-dark-900/60 border border-white/5">
                                <i data-lucide="check" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5"></i>
                                <span class="text-xs text-slate-300">Web Development (Laravel, PHP, MySQL)</span>
                            </div>
                            <div class="flex items-start gap-2.5 p-3 rounded-xl bg-dark-900/60 border border-white/5">
                                <i data-lucide="check" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5"></i>
                                <span class="text-xs text-slate-300">Administrasi Perkantoran, Arsip & Dokumen</span>
                            </div>
                            <div class="flex items-start gap-2.5 p-3 rounded-xl bg-dark-900/60 border border-white/5">
                                <i data-lucide="check" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5"></i>
                                <span class="text-xs text-slate-300">Data Analysis, Excel & Automasi Mail Merge</span>
                            </div>
                            <div class="flex items-start gap-2.5 p-3 rounded-xl bg-dark-900/60 border border-white/5">
                                <i data-lucide="check" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5"></i>
                                <span class="text-xs text-slate-300">UI/UX & Graphic Design (Figma, Canva, CorelDRAW)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Direct Info Bar -->
                    <div class="mt-8 pt-6 border-t border-white/10 grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="text-slate-500 block">Lokasi:</span>
                            <span class="font-semibold text-white">{{ $profile->location ?? 'Pontianak' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Status:</span>
                            <span class="font-semibold text-emerald-400">Siap Bekerja & Berkolaborasi</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Bahasa:</span>
                            <span class="font-semibold text-white">Indonesia (Mahir), English (Menengah)</span>
                        </div>
                    </div>
                </div>

                <!-- Academic & Technical Identity Card -->
                <div class="lg:col-span-5 space-y-6">
                    <!-- Leadership & Campus Card -->
                    <div class="glass-card p-6 sm:p-7 rounded-3xl border-primary-500/20 relative overflow-hidden">
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-primary-600/10 rounded-full blur-2xl pointer-events-none"></div>
                        <div class="flex items-center gap-3.5 mb-4">
                            <div class="p-3 rounded-2xl bg-gradient-to-tr from-primary-600 to-indigo-600 text-white shadow-lg shadow-primary-600/30">
                                <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white">Politeknik Negeri Pontianak</h3>
                                <p class="text-xs text-slate-400">D-III Teknik Informatika (Sep 2023 – Okt 2026)</p>
                            </div>
                        </div>
                        <p class="text-sm text-slate-300 leading-relaxed mb-4">
                            Aktif memimpin organisasi mahasiswa sebagai Ketua Umum IKMADIKSI Politeknik Negeri Pontianak (2025–2026) yang menaungi 113 anggota dengan 54 program kerja, serta Koordinator DP3O (2026–Sekarang).
                        </p>
                        <div class="p-3 rounded-xl bg-dark-900/80 border border-white/10 flex items-center justify-between text-xs">
                            <span class="text-slate-400">Capaian Akademik</span>
                            <span class="font-bold text-emerald-400">IPK 3,73 / 4,00</span>
                        </div>
                    </div>

                    <!-- Soft Skills Card from CV -->
                    <div class="glass-card p-6 sm:p-7 rounded-3xl border-accent-cyan/20">
                        <div class="flex items-center gap-3.5 mb-4">
                            <div class="p-3 rounded-2xl bg-accent-cyan/15 text-accent-cyan">
                                <i data-lucide="zap" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-white">Soft Skills & Etos Kerja</h3>
                                <p class="text-xs text-slate-400">Kepemimpinan, ketelitian, dan orientasi pelayanan</p>
                            </div>
                        </div>
                        <ul class="space-y-2.5 text-xs text-slate-300">
                            <li class="flex items-center gap-2">
                                <i data-lucide="arrow-right-circle" class="w-4 h-4 text-accent-cyan shrink-0"></i>
                                <span><strong>Leadership & Manajemen Tim:</strong> Memimpin ratusan anggota & lintas prodi.</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i data-lucide="arrow-right-circle" class="w-4 h-4 text-accent-cyan shrink-0"></i>
                                <span><strong>Berpikir Analitis & Ketelitian:</strong> Akurasi verifikasi data mencapai 99%.</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i data-lucide="arrow-right-circle" class="w-4 h-4 text-accent-cyan shrink-0"></i>
                                <span><strong>Disiplin & Belajar Cepat:</strong> Adaptif, inisiatif tinggi, dan bertanggung jawab.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>


        <!-- ============================================== -->
        <!-- 3. SKILLS & TECH STACK SECTION                -->
        <!-- ============================================== -->
        <section id="keahlian" class="py-20 relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="px-3.5 py-1 rounded-full bg-accent-cyan/10 border border-accent-cyan/20 text-accent-cyan text-xs font-mono font-semibold uppercase tracking-wider">
                    Tech Stack & Tools
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold text-white mt-3 mb-4">
                    Keahlian Teknis & <span class="gradient-text">Alat Pengembangan</span>
                </h2>
                <p class="text-slate-400 text-base sm:text-lg">
                    Daftar teknologi dan framework yang saya gunakan untuk membangun aplikasi web berskala handal.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Category 1: Web & Software Development -->
                <div class="glass-card glass-card-hover p-6 rounded-3xl flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-indigo-500/15 text-indigo-400 flex items-center justify-center mb-5 border border-indigo-500/30">
                            <i data-lucide="code-2" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">Web & Software Dev</h3>
                        <p class="text-xs text-slate-400 mb-6">Pengembangan aplikasi web modern, pemrograman Python, dan REST API.</p>
                        
                        <div class="space-y-3.5">
                            <div>
                                <div class="flex justify-between text-xs font-medium mb-1">
                                    <span class="text-white">Laravel & PHP (OOP)</span>
                                    <span class="text-indigo-400 font-mono">92%</span>
                                </div>
                                <div class="w-full bg-dark-900 rounded-full h-2 overflow-hidden border border-white/5">
                                    <div class="bg-gradient-to-r from-indigo-500 to-primary-500 h-2 rounded-full" style="width: 92%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs font-medium mb-1">
                                    <span class="text-white">HTML, CSS & JavaScript</span>
                                    <span class="text-indigo-400 font-mono">88%</span>
                                </div>
                                <div class="w-full bg-dark-900 rounded-full h-2 overflow-hidden border border-white/5">
                                    <div class="bg-gradient-to-r from-indigo-500 to-primary-500 h-2 rounded-full" style="width: 88%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs font-medium mb-1">
                                    <span class="text-white">Python & REST API</span>
                                    <span class="text-indigo-400 font-mono">85%</span>
                                </div>
                                <div class="w-full bg-dark-900 rounded-full h-2 overflow-hidden border border-white/5">
                                    <div class="bg-gradient-to-r from-indigo-500 to-primary-500 h-2 rounded-full" style="width: 85%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 pt-4 border-t border-white/5 flex flex-wrap gap-1.5">
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">Laravel</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">PHP</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">Python</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">REST API</span>
                    </div>
                </div>

                <!-- Category 2: Administrasi, Database & Data -->
                <div class="glass-card glass-card-hover p-6 rounded-3xl flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-cyan-500/15 text-cyan-400 flex items-center justify-center mb-5 border border-cyan-500/30">
                            <i data-lucide="database" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">Administrasi & Database</h3>
                        <p class="text-xs text-slate-400 mb-6">Administrasi perkantoran, tata kelola arsip/surat, analisis data Excel, & MySQL.</p>
                        
                        <div class="space-y-3.5">
                            <div>
                                <div class="flex justify-between text-xs font-medium mb-1">
                                    <span class="text-white">Administrasi, Arsip & Surat</span>
                                    <span class="text-cyan-400 font-mono">95%</span>
                                </div>
                                <div class="w-full bg-dark-900 rounded-full h-2 overflow-hidden border border-white/5">
                                    <div class="bg-gradient-to-r from-cyan-500 to-sky-500 h-2 rounded-full" style="width: 95%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs font-medium mb-1">
                                    <span class="text-white">Ms. Office, Excel & Mail Merge</span>
                                    <span class="text-cyan-400 font-mono">95%</span>
                                </div>
                                <div class="w-full bg-dark-900 rounded-full h-2 overflow-hidden border border-white/5">
                                    <div class="bg-gradient-to-r from-cyan-500 to-sky-500 h-2 rounded-full" style="width: 95%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs font-medium mb-1">
                                    <span class="text-white">MySQL & Verifikasi Database</span>
                                    <span class="text-cyan-400 font-mono">92%</span>
                                </div>
                                <div class="w-full bg-dark-900 rounded-full h-2 overflow-hidden border border-white/5">
                                    <div class="bg-gradient-to-r from-cyan-500 to-sky-500 h-2 rounded-full" style="width: 92%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 pt-4 border-t border-white/5 flex flex-wrap gap-1.5">
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">Administrasi</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">Ms. Office</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">MySQL</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">Data Analysis</span>
                    </div>
                </div>

                <!-- Category 3: UI/UX & Graphic Design -->
                <div class="glass-card glass-card-hover p-6 rounded-3xl flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-accent-purple/15 text-accent-purple flex items-center justify-center mb-5 border border-accent-purple/30">
                            <i data-lucide="palette" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">UI/UX & Graphic Design</h3>
                        <p class="text-xs text-slate-400 mb-6">Perancangan antarmuka web multi-peran, desain grafis, dan multimedia.</p>
                        
                        <div class="space-y-3.5">
                            <div>
                                <div class="flex justify-between text-xs font-medium mb-1">
                                    <span class="text-white">Figma & Web UI Design</span>
                                    <span class="text-purple-400 font-mono">88%</span>
                                </div>
                                <div class="w-full bg-dark-900 rounded-full h-2 overflow-hidden border border-white/5">
                                    <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full" style="width: 88%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs font-medium mb-1">
                                    <span class="text-white">Canva & CorelDRAW</span>
                                    <span class="text-purple-400 font-mono">90%</span>
                                </div>
                                <div class="w-full bg-dark-900 rounded-full h-2 overflow-hidden border border-white/5">
                                    <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full" style="width: 90%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs font-medium mb-1">
                                    <span class="text-white">CapCut & Visual Content</span>
                                    <span class="text-purple-400 font-mono">85%</span>
                                </div>
                                <div class="w-full bg-dark-900 rounded-full h-2 overflow-hidden border border-white/5">
                                    <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full" style="width: 85%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 pt-4 border-t border-white/5 flex flex-wrap gap-1.5">
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">Figma</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">Canva</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">CorelDRAW</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">CapCut</span>
                    </div>
                </div>

                <!-- Category 4: Networking & DevOps Tools -->
                <div class="glass-card glass-card-hover p-6 rounded-3xl flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500/15 text-emerald-400 flex items-center justify-center mb-5 border border-emerald-500/30">
                            <i data-lucide="cpu" class="w-6 h-6"></i>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">Networking & Tools</h3>
                        <p class="text-xs text-slate-400 mb-6">Administrasi jaringan (BNSP), kontrol versi, dan lingkungan server.</p>
                        
                        <div class="space-y-3.5">
                            <div>
                                <div class="flex justify-between text-xs font-medium mb-1">
                                    <span class="text-white">Networking (Junior Network Admin)</span>
                                    <span class="text-emerald-400 font-mono">88%</span>
                                </div>
                                <div class="w-full bg-dark-900 rounded-full h-2 overflow-hidden border border-white/5">
                                    <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-2 rounded-full" style="width: 88%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs font-medium mb-1">
                                    <span class="text-white">GitHub, Postman & Laragon</span>
                                    <span class="text-emerald-400 font-mono">90%</span>
                                </div>
                                <div class="w-full bg-dark-900 rounded-full h-2 overflow-hidden border border-white/5">
                                    <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-2 rounded-full" style="width: 90%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-xs font-medium mb-1">
                                    <span class="text-white">Linux & Docker</span>
                                    <span class="text-emerald-400 font-mono">80%</span>
                                </div>
                                <div class="w-full bg-dark-900 rounded-full h-2 overflow-hidden border border-white/5">
                                    <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-2 rounded-full" style="width: 80%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 pt-4 border-t border-white/5 flex flex-wrap gap-1.5">
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">GitHub</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">Postman</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">Linux</span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-dark-900 text-slate-300">Docker</span>
                    </div>
                </div>

            </div>

            <!-- Dynamic Skills Bar from Profile -->
                @if(!empty($profile->skills_array))
                    <div class="mt-8 glass-card p-6 rounded-3xl border-white/10">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h3 class="text-sm font-bold text-white uppercase tracking-wider font-mono">Semua Keahlian & Teknologi</h3>
                                <p class="text-xs text-slate-400 mt-0.5">Keahlian yang terdaftar pada profil portofolio</p>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                @foreach($profile->skills_array as $skill)
                                    <span class="px-3 py-1.5 rounded-xl text-xs font-mono font-medium bg-dark-900 text-primary-300 border border-primary-500/20">
                                        {{ $skill }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
        </section>
        <!-- ============================================== -->
        <section id="proyek" class="py-20 relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div>
                    <span class="px-3.5 py-1 rounded-full bg-primary-500/10 border border-primary-500/20 text-primary-400 text-xs font-mono font-semibold uppercase tracking-wider">
                        Karya & Portofolio
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-white mt-3">
                        Proyek Pilihan & <span class="gradient-text">Studi Kasus</span>
                    </h2>
                    <p class="text-slate-400 text-sm sm:text-base mt-2 max-w-xl">
                        Aplikasi web nyata yang saya kembangkan dengan fokus pada fungsionalitas, performa, dan kemudahan penggunaan.
                    </p>
                </div>

                <!-- Filter Category Buttons -->
                <div class="flex flex-wrap items-center gap-2" id="projectFilters">
                    @if(auth()->check() && auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}#section-proyek" class="px-4 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white shadow-lg flex items-center gap-1.5">
                            <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                            <span>Tambah / Edit Foto & Proyek</span>
                        </a>
                    @endif
                    <button 
                        type="button" 
                        data-filter="all" 
                        class="filter-btn active px-4 py-2 rounded-xl text-xs font-semibold transition-all bg-primary-600 text-white shadow-lg shadow-primary-600/20"
                    >
                        Semua Proyek
                    </button>
                    @foreach($categories as $category)
                        <button 
                            type="button" 
                            data-filter="{{ Str::slug($category) }}" 
                            class="filter-btn px-4 py-2 rounded-xl text-xs font-semibold transition-all bg-dark-850 hover:bg-dark-800 text-slate-300 hover:text-white border border-white/5"
                        >
                            {{ $category }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Projects Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8" id="projectsContainer">
                @forelse($projects as $project)
                    <div 
                        class="project-card glass-card glass-card-hover rounded-3xl overflow-hidden flex flex-col justify-between border-white/10 group" 
                        data-category="{{ Str::slug($project->category) }}"
                    >
                        <div>
                            <!-- Cover Image Header -->
                            <div class="relative h-60 w-full overflow-hidden bg-dark-900">
                                <img 
                                    src="{{ asset($project->cover_image ?? 'images/ti_3c_logo.jpg') }}" 
                                    alt="{{ $project->title }}" 
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105 opacity-85 group-hover:opacity-100"
                                    onerror="this.src='https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80'"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-dark-950 via-dark-950/40 to-transparent"></div>
                                
                                <!-- Category Badge -->
                                <div class="absolute top-4 left-4">
                                    <span class="px-3 py-1 rounded-full text-xs font-mono font-medium bg-dark-950/80 backdrop-blur-md text-primary-300 border border-white/10 shadow-md">
                                        {{ $project->category }}
                                    </span>
                                </div>

                                @if($project->is_featured)
                                    <div class="absolute top-4 right-4">
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30 flex items-center gap-1 shadow-md">
                                            <i data-lucide="star" class="w-3 h-3 fill-amber-400"></i> Unggulan
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="p-6 sm:p-7 space-y-4">
                                <h3 class="text-xl font-bold text-white group-hover:text-primary-400 transition-colors">
                                    {{ $project->title }}
                                </h3>

                                <p class="text-sm text-slate-300 leading-relaxed line-clamp-3">
                                    {{ $project->summary ?? $project->description }}
                                </p>

                                <!-- Tech Badges -->
                                <div class="flex flex-wrap gap-1.5 pt-2">
                                    @foreach($project->tech_array as $tech)
                                        <span class="px-2.5 py-1 rounded-md text-xs font-mono bg-dark-900 text-slate-300 border border-white/5">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Card Actions Footer -->
                        @php
                            $galleryUrls = collect([$project->cover_image ?? 'images/ti_3c_logo.jpg'])
                                ->merge($project->images->pluck('image_path'))
                                ->filter()
                                ->unique()
                                ->map(fn($p) => asset($p))
                                ->values();
                        @endphp

                        @if($project->images->count() > 0)
                            <div class="px-6 sm:px-7 pb-4">
                                <p class="text-[11px] font-mono text-primary-400 mb-2 flex items-center gap-1.5">
                                    <i data-lucide="images" class="w-3.5 h-3.5"></i>
                                    <span>Dokumentasi & Tampilan Proyek ({{ $galleryUrls->count() }} Foto):</span>
                                </p>
                                <div class="flex flex-wrap items-center gap-2">
                                    @foreach($galleryUrls->take(4) as $idx => $imgUrl)
                                        <button
                                            type="button"
                                            data-title="{{ $project->title }}"
                                            data-category="{{ $project->category }}"
                                            data-description="{{ $project->description }}"
                                            data-technologies="{{ $project->technologies }}"
                                            data-demo="{{ $project->demo_url }}"
                                            data-github="{{ $project->github_url }}"
                                            data-image="{{ $imgUrl }}"
                                            data-gallery='@json($galleryUrls)'
                                            onclick="openProjectModalFromBtn(this)"
                                            class="w-16 h-12 rounded-xl overflow-hidden border border-white/10 hover:border-primary-400 transition-all group/thumb relative"
                                        >
                                            <img src="{{ $imgUrl }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover/thumb:scale-110 transition-transform">
                                            @if($idx === 3 && $galleryUrls->count() > 4)
                                                <div class="absolute inset-0 bg-black/75 backdrop-blur-[2px] flex items-center justify-center">
                                                    <span class="text-xs font-mono font-bold text-white">+{{ $galleryUrls->count() - 3 }}</span>
                                                </div>
                                            @endif
                                        </button>
                                    @endforeach
                                    @if($galleryUrls->count() > 4)
                                        <button
                                            type="button"
                                            data-title="{{ $project->title }}"
                                            data-category="{{ $project->category }}"
                                            data-description="{{ $project->description }}"
                                            data-technologies="{{ $project->technologies }}"
                                            data-demo="{{ $project->demo_url }}"
                                            data-github="{{ $project->github_url }}"
                                            data-image="{{ $galleryUrls->first() }}"
                                            data-gallery='@json($galleryUrls)'
                                            onclick="openProjectModalFromBtn(this)"
                                            class="px-3 py-2 rounded-xl bg-dark-900 hover:bg-dark-800 border border-primary-500/30 text-[11px] font-mono font-semibold text-primary-300 transition-all"
                                        >
                                            Lihat Semua {{ $galleryUrls->count() }} Foto
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="px-6 sm:px-7 pb-6 pt-4 border-t border-white/5 flex items-center justify-between">
                            <button 
                                type="button" 
                                data-title="{{ $project->title }}"
                                data-category="{{ $project->category }}"
                                data-description="{{ $project->description }}"
                                data-technologies="{{ $project->technologies }}"
                                data-demo="{{ $project->demo_url }}"
                                data-github="{{ $project->github_url }}"
                                data-image="{{ asset($project->cover_image ?? 'images/ti_3c_logo.jpg') }}"
                                data-gallery='@json($galleryUrls)'
                                onclick="openProjectModalFromBtn(this)"
                                class="text-xs font-semibold text-primary-400 hover:text-primary-300 flex items-center gap-1.5 group/btn"
                            >
                                <span>Detail Lengkap {{ $galleryUrls->count() > 1 ? '(' . $galleryUrls->count() . ' Foto)' : '' }}</span>
                                <i data-lucide="info" class="w-4 h-4"></i>
                            </button>

                            <div class="flex items-center gap-2.5">
                                @if(!empty($project->github_url))
                                    <a 
                                        href="{{ $project->github_url }}" 
                                        target="_blank" 
                                        class="p-2 rounded-xl bg-dark-900 hover:bg-dark-800 text-slate-400 hover:text-white border border-white/5 transition-colors"
                                        title="Lihat Kode di GitHub"
                                    >
                                        <i data-lucide="github" class="w-4 h-4"></i>
                                    </a>
                                @endif

                                @if(!empty($project->demo_url))
                                    <a 
                                        href="{{ $project->demo_url }}" 
                                        target="_blank" 
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-white bg-primary-600/80 hover:bg-primary-600 border border-primary-500/30 transition-all shadow-sm"
                                    >
                                        <span>Demo</span>
                                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 text-center py-16 glass-card rounded-3xl">
                        <i data-lucide="folder-code" class="w-12 h-12 text-slate-500 mx-auto mb-3"></i>
                        <h3 class="text-lg font-bold text-white">Belum Ada Proyek</h3>
                        <p class="text-sm text-slate-400">Proyek akan segera ditampilkan di sini.</p>
                    </div>
                @endforelse
            </div>
        </section>


        <!-- ============================================== -->
        <!-- 5. EXPERIENCE & ORGANIZATIONS SECTION         -->
        <!-- ============================================== -->
        <section id="pengalaman" class="py-20 relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-14">
                <span class="px-3.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-mono font-semibold uppercase tracking-wider">
                    Perjalanan & Kontribusi
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold text-white mt-3 mb-4">
                    Pengalaman Kerja & <span class="gradient-text">Organisasi Kampus</span>
                </h2>
                <p class="text-slate-400 text-base sm:text-lg">
                    Rekam jejak profesional, asisten laboratorium, dan kepemimpinan di lingkungan kampus.
                </p>

                <!-- Switch Tabs -->
                <div class="inline-flex flex-wrap items-center justify-center gap-2 p-1.5 rounded-2xl bg-dark-900 border border-white/10 mt-6">
                    <button 
                        id="tabAllBtn" 
                        type="button" 
                        onclick="switchTimeline('all')" 
                        class="px-5 py-2.5 rounded-xl text-xs font-semibold transition-all bg-primary-600 text-white shadow-md"
                    >
                        ✨ Semua (Kerja & Organisasi)
                    </button>
                    <button 
                        id="tabWorkBtn" 
                        type="button" 
                        onclick="switchTimeline('work')" 
                        class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-400 hover:text-white transition-all"
                    >
                        💼 Pengalaman Kerja & Magang
                    </button>
                    <button 
                        id="tabOrgBtn" 
                        type="button" 
                        onclick="switchTimeline('org')" 
                        class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-400 hover:text-white transition-all"
                    >
                        🏛️ Riwayat Organisasi & Bukti Kegiatan
                    </button>
                </div>
            </div>

            <!-- Timeline: Work Experience -->
            <div id="timelineWork" class="max-w-4xl mx-auto space-y-6">
                @forelse($experiences as $exp)
                    <div class="glass-card glass-card-hover p-6 sm:p-8 rounded-3xl border-white/10 relative">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-lg sm:text-xl font-bold text-white">{{ $exp->position }}</h3>
                                    @if($exp->is_current)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                            Aktif
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm font-medium text-primary-400 mt-0.5">{{ $exp->company }}</p>
                            </div>
                            <div class="flex flex-wrap sm:flex-col items-start sm:items-end gap-1 text-xs text-slate-400 font-mono">
                                <span class="px-3 py-1 rounded-lg bg-dark-900 border border-white/5 text-slate-300">
                                    {{ $exp->start_date }} - {{ $exp->end_date }}
                                </span>
                                <span>{{ $exp->location }} ({{ $exp->type }})</span>
                            </div>
                        </div>
                        <p class="text-sm text-slate-300 leading-relaxed whitespace-pre-line">
                            {{ $exp->description }}
                        </p>

                        <!-- Bukti Foto / Dokumentasi Pengalaman (Hanya tampil 4 foto awal di kartu) -->
                        @if(count($exp->all_photos) > 0)
                            @php
                                $expGalleryUrls = collect($exp->all_photos)->map(fn($p) => asset($p))->values();
                                $expTotalPhotos = count($exp->all_photos);
                            @endphp
                            <div class="mt-5 pt-4 border-t border-white/10">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="camera" class="w-4 h-4 text-emerald-400"></i>
                                        <span class="text-xs font-mono uppercase tracking-wider text-emerald-400 font-semibold">
                                            Bukti Dokumentasi Kegiatan ({{ $expTotalPhotos }} Foto)
                                        </span>
                                    </div>
                                    @if($expTotalPhotos > 4)
                                        <button
                                            type="button"
                                            data-title="{{ $exp->position }} - {{ $exp->company }}"
                                            data-category="Bukti Pengalaman ({{ $exp->start_date }} - {{ $exp->end_date }})"
                                            data-description="{{ $exp->description }}"
                                            data-technologies="{{ $exp->company }}, {{ $exp->location }}"
                                            data-demo="#"
                                            data-github="#"
                                            data-image="{{ asset($exp->all_photos[0]) }}"
                                            data-gallery='@json($expGalleryUrls)'
                                            onclick="openProjectModalFromBtn(this)"
                                            class="text-xs font-mono font-semibold text-emerald-400 hover:text-emerald-300"
                                        >
                                            Lihat Semua {{ $expTotalPhotos }} Foto →
                                        </button>
                                    @endif
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    @foreach(array_slice($exp->all_photos, 0, 4) as $idx => $photoPath)
                                        <button
                                            type="button"
                                            data-title="{{ $exp->position }} - {{ $exp->company }}"
                                            data-category="Bukti Pengalaman ({{ $exp->start_date }} - {{ $exp->end_date }})"
                                            data-description="{{ $exp->description }}"
                                            data-technologies="{{ $exp->company }}, {{ $exp->location }}"
                                            data-demo="#"
                                            data-github="#"
                                            data-image="{{ asset($photoPath) }}"
                                            data-gallery='@json($expGalleryUrls)'
                                            onclick="openProjectModalFromBtn(this)"
                                            class="group relative aspect-video rounded-2xl overflow-hidden bg-dark-900 border border-white/10 hover:border-emerald-400/50 transition-all text-left"
                                        >
                                            <img src="{{ asset($photoPath) }}" alt="{{ $exp->position }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                            @if($idx === 3 && $expTotalPhotos > 4)
                                                <div class="absolute inset-0 bg-black/75 backdrop-blur-[2px] flex flex-col items-center justify-center p-2 text-center">
                                                    <span class="text-base font-bold font-mono text-emerald-400">+{{ $expTotalPhotos - 3 }}</span>
                                                    <span class="text-[11px] font-medium text-white">Foto Lainnya</span>
                                                </div>
                                            @else
                                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-2.5">
                                                    <span class="text-[11px] font-medium text-white flex items-center gap-1">
                                                        <i data-lucide="zoom-in" class="w-3.5 h-3.5 text-emerald-400"></i>
                                                        <span>Lihat Bukti</span>
                                                    </span>
                                                </div>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="glass-card p-8 rounded-3xl text-center text-slate-400">
                        Belum ada data pengalaman kerja.
                    </div>
                @endforelse
            </div>

            <!-- Timeline: Organizations -->
            <div id="timelineOrg" class="max-w-4xl mx-auto space-y-6 mt-6">
                @forelse($organizations as $org)
                    <div class="glass-card glass-card-hover p-6 sm:p-8 rounded-3xl border-white/10">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                            <div>
                                <h3 class="text-lg sm:text-xl font-bold text-white">{{ $org->role }}</h3>
                                <p class="text-sm font-medium text-accent-cyan mt-0.5">{{ $org->organization_name }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-lg bg-dark-900 border border-white/5 text-xs font-mono text-slate-300 w-fit">
                                {{ $org->period }}
                            </span>
                        </div>
                        <p class="text-sm text-slate-300 leading-relaxed whitespace-pre-line">
                            {{ $org->description }}
                        </p>

                        <!-- Bukti Foto Keikutsertaan Organisasi (Hanya tampil 4 foto awal di kartu) -->
                        @if(count($org->all_photos) > 0)
                            @php
                                $orgGalleryUrls = collect($org->all_photos)->map(fn($p) => asset($p))->values();
                                $orgTotalPhotos = count($org->all_photos);
                            @endphp
                            <div class="mt-5 pt-4 border-t border-white/10">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="badge-check" class="w-4 h-4 text-accent-cyan"></i>
                                        <span class="text-xs font-mono uppercase tracking-wider text-accent-cyan font-semibold">
                                            Bukti Keikutsertaan & Dokumentasi Organisasi ({{ $orgTotalPhotos }} Foto)
                                        </span>
                                    </div>
                                    @if($orgTotalPhotos > 4)
                                        <button
                                            type="button"
                                            data-title="{{ $org->role }} - {{ $org->organization_name }}"
                                            data-category="Bukti Organisasi ({{ $org->period }})"
                                            data-description="{{ $org->description }}"
                                            data-technologies="{{ $org->organization_name }}, {{ $org->period }}"
                                            data-demo="#"
                                            data-github="#"
                                            data-image="{{ asset($org->all_photos[0]) }}"
                                            data-gallery='@json($orgGalleryUrls)'
                                            onclick="openProjectModalFromBtn(this)"
                                            class="text-xs font-mono font-semibold text-accent-cyan hover:text-cyan-300"
                                        >
                                            Lihat Semua {{ $orgTotalPhotos }} Foto →
                                        </button>
                                    @endif
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    @foreach(array_slice($org->all_photos, 0, 4) as $idx => $photoPath)
                                        <button
                                            type="button"
                                            data-title="{{ $org->role }} - {{ $org->organization_name }}"
                                            data-category="Bukti Organisasi ({{ $org->period }})"
                                            data-description="{{ $org->description }}"
                                            data-technologies="{{ $org->organization_name }}, {{ $org->period }}"
                                            data-demo="#"
                                            data-github="#"
                                            data-image="{{ asset($photoPath) }}"
                                            data-gallery='@json($orgGalleryUrls)'
                                            onclick="openProjectModalFromBtn(this)"
                                            class="group relative aspect-video rounded-2xl overflow-hidden bg-dark-900 border border-white/10 hover:border-accent-cyan/50 transition-all text-left"
                                        >
                                            <img src="{{ asset($photoPath) }}" alt="{{ $org->organization_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                            @if($idx === 3 && $orgTotalPhotos > 4)
                                                <div class="absolute inset-0 bg-black/75 backdrop-blur-[2px] flex flex-col items-center justify-center p-2 text-center">
                                                    <span class="text-base font-bold font-mono text-accent-cyan">+{{ $orgTotalPhotos - 3 }}</span>
                                                    <span class="text-[11px] font-medium text-white">Foto Lainnya</span>
                                                </div>
                                            @else
                                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-2.5">
                                                    <span class="text-[11px] font-medium text-white flex items-center gap-1">
                                                        <i data-lucide="zoom-in" class="w-3.5 h-3.5 text-accent-cyan"></i>
                                                        <span>Lihat Bukti</span>
                                                    </span>
                                                </div>
                                            @endif
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="glass-card p-8 rounded-3xl text-center text-slate-400">
                        Belum ada data organisasi.
                    </div>
                @endforelse
            </div>
        </section>


        <!-- ============================================== -->
        <!-- 6. EDUCATION & CERTIFICATIONS SECTION         -->
        <!-- ============================================== -->
        <section id="pendidikan" class="py-20 relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="px-3.5 py-1 rounded-full bg-accent-amber/10 border border-amber-500/20 text-amber-400 text-xs font-mono font-semibold uppercase tracking-wider">
                    Pendidikan & Sertifikasi
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold text-white mt-3 mb-4">
                    Kualifikasi <span class="gradient-text">Akademik & Profesi</span>
                </h2>
                <p class="text-slate-400 text-base sm:text-lg">
                    Fondasi keilmuan informatika dan pengakuan sertifikasi kompetensi keahlian.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                
                <!-- Education Column -->
                <div class="space-y-6">
                    <div class="flex items-center gap-3">
                        <div class="p-2.5 rounded-xl bg-primary-500/15 text-primary-400">
                            <i data-lucide="book-open" class="w-5 h-5"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white">Riwayat Pendidikan</h3>
                    </div>

                    @forelse($educations as $edu)
                        <div class="glass-card p-6 sm:p-7 rounded-3xl border-white/10 space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <h4 class="text-lg font-bold text-white">{{ $edu->institution }}</h4>
                                    <p class="text-sm text-primary-400 font-medium">{{ $edu->degree }} - {{ $edu->field_of_study }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-lg bg-dark-900 text-xs font-mono text-slate-300 w-fit">
                                    {{ $edu->start_year }} - {{ $edu->end_year }}
                                </span>
                            </div>

                            @if(!empty($edu->grade_gpa))
                                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-mono font-bold">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                    <span>{{ $edu->grade_gpa }}</span>
                                </div>
                            @endif

                            <p class="text-sm text-slate-300 leading-relaxed">
                                {{ $edu->description }}
                            </p>
                        </div>
                    @empty
                        <div class="glass-card p-6 rounded-3xl text-center text-slate-400">
                            Data pendidikan belum diisi.
                        </div>
                    @endforelse
                </div>

                <!-- Certification Column -->
                <div class="space-y-6">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 rounded-xl bg-amber-500/15 text-amber-400">
                                <i data-lucide="badge-check" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white">Sertifikasi & Penghargaan</h3>
                        </div>
                        @if(auth()->check() && auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}#section-sertifikat" class="px-3 py-1.5 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/30 text-xs font-semibold flex items-center gap-1.5">
                                <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                                <span>Upload PDF / Foto Sertifikat</span>
                            </a>
                        @endif
                    </div>

                    @forelse($certifications as $cert)
                        <div class="glass-card p-6 sm:p-7 rounded-3xl border-white/10 space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <h4 class="text-lg font-bold text-white">{{ $cert->title }}</h4>
                                    <p class="text-sm text-amber-400 font-medium">{{ $cert->issuer }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-lg bg-dark-900 text-xs font-mono text-slate-300 w-fit">
                                    {{ $cert->issue_date }}
                                </span>
                            </div>

                            @if(!empty($cert->certificate_file))
                                @php
                                    $isPdfCert = \Illuminate\Support\Str::endsWith(strtolower($cert->certificate_file), '.pdf');
                                @endphp
                                <div class="pt-2">
                                    @if($isPdfCert)
                                        <div class="p-4 rounded-2xl bg-dark-900/90 border border-amber-500/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                            <div class="flex items-center gap-3">
                                                <div class="p-2.5 rounded-xl bg-red-500/15 text-red-400 border border-red-500/30">
                                                    <i data-lucide="file-text" class="w-6 h-6"></i>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-bold text-white">Dokumen Bukti Sertifikat (PDF)</p>
                                                    <p class="text-[11px] text-slate-400">{{ $cert->title }}</p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <button
                                                    type="button"
                                                    data-title="{{ $cert->title }}"
                                                    data-category="Dokumen Sertifikat PDF ({{ $cert->issue_date }})"
                                                    data-description="Diterbitkan oleh {{ $cert->issuer }} pada {{ $cert->issue_date }}. {{ $cert->credential_id ? 'ID Kredensial: ' . $cert->credential_id : '' }}"
                                                    data-technologies="{{ $cert->issuer }}, {{ $cert->issue_date }}, PDF Document"
                                                    data-demo="{{ asset($cert->certificate_file) }}"
                                                    data-github="#"
                                                    data-image="{{ asset($cert->certificate_file) }}"
                                                    onclick="openProjectModalFromBtn(this)"
                                                    class="px-3.5 py-2 rounded-xl bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/30 text-xs font-semibold flex items-center gap-1.5 transition-all"
                                                >
                                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                                    <span>Pratinjau PDF</span>
                                                </button>
                                                <a
                                                    href="{{ asset($cert->certificate_file) }}"
                                                    target="_blank"
                                                    class="px-3.5 py-2 rounded-xl bg-dark-850 hover:bg-dark-800 text-slate-200 border border-white/10 text-xs font-semibold flex items-center gap-1.5 transition-all"
                                                >
                                                    <i data-lucide="download" class="w-3.5 h-3.5 text-emerald-400"></i>
                                                    <span>Buka / Unduh PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    @else
                                        <button
                                            type="button"
                                            data-title="{{ $cert->title }}"
                                            data-category="Sertifikat & Penghargaan ({{ $cert->issue_date }})"
                                            data-description="Diterbitkan oleh {{ $cert->issuer }} pada {{ $cert->issue_date }}. {{ $cert->credential_id ? 'ID Kredensial: ' . $cert->credential_id : '' }}"
                                            data-technologies="{{ $cert->issuer }}, {{ $cert->issue_date }}"
                                            data-demo="{{ $cert->credential_url ?? '#' }}"
                                            data-github="#"
                                            data-image="{{ asset($cert->certificate_file) }}"
                                            onclick="openProjectModalFromBtn(this)"
                                            class="group relative w-full sm:w-56 aspect-video rounded-2xl overflow-hidden bg-dark-900 border border-white/15 hover:border-amber-400/50 transition-all block"
                                        >
                                            <img src="{{ asset($cert->certificate_file) }}" alt="{{ $cert->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent flex items-end p-3">
                                                <span class="text-xs font-semibold text-amber-300 flex items-center gap-1.5">
                                                    <i data-lucide="zoom-in" class="w-3.5 h-3.5"></i>
                                                    <span>Lihat Foto Bukti Sertifikat</span>
                                                </span>
                                            </div>
                                        </button>
                                    @endif
                                </div>
                            @endif

                            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 text-xs">
                                @if(!empty($cert->credential_id))
                                    <span class="font-mono text-slate-400">
                                        ID: <strong class="text-slate-200">{{ $cert->credential_id }}</strong>
                                    </span>
                                @endif

                                @if(!empty($cert->credential_url))
                                    <a 
                                        href="{{ $cert->credential_url }}" 
                                        target="_blank" 
                                        class="inline-flex items-center gap-1.5 text-xs text-primary-400 hover:text-primary-300 font-semibold"
                                    >
                                        <span>Verifikasi Lisensi</span>
                                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="glass-card p-6 rounded-3xl text-center text-slate-400">
                            Data sertifikasi belum diisi.
                        </div>
                    @endforelse
                </div>

            </div>
        </section>


        <!-- ============================================== -->
        <!-- 7. CONTACT ME SECTION                         -->
        <!-- ============================================== -->
        <section id="kontak" class="py-20 relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="px-3.5 py-1 rounded-full bg-primary-500/10 border border-primary-500/20 text-primary-400 text-xs font-mono font-semibold uppercase tracking-wider">
                    Terhubung Dengan Saya
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold text-white mt-3 mb-4">
                    Mari Berdiskusi & <span class="gradient-text">Membangun Kolaborasi</span>
                </h2>
                <p class="text-slate-400 text-base sm:text-lg">
                    Punya ide proyek, tawaran magang, atau ingin bertukar pikiran seputar teknologi? Kirimkan pesan Anda melalui formulir di bawah ini.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Contact Channels Left Column -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="glass-card p-6 sm:p-8 rounded-3xl space-y-6 border-white/10">
                        <h3 class="text-xl font-bold text-white mb-2">Informasi Kontak</h3>
                        <p class="text-sm text-slate-400 leading-relaxed">
                            Jangan ragu untuk menghubungi melalui salah satu kanal berikut atau langsung mengirimkan formulir pesan.
                        </p>

                        <!-- Email Item -->
                        <a href="mailto:{{ $profile->email ?? 'ismail.informatika3c@gmail.com' }}" class="flex items-center gap-4 p-4 rounded-2xl bg-dark-900/60 hover:bg-dark-900 border border-white/5 hover:border-primary-500/30 transition-all group">
                            <div class="p-3 rounded-xl bg-primary-500/15 text-primary-400 group-hover:scale-110 transition-transform">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <div class="overflow-hidden">
                                <p class="text-xs text-slate-400 font-medium">Kirim Email</p>
                                <p class="text-sm font-semibold text-white truncate">{{ $profile->email ?? 'ismail.informatika3c@gmail.com' }}</p>
                            </div>
                        </a>

                        <!-- Phone / WhatsApp Item -->
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $profile->phone ?? '6285787496685') }}" target="_blank" class="flex items-center gap-4 p-4 rounded-2xl bg-dark-900/60 hover:bg-dark-900 border border-white/5 hover:border-emerald-500/30 transition-all group">
                            <div class="p-3 rounded-xl bg-emerald-500/15 text-emerald-400 group-hover:scale-110 transition-transform">
                                <i data-lucide="phone-call" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 font-medium">WhatsApp / Telepon</p>
                                <p class="text-sm font-semibold text-white">{{ $profile->phone ?? '+62 857-8749-6685' }}</p>
                            </div>
                        </a>

                        <!-- Location Item -->
                        <div class="flex items-center gap-4 p-4 rounded-2xl bg-dark-900/60 border border-white/5">
                            <div class="p-3 rounded-xl bg-accent-cyan/15 text-accent-cyan">
                                <i data-lucide="map-pin" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 font-medium">Lokasi</p>
                                <p class="text-sm font-semibold text-white">{{ $profile->location ?? 'Indonesia' }}</p>
                            </div>
                        </div>

                        <!-- Class Identity -->
                        <div class="p-4 rounded-2xl bg-gradient-to-r from-primary-950/40 to-dark-900 border border-primary-500/20">
                            <p class="text-xs font-mono text-primary-400 uppercase font-semibold">Komitmen & Respons</p>
                            <p class="text-xs text-slate-300 mt-1">
                                Saya biasanya merespon pesan dalam waktu 1x24 jam pada hari kerja.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Contact Form Right Column -->
                <div class="lg:col-span-7">
                    <div class="glass-card p-6 sm:p-8 rounded-3xl border-white/10">
                        <h3 class="text-xl font-bold text-white mb-2">Kirim Pesan Langsung</h3>
                        <p class="text-sm text-slate-400 mb-6">
                            Pesan akan otomatis tercatat ke dalam sistem database portofolio.
                        </p>

                        <!-- AJAX Success / Error Alerts -->
                        <div id="contactAlert" class="hidden mb-6 p-4 rounded-2xl border text-sm font-medium"></div>

                        <form id="contactForm" action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label for="sender_name" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider font-mono">
                                        Nama Anda <span class="text-red-400">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        name="sender_name" 
                                        id="sender_name" 
                                        required 
                                        placeholder="Nama lengkap..." 
                                        class="w-full px-4 py-3 rounded-xl bg-dark-900/80 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 text-sm transition-all"
                                    >
                                </div>
                                <div class="space-y-1.5">
                                    <label for="sender_email" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider font-mono">
                                        Email Anda <span class="text-red-400">*</span>
                                    </label>
                                    <input 
                                        type="email" 
                                        name="sender_email" 
                                        id="sender_email" 
                                        required 
                                        placeholder="nama@email.com..." 
                                        class="w-full px-4 py-3 rounded-xl bg-dark-900/80 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 text-sm transition-all"
                                    >
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label for="subject" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider font-mono">
                                    Subjek / Keperluan <span class="text-red-400">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    name="subject" 
                                    id="subject" 
                                    required 
                                    placeholder="Contoh: Tawaran Proyek Web / Kolaborasi Magang" 
                                    class="w-full px-4 py-3 rounded-xl bg-dark-900/80 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 text-sm transition-all"
                                >
                            </div>

                            <div class="space-y-1.5">
                                <label for="message" class="block text-xs font-semibold text-slate-300 uppercase tracking-wider font-mono">
                                    Pesan Lengkap <span class="text-red-400">*</span>
                                </label>
                                <textarea 
                                    name="message" 
                                    id="message" 
                                    rows="5" 
                                    required 
                                    placeholder="Tuliskan pesan, penawaran, atau pertanyaan Anda di sini..." 
                                    class="w-full px-4 py-3 rounded-xl bg-dark-900/80 border border-white/10 text-white placeholder-slate-500 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 text-sm transition-all resize-y"
                                ></textarea>
                            </div>

                            <button 
                                type="submit" 
                                id="submitBtn"
                                class="w-full py-4 rounded-xl font-semibold text-white bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 shadow-lg shadow-primary-600/30 hover:shadow-primary-600/50 hover:scale-[1.01] active:scale-[0.99] transition-all flex items-center justify-center gap-2"
                            >
                                <i data-lucide="send" class="w-4 h-4"></i>
                                <span id="btnText">Kirim Pesan Sekarang</span>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </section>

    </main>


    <!-- ============================================== -->
    <!-- 8. FOOTER                                     -->
    <!-- ============================================== -->
    <footer class="relative z-10 border-t border-white/10 bg-dark-950/90 pt-16 pb-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-12 border-b border-white/5 items-center">
                
                <div class="md:col-span-6 space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl p-0.5 bg-gradient-to-tr from-primary-600 to-accent-cyan">
                            <img src="{{ asset($profile->avatar_path ?? 'images/profile_ismail.jpg') }}?v={{ @filemtime(public_path($profile->avatar_path ?? 'images/profile_ismail.jpg')) ?: time() }}" alt="Ismail" class="w-full h-full object-cover object-top rounded-[10px]">
                        </div>
                        <span class="font-bold text-lg text-white">{{ $profile->full_name ?? 'Ismail' }}</span>
                        <span class="text-xs font-mono px-2 py-0.5 rounded-full bg-primary-500/15 text-primary-400 border border-primary-500/30">POLNEP</span>
                    </div>
                    <p class="text-xs text-slate-400 max-w-sm">
                        Portofolio web resmi lulusan D-III Teknik Informatika Politeknik Negeri Pontianak. Dirancang dan dibangun dengan Laravel, MySQL, dan standar antarmuka modern.
                    </p>
                </div>

                <div class="md:col-span-6 flex flex-wrap items-center justify-start md:justify-end gap-6 text-xs text-slate-400">
                    <a href="#hero" class="hover:text-white transition-colors">Beranda</a>
                    <a href="#tentang" class="hover:text-white transition-colors">Tentang</a>
                    <a href="#keahlian" class="hover:text-white transition-colors">Keahlian</a>
                    <a href="#proyek" class="hover:text-white transition-colors">Proyek</a>
                    <a href="#pengalaman" class="hover:text-white transition-colors">Pengalaman</a>
                    <a href="#kontak" class="hover:text-white transition-colors">Kontak</a>
                </div>

            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>© {{ date('Y') }} {{ $profile->full_name ?? 'Ismail' }} - D-III Teknik Informatika Politeknik Negeri Pontianak. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-primary-400 transition-colors flex items-center gap-1">
                        <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                        <span>Panel Admin</span>
                    </a>
                    <div class="flex items-center gap-2">
                        <span>Ditenagai oleh Laravel 12 & Modern UI</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    </div>
                </div>
            </div>
        </div>
    </footer>


    <!-- ============================================== -->
    <!-- 9. PROJECT DETAILS MODAL DIALOG               -->
    <!-- ============================================== -->
    <div id="projectModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/80 backdrop-blur-md">
        <div class="relative glass-card border-white/20 rounded-3xl max-w-2xl w-full p-6 sm:p-8 max-h-[90vh] overflow-y-auto shadow-2xl">
            <!-- Close Button -->
            <button 
                onclick="closeProjectModal()" 
                class="absolute top-5 right-5 p-2 rounded-xl bg-dark-850 hover:bg-dark-800 text-slate-400 hover:text-white border border-white/10"
            >
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

            <!-- Modal Header -->
            <div class="mb-4">
                <span id="modalCategory" class="px-3 py-1 rounded-full text-xs font-mono font-medium bg-primary-600/20 text-primary-300 border border-primary-500/30"></span>
                <h3 id="modalTitle" class="text-2xl font-bold text-white mt-3"></h3>
            </div>

            <!-- Modal Image or PDF Preview with Next/Prev Slider & Counter -->
            <div class="relative rounded-2xl overflow-hidden aspect-video bg-dark-900 border border-white/10 mb-3 group/modal">
                <img id="modalImage" src="" alt="Project Preview" class="w-full h-full object-contain bg-dark-950">
                <iframe id="modalPdfFrame" src="" class="hidden w-full h-full bg-dark-950 border-0"></iframe>

                <!-- Photo Counter Badge -->
                <div id="modalPhotoCounter" class="hidden absolute top-3 left-3 px-3 py-1 rounded-full bg-black/75 backdrop-blur-md border border-white/15 text-xs font-mono text-white">
                    1 / 1
                </div>

                <!-- Prev Button -->
                <button type="button" id="modalPrevBtn" onclick="stepModalGallery(-1)" class="hidden absolute left-3 top-1/2 -translate-y-1/2 p-2.5 rounded-full bg-black/70 hover:bg-primary-600 text-white border border-white/15 transition-all">
                    <i data-lucide="chevron-left" class="w-5 h-5"></i>
                </button>

                <!-- Next Button -->
                <button type="button" id="modalNextBtn" onclick="stepModalGallery(1)" class="hidden absolute right-3 top-1/2 -translate-y-1/2 p-2.5 rounded-full bg-black/70 hover:bg-primary-600 text-white border border-white/15 transition-all">
                    <i data-lucide="chevron-right" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Modal Gallery Thumbnails (Horizontal Scroll Carousel for 20+ photos) -->
            <div id="modalGallery" class="hidden items-center gap-2 overflow-x-auto pb-2 mb-5"></div>

            <!-- Modal Description -->
            <div class="space-y-3 mb-6">
                <h4 class="text-xs font-mono uppercase text-slate-400 tracking-wider">Deskripsi Proyek</h4>
                <p id="modalDescription" class="text-sm text-slate-300 leading-relaxed"></p>
            </div>

            <!-- Modal Technologies -->
            <div class="space-y-2 mb-6">
                <h4 class="text-xs font-mono uppercase text-slate-400 tracking-wider">Teknologi yang Digunakan</h4>
                <div id="modalTech" class="flex flex-wrap gap-2"></div>
            </div>

            <!-- Modal Actions -->
            <div class="pt-4 border-t border-white/10 flex items-center justify-end gap-3">
                <a 
                    id="modalGithub" 
                    href="#" 
                    target="_blank" 
                    class="hidden px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:text-white bg-dark-850 border border-white/10 items-center gap-2"
                >
                    <i data-lucide="github" class="w-4 h-4"></i>
                    <span>Repositori GitHub</span>
                </a>

                <a 
                    id="modalDemo" 
                    href="#" 
                    target="_blank" 
                    class="hidden px-5 py-2.5 rounded-xl text-xs font-semibold text-white bg-primary-600 hover:bg-primary-500 items-center gap-2 shadow-lg shadow-primary-600/30"
                >
                    <i data-lucide="external-link" class="w-4 h-4"></i>
                    <span>Kunjungi Demo</span>
                </a>
            </div>
        </div>
    </div>


    <!-- ============================================== -->
    <!-- JAVASCRIPT LOGIC                              -->
    <!-- ============================================== -->
    <script>
        // Initialize Lucide Icons
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenuBtn?.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking any nav link
        document.querySelectorAll('#mobileMenu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });

        // Navbar Scroll Blur Effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 40) {
                navbar.classList.add('shadow-xl', 'bg-dark-950/95');
            } else {
                navbar.classList.remove('shadow-xl', 'bg-dark-950/95');
            }
        });

        // Project Category Filter
        const filterBtns = document.querySelectorAll('.filter-btn');
        const projectCards = document.querySelectorAll('.project-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => {
                    b.classList.remove('bg-primary-600', 'text-white', 'shadow-lg');
                    b.classList.add('bg-dark-850', 'text-slate-300');
                });
                btn.classList.add('bg-primary-600', 'text-white', 'shadow-lg');
                btn.classList.remove('bg-dark-850', 'text-slate-300');

                const filter = btn.getAttribute('data-filter');

                projectCards.forEach(card => {
                    const cardCat = card.getAttribute('data-category');
                    if (filter === 'all' || cardCat === filter) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Timeline Switch (All vs Work vs Organization)
        function switchTimeline(type) {
            const workTimeline = document.getElementById('timelineWork');
            const orgTimeline = document.getElementById('timelineOrg');
            const allBtn = document.getElementById('tabAllBtn');
            const workBtn = document.getElementById('tabWorkBtn');
            const orgBtn = document.getElementById('tabOrgBtn');
            const activeClass = "px-5 py-2.5 rounded-xl text-xs font-semibold transition-all bg-primary-600 text-white shadow-md";
            const inactiveClass = "px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-400 hover:text-white transition-all";

            if (allBtn) allBtn.className = type === 'all' ? activeClass : inactiveClass;
            if (workBtn) workBtn.className = type === 'work' ? activeClass : inactiveClass;
            if (orgBtn) orgBtn.className = type === 'org' ? activeClass : inactiveClass;

            if (type === 'work') {
                workTimeline.classList.remove('hidden');
                orgTimeline.classList.add('hidden');
            } else if (type === 'org') {
                workTimeline.classList.add('hidden');
                orgTimeline.classList.remove('hidden');
            } else {
                workTimeline.classList.remove('hidden');
                orgTimeline.classList.remove('hidden');
            }
            lucide.createIcons();
        }

        // Project & Proof Gallery Modal Logic (Supports 50+ photos with Next/Prev & Counter)
        let currentModalGallery = [];
        let currentModalIndex = 0;

        function openProjectModalFromBtn(btn) {
            let gallery = [];
            if (btn.dataset.gallery) {
                try {
                    gallery = JSON.parse(btn.dataset.gallery);
                } catch (e) {
                    gallery = [];
                }
            }
            openProjectModal(
                btn.dataset.title || '',
                btn.dataset.category || '',
                btn.dataset.description || '',
                btn.dataset.technologies || '',
                btn.dataset.demo || '',
                btn.dataset.github || '',
                btn.dataset.image || '',
                gallery
            );
        }

        function setModalActivePhoto(index) {
            if (!currentModalGallery.length) return;
            currentModalIndex = (index + currentModalGallery.length) % currentModalGallery.length;
            const mainImg = document.getElementById('modalImage');
            mainImg.src = currentModalGallery[currentModalIndex];

            const counter = document.getElementById('modalPhotoCounter');
            if (counter && currentModalGallery.length > 1) {
                counter.textContent = `Foto ${currentModalIndex + 1} / ${currentModalGallery.length}`;
            }

            const thumbs = document.querySelectorAll('#modalGallery button');
            thumbs.forEach((t, i) => {
                if (i === currentModalIndex) {
                    t.className = 'w-20 h-14 rounded-xl overflow-hidden border-2 border-primary-500 ring-2 ring-primary-500/40 transition-all shrink-0';
                    t.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                } else {
                    t.className = 'w-20 h-14 rounded-xl overflow-hidden border border-white/15 opacity-60 hover:opacity-100 transition-all shrink-0';
                }
            });
        }

        function stepModalGallery(delta) {
            setModalActivePhoto(currentModalIndex + delta);
        }

        function openProjectModal(title, category, description, techString, demoUrl, githubUrl, imageUrl, gallery = []) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalCategory').textContent = category;
            document.getElementById('modalDescription').textContent = description;

            currentModalGallery = (Array.isArray(gallery) && gallery.length > 0) ? gallery : (imageUrl ? [imageUrl] : []);
            const startIdx = currentModalGallery.indexOf(imageUrl);
            currentModalIndex = startIdx >= 0 ? startIdx : 0;

            const mainImg = document.getElementById('modalImage');
            const pdfFrame = document.getElementById('modalPdfFrame');
            const activeUrl = currentModalGallery[currentModalIndex] || imageUrl;

            if (activeUrl && activeUrl.toLowerCase().endsWith('.pdf')) {
                mainImg.classList.add('hidden');
                if (pdfFrame) {
                    pdfFrame.src = activeUrl;
                    pdfFrame.classList.remove('hidden');
                }
            } else {
                if (pdfFrame) {
                    pdfFrame.src = '';
                    pdfFrame.classList.add('hidden');
                }
                mainImg.classList.remove('hidden');
                mainImg.src = activeUrl;
            }

            const counter = document.getElementById('modalPhotoCounter');
            const prevBtn = document.getElementById('modalPrevBtn');
            const nextBtn = document.getElementById('modalNextBtn');
            const galleryContainer = document.getElementById('modalGallery');
            galleryContainer.innerHTML = '';

            if (currentModalGallery.length > 1) {
                counter?.classList.remove('hidden');
                prevBtn?.classList.remove('hidden');
                nextBtn?.classList.remove('hidden');
                galleryContainer.classList.remove('hidden');
                galleryContainer.classList.add('flex');

                currentModalGallery.forEach((imgUrl, idx) => {
                    const thumbBtn = document.createElement('button');
                    thumbBtn.type = 'button';
                    thumbBtn.innerHTML = `<img src="${imgUrl}" class="w-full h-full object-cover">`;
                    thumbBtn.onclick = () => setModalActivePhoto(idx);
                    galleryContainer.appendChild(thumbBtn);
                });
                setModalActivePhoto(currentModalIndex);
            } else {
                counter?.classList.add('hidden');
                prevBtn?.classList.add('hidden');
                nextBtn?.classList.add('hidden');
                galleryContainer.classList.add('hidden');
                galleryContainer.classList.remove('flex');
            }

            // Render tech badges
            const techContainer = document.getElementById('modalTech');
            techContainer.innerHTML = '';
            if (techString) {
                techString.split(',').forEach(tech => {
                    const pill = document.createElement('span');
                    pill.className = 'px-3 py-1 rounded-lg text-xs font-mono bg-dark-900 text-slate-300 border border-white/10';
                    pill.textContent = tech.trim();
                    techContainer.appendChild(pill);
                });
            }

            // Links
            const demoBtn = document.getElementById('modalDemo');
            if (demoUrl && demoUrl !== '#') {
                demoBtn.href = demoUrl;
                demoBtn.classList.remove('hidden');
                demoBtn.classList.add('inline-flex');
            } else {
                demoBtn.classList.add('hidden');
            }

            const gitBtn = document.getElementById('modalGithub');
            if (githubUrl && githubUrl !== '#') {
                gitBtn.href = githubUrl;
                gitBtn.classList.remove('hidden');
                gitBtn.classList.add('inline-flex');
            } else {
                gitBtn.classList.add('hidden');
            }

            document.getElementById('projectModal').classList.remove('hidden');
            lucide.createIcons();
        }

        function closeProjectModal() {
            document.getElementById('projectModal').classList.add('hidden');
        }

        // Close modal on escape key and navigate photos with Left/Right arrows
        window.addEventListener('keydown', (e) => {
            const modalOpen = !document.getElementById('projectModal').classList.contains('hidden');
            if (!modalOpen) return;
            if (e.key === 'Escape') closeProjectModal();
            if (e.key === 'ArrowRight') stepModalGallery(1);
            if (e.key === 'ArrowLeft') stepModalGallery(-1);
        });

        // AJAX Form Submission
        const contactForm = document.getElementById('contactForm');
        const contactAlert = document.getElementById('contactAlert');
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');

        contactForm?.addEventListener('submit', async (e) => {
            e.preventDefault();

            btnText.textContent = 'Mengirim Pesan...';
            submitBtn.disabled = true;

            const formData = new FormData(contactForm);

            try {
                const response = await fetch(contactForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    contactAlert.className = 'p-4 rounded-2xl border text-sm font-medium bg-emerald-950/80 border-emerald-500/40 text-emerald-200 block mb-6';
                    contactAlert.innerHTML = `
                        <div class="flex items-center gap-2">
                            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-400"></i>
                            <span>${data.message || 'Pesan berhasil dikirim!'}</span>
                        </div>
                    `;
                    contactForm.reset();
                } else {
                    contactAlert.className = 'p-4 rounded-2xl border text-sm font-medium bg-red-950/80 border-red-500/40 text-red-200 block mb-6';
                    contactAlert.innerHTML = `
                        <div class="flex items-center gap-2">
                            <i data-lucide="alert-circle" class="w-5 h-5 text-red-400"></i>
                            <span>Terjadi kesalahan saat mengirim pesan. Pastikan semua kolom terisi dengan benar.</span>
                        </div>
                    `;
                }
            } catch (err) {
                // Fallback normal submit if JS fetch fails
                contactForm.submit();
                return;
            } finally {
                btnText.textContent = 'Kirim Pesan Sekarang';
                submitBtn.disabled = false;
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
