<!doctype html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $site->site_name }} — {{ $site->site_subtitle }}</title>
    <link rel="icon" href="{{ $site->favicon_url }}">
    <meta name="description"
        content="{{ $site->hero_description }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-zinc-950 text-zinc-100 font-sans antialiased overflow-x-hidden selection:bg-red-600 selection:text-white">

    <!-- SCROLL PROGRESS BAR -->
    <div class="fixed top-0 left-0 right-0 z-50 h-[3px] bg-zinc-900/80">
        <div id="scroll-progress"
            class="h-full w-0 bg-gradient-to-r from-red-700 via-red-500 to-amber-400 transition-[width] duration-75">
        </div>
    </div>

    <!-- NAVBAR -->
    <header id="main-navbar"
        class="fixed top-[3px] inset-x-0 z-40 border-b border-white/10 bg-transparent transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand -->
                <a href="#beranda" class="flex items-center gap-3 group">
                    <img src="{{ $site->logo_light_url }}" alt="{{ $site->site_name }}"
                        class="h-10 sm:h-11 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                </a>

                <!-- Desktop Mega Menu Nav -->
                <nav class="hidden lg:flex items-center gap-2 text-xs font-bold tracking-[0.16em] uppercase text-zinc-200">
                    <!-- Mega Menu 1: Turnamen -->
                    <div class="relative" data-mega-group>
                        <button type="button" data-mega-trigger="turnamen" aria-expanded="false"
                            class="px-4 py-2.5 inline-flex items-center gap-1.5 hover:text-red-500 transition-colors cursor-pointer">
                            <span>Turnamen</span>
                            <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="square" d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div data-mega-panel="turnamen"
                            class="hidden absolute left-0 top-full pt-3 w-[640px] z-50">
                            <div class="bg-zinc-950/98 backdrop-blur-xl border border-red-600/40 shadow-2xl shadow-black/90 p-6 grid grid-cols-12 gap-6">
                                <div class="col-span-4 space-y-1">
                                    <div class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-red-500 pb-2 border-b border-zinc-800 mb-2">Profil</div>
                                    <a href="#tentang" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                        <div class="text-xs font-bold text-white normal-case tracking-normal">Tentang Turnamen</div>
                                        <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">Visi, misi &amp; sportivitas</div>
                                    </a>
                                    <a href="#tokoh" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                        <div class="text-xs font-bold text-white normal-case tracking-normal">Tokoh &amp; Pejabat</div>
                                        <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">Sambutan &amp; penyelenggara</div>
                                    </a>
                                    <a href="#keunggulan" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                        <div class="text-xs font-bold text-white normal-case tracking-normal">Keunggulan</div>
                                        <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">Hadiah &amp; standar nasional</div>
                                    </a>
                                </div>
                                <div class="col-span-4 space-y-1">
                                    <div class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-red-500 pb-2 border-b border-zinc-800 mb-2">Pendaftaran</div>
                                    <a href="#timeline" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                        <div class="text-xs font-bold text-white normal-case tracking-normal">Timeline Kompetisi</div>
                                        <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">Jadwal tahapan resmi</div>
                                    </a>
                                    <a href="#alur" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                        <div class="text-xs font-bold text-white normal-case tracking-normal">Alur Pendaftaran</div>
                                        <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">4 langkah daftar tim</div>
                                    </a>
                                    <a href="#faq" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                        <div class="text-xs font-bold text-white normal-case tracking-normal">FAQ Pendaftaran</div>
                                        <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">Pertanyaan umum peserta</div>
                                    </a>
                                </div>
                                <div class="col-span-4 bg-gradient-to-b from-red-950/80 to-zinc-900 border border-red-600/30 p-4 flex flex-col justify-between">
                                    <div>
                                        <span class="px-2 py-0.5 bg-red-600 text-white text-[9px] font-extrabold uppercase tracking-[0.2em]">Edisi 2026</span>
                                        <div class="font-display text-lg font-bold uppercase text-white mt-2 leading-tight">{{ $site->site_name }}</div>
                                        <p class="text-[11px] text-zinc-300 normal-case tracking-normal font-normal mt-1.5 leading-relaxed">
                                            Daftarkan tim daerahmu dan pantau verifikasi berkas secara digital.
                                        </p>
                                    </div>
                                    <a href="{{ auth()->check() ? (auth()->user()->hasRole('admin') ? '/admin' : '/admin/my-team') : '/admin/register' }}"
                                        class="mt-4 block text-center py-2 bg-red-600 hover:bg-red-500 text-white text-[10px] font-extrabold uppercase tracking-[0.18em] transition-colors">
                                        {{ auth()->check() && ! auth()->user()->hasRole('admin') ? 'Dasbor Tim Saya' : (auth()->check() ? 'Buka Dasbor' : 'Daftar Sekarang') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mega Menu 2: Pertandingan -->
                    <div class="relative" data-mega-group>
                        <button type="button" data-mega-trigger="pertandingan" aria-expanded="false"
                            class="px-4 py-2.5 inline-flex items-center gap-1.5 hover:text-red-500 transition-colors cursor-pointer">
                            <span>Pertandingan</span>
                            <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="square" d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div data-mega-panel="pertandingan"
                            class="hidden absolute left-1/2 -translate-x-1/2 top-full pt-3 w-[640px] z-50">
                            <div class="bg-zinc-950/98 backdrop-blur-xl border border-red-600/40 shadow-2xl shadow-black/90 p-6 grid grid-cols-12 gap-6">
                                <div class="col-span-4 space-y-1">
                                    <div class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-red-500 pb-2 border-b border-zinc-800 mb-2">Match Center</div>
                                    <a href="#pertandingan" data-open-match-tab="bracket" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                        <div class="text-xs font-bold text-white normal-case tracking-normal">Bagan Turnamen</div>
                                        <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">Fase gugur &amp; auto-advance</div>
                                    </a>
                                    <a href="#pertandingan" data-open-match-tab="standings" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                        <div class="text-xs font-bold text-white normal-case tracking-normal">Klasemen Grup</div>
                                        <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">Poin &amp; selisih gol otomatis</div>
                                    </a>
                                    <a href="#pertandingan" data-open-match-tab="history" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                        <div class="text-xs font-bold text-white normal-case tracking-normal">Riwayat &amp; Jadwal</div>
                                        <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">Skor LIVE, jadwal &amp; hasil</div>
                                    </a>
                                </div>
                                <div class="col-span-4 space-y-1">
                                    <div class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-red-500 pb-2 border-b border-zinc-800 mb-2">Halaman Penuh</div>
                                    <a href="{{ route('matches.index') }}" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                        <div class="text-xs font-bold text-white normal-case tracking-normal">Semua Pertandingan</div>
                                        <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">Filter kompetisi &amp; status</div>
                                    </a>
                                    <a href="{{ route('teams.directory') }}" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                        <div class="text-xs font-bold text-white normal-case tracking-normal">Direktori Tim Peserta</div>
                                        <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">Daftar skuad terverifikasi</div>
                                    </a>
                                </div>
                                <div class="col-span-4 bg-zinc-900 border border-zinc-800 p-4 flex flex-col justify-between">
                                    <div>
                                        <div class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-amber-400">Statistik Langsung</div>
                                        <div class="font-display text-3xl font-bold text-white mt-2">{{ $totalVerifiedTeams ?? 0 }}</div>
                                        <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal">Tim resmi terverifikasi</div>
                                    </div>
                                    <a href="{{ route('matches.index') }}"
                                        class="mt-4 block text-center py-2 border border-red-600 text-red-400 hover:bg-red-600 hover:text-white text-[10px] font-extrabold uppercase tracking-[0.18em] transition-colors">
                                        Buka Match Center
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mega Menu 3: Informasi -->
                    <div class="relative" data-mega-group>
                        <button type="button" data-mega-trigger="informasi" aria-expanded="false"
                            class="px-4 py-2.5 inline-flex items-center gap-1.5 hover:text-red-500 transition-colors cursor-pointer">
                            <span>Informasi</span>
                            <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="square" d="m6 9 6 6 6-6" />
                            </svg>
                        </button>
                        <div data-mega-panel="informasi"
                            class="hidden absolute right-0 top-full pt-3 w-[440px] z-50">
                            <div class="bg-zinc-950/98 backdrop-blur-xl border border-red-600/40 shadow-2xl shadow-black/90 p-5 space-y-1">
                                <div class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-red-500 pb-2 border-b border-zinc-800 mb-2">Pusat Informasi &amp; Bantuan</div>
                                <a href="#peserta" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                    <div class="text-xs font-bold text-white normal-case tracking-normal">Tim Peserta Terverifikasi</div>
                                    <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">Ringkasan tim resmi dari berbagai daerah</div>
                                </a>
                                <a href="#dokumen" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                    <div class="text-xs font-bold text-white normal-case tracking-normal">Pusat Unduhan &amp; Regulasi</div>
                                    <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">Unduh buku panduan, regulasi &amp; formulir PDF</div>
                                </a>
                                <a href="#kontak" class="block p-2.5 hover:bg-red-600/15 border-l-2 border-transparent hover:border-red-500 transition-all">
                                    <div class="text-xs font-bold text-white normal-case tracking-normal">Kontak &amp; Helpdesk Panitia</div>
                                    <div class="text-[11px] text-zinc-400 normal-case tracking-normal font-normal mt-0.5">WhatsApp resmi, email &amp; alamat sekretariat</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </nav>

                <!-- Auth Actions -->
                <div class="hidden md:flex items-center gap-3">
                    @guest
                        <a href="/admin/login"
                            class="px-5 py-2.5 text-xs font-bold uppercase tracking-[0.16em] text-white border border-white/25 hover:border-red-500 hover:bg-red-600/15 transition-all">
                            Login
                        </a>
                        <a href="/admin/register"
                            class="btn-sharp clip-slant-br px-6 py-2.5 text-xs font-extrabold uppercase tracking-[0.16em] bg-red-600 text-white hover:text-red-700 transition-colors">
                            Daftar Tim
                        </a>
                    @endguest
                    @auth
                        <a href="/admin"
                            class="btn-sharp clip-slant-br px-6 py-2.5 text-xs font-extrabold uppercase tracking-[0.16em] bg-red-600 text-white hover:text-red-700 transition-colors">
                            Dasbor
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-toggle" type="button" aria-label="Toggle Menu"
                    class="lg:hidden inline-flex items-center justify-center w-11 h-11 border border-white/20 text-white hover:border-red-500 hover:bg-red-600/20 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="square" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden bg-zinc-950/98 backdrop-blur-xl border-t border-red-600/30">
            <div class="px-6 py-6 space-y-4">
                <div class="flex flex-col space-y-3 text-sm font-bold uppercase tracking-[0.16em] text-zinc-200">
                    <a href="#tentang" class="py-2 border-b border-zinc-800 hover:text-red-500">Tentang</a>
                    <a href="#tokoh" class="py-2 border-b border-zinc-800 hover:text-red-500">Pejabat</a>
                    <a href="#timeline" class="py-2 border-b border-zinc-800 hover:text-red-500">Timeline</a>
                    <a href="#pertandingan" class="py-2 border-b border-zinc-800 hover:text-red-500">Pertandingan</a>
                    <a href="#peserta" class="py-2 border-b border-zinc-800 hover:text-red-500">Peserta</a>
                    <a href="#dokumen" class="py-2 border-b border-zinc-800 hover:text-red-500">Regulasi</a>
                    <a href="#faq" class="py-2 border-b border-zinc-800 hover:text-red-500">FAQ</a>
                    <a href="#kontak" class="py-2 border-b border-zinc-800 hover:text-red-500">Kontak</a>
                </div>
                <div class="pt-3 flex flex-col gap-3">
                    @guest
                        <a href="/admin/login"
                            class="w-full text-center py-3 text-xs font-bold uppercase tracking-[0.16em] border border-white/25 text-white hover:border-red-500">
                            Login
                        </a>
                        <a href="/admin/register"
                            class="w-full text-center py-3 text-xs font-extrabold uppercase tracking-[0.16em] bg-red-600 text-white">
                            Daftar Tim Sekarang
                        </a>
                    @endguest
                    @auth
                        <a href="/admin"
                            class="w-full text-center py-3 text-xs font-extrabold uppercase tracking-[0.16em] bg-red-600 text-white">
                            Dasbor
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section id="beranda" class="relative min-h-screen flex items-center pt-28 pb-20 lg:pt-32 lg:pb-24 overflow-hidden">
        <!-- Stadium Backdrop + Aggressive Bold Red Grading -->
        <div class="absolute inset-0 z-0">
            <img src="{{ $site->hero_banner_url }}" alt=""
                class="w-full h-full object-cover object-center opacity-30 scale-105">
            <div class="absolute inset-0 bg-gradient-to-r from-zinc-950 via-red-950/90 to-red-900/75"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-zinc-950/70"></div>
            <div class="absolute inset-0 bg-tactical-grid"></div>
        </div>

        <!-- Sharp Diagonal Red Accent Slab -->
        <div class="pointer-events-none absolute -right-24 top-0 bottom-0 w-1/2 bg-gradient-to-b from-red-600/20 via-red-700/10 to-transparent -skew-x-12 border-l border-red-500/25 hidden lg:block">
        </div>

        <!-- Glowing Red Spotlight -->
        <div class="pointer-events-none absolute right-[12%] top-1/4 w-[420px] h-[420px] bg-red-600/30 blur-[130px] animate-pulse-glow">
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-10 items-center">

                <!-- Left: Editorial Sports Typography & CTA -->
                <div class="lg:col-span-7 space-y-7">
                    <div class="reveal inline-flex items-center gap-3 px-4 py-2 bg-red-600/20 border-l-4 border-red-500 backdrop-blur-sm">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex h-2.5 w-2.5 bg-red-500"></span>
                        </span>
                        <span class="text-xs font-extrabold uppercase tracking-[0.22em] text-red-200">
                            {{ $site->edition_label }}
                        </span>
                    </div>

                    <div class="reveal space-y-2" data-delay="80">
                        <p class="font-display text-lg sm:text-xl uppercase tracking-[0.28em] text-amber-400 font-semibold">
                            {{ $site->site_subtitle }}
                        </p>
                        <h1 class="font-display text-6xl sm:text-7xl lg:text-8xl font-bold uppercase leading-[0.92] tracking-tight text-white">
                            {{ $site->hero_title }}
                            <span class="block text-transparent bg-clip-text bg-gradient-to-r from-red-500 via-red-400 to-amber-400">
                                {{ $site->hero_highlight }}
                            </span>
                        </h1>
                    </div>

                    <p class="reveal text-base sm:text-lg text-zinc-300 max-w-xl leading-relaxed border-l-2 border-white/15 pl-5"
                        data-delay="160">
                        {{ $site->hero_description }}
                    </p>

                    <div class="reveal flex flex-wrap items-center gap-4 pt-2" data-delay="240">
                        <a href="{{ auth()->check() ? (auth()->user()->hasRole('admin') ? '/admin' : '/admin/my-team') : '/admin/register' }}"
                            class="btn-sharp clip-slant-br inline-flex items-center gap-3 px-8 py-4 bg-red-600 text-white hover:text-red-700 font-extrabold text-sm uppercase tracking-[0.16em] shadow-lg shadow-red-900/50 transition-colors">
                            <span>{{ auth()->check() && ! auth()->user()->hasRole('admin') ? 'Dasbor Tim Saya' : (auth()->check() ? 'Buka Dasbor Admin' : 'Daftarkan Tim Sekarang') }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="square" d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </a>

                        <a href="#alur"
                            class="inline-flex items-center gap-3 px-7 py-4 border border-white/25 bg-white/5 hover:bg-white/10 hover:border-red-500 text-white font-bold text-sm uppercase tracking-[0.16em] transition-all">
                            <span>Alur Pendaftaran</span>
                        </a>
                    </div>

                    <!-- Sharp Mini Metrics -->
                    <div class="reveal grid grid-cols-3 gap-4 pt-6 border-t border-white/10 max-w-xl" data-delay="320">
                        <div>
                            <div class="font-display text-3xl sm:text-4xl font-bold text-white" data-counter="{{ $site->stat_regions }}" data-suffix="+">0</div>
                            <div class="text-[11px] uppercase tracking-[0.16em] text-zinc-400 font-semibold mt-1">Wilayah / Daerah</div>
                        </div>
                        <div class="border-l border-white/10 pl-4">
                            <div class="font-display text-3xl sm:text-4xl font-bold text-red-500" data-counter="100" data-suffix="%">0</div>
                            <div class="text-[11px] uppercase tracking-[0.16em] text-zinc-400 font-semibold mt-1">Verifikasi Digital</div>
                        </div>
                        <div class="border-l border-white/10 pl-4">
                            <div class="font-display text-3xl sm:text-4xl font-bold text-amber-400">SK</div>
                            <div class="text-[11px] uppercase tracking-[0.16em] text-zinc-400 font-semibold mt-1">Resmi & Otomatis</div>
                        </div>
                    </div>
                </div>

                <!-- Right: DEDICATED SPACE FOR MAIN OFFICIAL / PEJABAT PHOTO -->
                <div class="lg:col-span-5 reveal-right" data-delay="180">
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <!-- Sharp Corner L-Brackets -->
                        <div class="absolute -top-3 -left-3 w-10 h-10 border-t-4 border-l-4 border-red-500 z-20"></div>
                        <div class="absolute -top-3 -right-3 w-10 h-10 border-t-4 border-r-4 border-amber-400 z-20"></div>
                        <div class="absolute -bottom-3 -left-3 w-10 h-10 border-b-4 border-l-4 border-amber-400 z-20"></div>
                        <div class="absolute -bottom-3 -right-3 w-10 h-10 border-b-4 border-r-4 border-red-500 z-20"></div>

                        <!-- Main Official Portrait Frame -->
                        <div class="relative aspect-[4/5] bg-gradient-to-b from-red-950/90 via-zinc-900 to-zinc-950 border border-white/15 overflow-hidden shadow-2xl shadow-black/80 group">
                            <div class="absolute inset-0 bg-stripes-red opacity-40"></div>
                            <div class="absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-red-600/15"></div>

                            @if ($heroOfficial?->photo_url)
                                <img src="{{ $heroOfficial->photo_url }}"
                                    alt="{{ $heroOfficial->name }}"
                                    class="relative z-10 w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-105">
                            @else
                                <div class="relative z-10 w-full h-full flex flex-col items-center justify-center p-8 text-center">
                                    <div class="w-36 h-36 sm:w-44 sm:h-44 border-2 border-dashed border-red-500/60 bg-zinc-950/60 flex items-center justify-center mb-6 animate-float-sharp">
                                        <svg class="w-20 h-20 text-red-500/50" fill="none" stroke="currentColor" stroke-width="1.25" viewBox="0 0 24 24">
                                            <path stroke-linecap="square" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.5-1.632Z" />
                                        </svg>
                                    </div>
                                    <span class="px-3 py-1 bg-red-600 text-white text-[10px] font-extrabold uppercase tracking-[0.22em] mb-3">
                                        Ruang Foto Pejabat Utama
                                    </span>
                                    <p class="text-xs text-zinc-400 max-w-xs leading-relaxed">
                                        Tambahkan foto Pejabat Utama melalui Panel Admin → Pengaturan Website → Foto &amp; Identitas Pejabat.
                                    </p>
                                </div>
                            @endif

                            <!-- Bottom Official Nameplate -->
                            <div class="absolute inset-x-0 bottom-0 z-20 p-5 bg-gradient-to-t from-zinc-950 via-zinc-950/95 to-transparent border-t border-red-600/40">
                                <div class="flex items-end justify-between gap-4">
                                    <div>
                                        <div class="text-[10px] font-bold uppercase tracking-[0.22em] text-red-500">
                                            {{ $heroOfficial?->position ?? 'Pelindung / Tokoh Utama' }}
                                        </div>
                                        <div class="font-display text-xl sm:text-2xl font-bold uppercase tracking-wide text-white mt-0.5">
                                            {{ $heroOfficial?->name ?? 'Nama Pejabat Utama' }}
                                        </div>
                                        <div class="text-xs text-zinc-400">
                                            {{ $heroOfficial?->organization ?? $site->organizer_name }}
                                        </div>
                                    </div>
                                    <img src="https://flagcdn.com/w40/id.png" alt="Indonesia"
                                        class="w-8 h-auto border border-white/20 shrink-0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- BROADCAST MARQUEE TICKER -->
    <div class="relative z-20 bg-red-600 border-y border-red-400/40 py-3.5 overflow-hidden select-none">
        <div class="animate-marquee font-display text-base sm:text-lg font-bold uppercase tracking-[0.24em] text-white">
            @for ($i = 0; $i < 2; $i++)
                <div class="flex items-center gap-10 pr-10">
                    @foreach ($site->marquee_items as $item)
                        <span>{{ $item }}</span>
                        <span class="text-amber-300">◆</span>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    <!-- ABOUT SECTION -->
    <section id="tentang" class="relative py-24 lg:py-32 bg-zinc-950 overflow-hidden">
        <div class="absolute inset-0 bg-tactical-grid opacity-60 pointer-events-none"></div>
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-12 items-end mb-16">
                <div class="lg:col-span-7 reveal-left">
                    <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-red-500 mb-4">
                        <span class="w-8 h-[2px] bg-red-600"></span>
                        <span>Tentang Turnamen</span>
                    </div>
                    <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold uppercase leading-[0.98] text-white">
                        {{ $site->about_title }}
                    </h2>
                </div>
                <div class="lg:col-span-5 reveal-right">
                    <p class="text-zinc-400 text-base sm:text-lg leading-relaxed">
                        {{ $site->about_description }}
                    </p>
                </div>
            </div>

            <!-- Sharp Editorial Feature Strip -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 border-t border-l border-zinc-800">
                <div class="reveal p-8 border-r border-b border-zinc-800 bg-zinc-900/40 hover:bg-red-950/30 transition-colors group" data-delay="0">
                    <div class="font-display text-5xl font-bold text-red-600/40 group-hover:text-red-500 transition-colors mb-5">01</div>
                    <h3 class="font-display text-xl font-bold uppercase tracking-wide text-white mb-2">Kompetisi Resmi</h3>
                    <p class="text-sm text-zinc-400 leading-relaxed">
                        Format pertandingan berstandar nasional dengan regulasi ketat dan perangkat pertandingan profesional.
                    </p>
                </div>
                <div class="reveal p-8 border-r border-b border-zinc-800 bg-zinc-900/40 hover:bg-red-950/30 transition-colors group" data-delay="80">
                    <div class="font-display text-5xl font-bold text-red-600/40 group-hover:text-red-500 transition-colors mb-5">02</div>
                    <h3 class="font-display text-xl font-bold uppercase tracking-wide text-white mb-2">Data Terverifikasi</h3>
                    <p class="text-sm text-zinc-400 leading-relaxed">
                        Pendaftaran tim, staf, dan pemain berbasis NIK serta verifikasi dokumen secara transparan di portal online.
                    </p>
                </div>
                <div class="reveal p-8 border-r border-b border-zinc-800 bg-zinc-900/40 hover:bg-red-950/30 transition-colors group" data-delay="160">
                    <div class="font-display text-5xl font-bold text-red-600/40 group-hover:text-red-500 transition-colors mb-5">03</div>
                    <h3 class="font-display text-xl font-bold uppercase tracking-wide text-white mb-2">SK Digital Instan</h3>
                    <p class="text-sm text-zinc-400 leading-relaxed">
                        Setelah tim, seluruh staf, dan pemain diverifikasi, Surat Keputusan resmi langsung dapat diunduh.
                    </p>
                </div>
                <div class="reveal p-8 border-r border-b border-zinc-800 bg-zinc-900/40 hover:bg-red-950/30 transition-colors group" data-delay="240">
                    <div class="font-display text-5xl font-bold text-red-600/40 group-hover:text-red-500 transition-colors mb-5">04</div>
                    <h3 class="font-display text-xl font-bold uppercase tracking-wide text-white mb-2">Solidaritas Daerah</h3>
                    <p class="text-sm text-zinc-400 leading-relaxed">
                        Menghubungkan perwakilan tim dari berbagai daerah dalam satu panggung kehormatan olahraga nasional.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- DEDICATED OFFICIALS / PEJABAT SECTION -->
    <section id="tokoh" class="relative py-24 lg:py-32 bg-zinc-900/60 border-y border-zinc-800 overflow-hidden">
        <div class="pointer-events-none absolute -left-32 top-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-red-700/15 blur-[140px]"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
                <div class="reveal-left">
                    <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-red-500 mb-4">
                        <span class="w-8 h-[2px] bg-red-600"></span>
                        <span>Sambutan &amp; Jajaran Penyelenggara</span>
                    </div>
                    <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase text-white leading-none">
                        Tokoh &amp; <span class="text-red-500">Pejabat</span> Soekarno Cup
                    </h2>
                </div>
                <p class="reveal-right text-sm text-zinc-400 max-w-md">
                    Ruang khusus yang disiapkan untuk menampilkan foto resmi pejabat, sambutan pimpinan, serta jajaran
                    panitia pelaksana turnamen.
                </p>
            </div>

            <!-- Featured Leader Greeting Card -->
            <div class="reveal-scale grid lg:grid-cols-12 border border-zinc-800 bg-zinc-950 mb-10 overflow-hidden">
                <!-- Featured Official Photo Slot -->
                <div class="lg:col-span-4 relative min-h-[340px] lg:min-h-[420px] bg-gradient-to-br from-red-950 via-zinc-900 to-zinc-950 border-b lg:border-b-0 lg:border-r border-zinc-800 flex items-center justify-center group overflow-hidden">
                    <div class="absolute inset-0 bg-stripes-red opacity-35"></div>
                    @if ($greetingOfficial?->photo_url)
                        <img src="{{ $greetingOfficial->photo_url }}" alt="{{ $greetingOfficial->name }}"
                            class="relative z-10 w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-105">
                    @else
                        <div class="relative z-10 text-center p-8">
                            <div class="w-28 h-28 mx-auto border-2 border-dashed border-red-500/60 bg-zinc-950/70 flex items-center justify-center mb-4">
                                <svg class="w-12 h-12 text-red-500/60" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="square" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.5-1.632Z" />
                                </svg>
                            </div>
                            <span class="inline-block px-3 py-1 bg-red-600 text-white text-[10px] font-extrabold uppercase tracking-[0.2em]">
                                Slot Foto Sambutan
                            </span>
                            <p class="text-[11px] text-zinc-400 mt-2">Kelola lewat Panel Admin → Pejabat</p>
                        </div>
                    @endif
                </div>

                <!-- Quote Content -->
                <div class="lg:col-span-8 p-8 sm:p-12 lg:p-14 flex flex-col justify-between relative">
                    <div class="font-display text-8xl leading-none text-red-600/25 select-none absolute top-6 right-8">“</div>
                    <div>
                        <span class="inline-block px-3 py-1 bg-red-600/15 border border-red-600/40 text-red-400 text-[11px] font-bold uppercase tracking-[0.2em] mb-6">
                            Sambutan Kehormatan
                        </span>
                        <blockquote class="text-xl sm:text-2xl lg:text-3xl font-semibold text-white leading-snug tracking-tight">
                            “{{ $greetingOfficial?->quote ?: 'Sepak bola bukan sekadar mengejar kemenangan di lapangan hijau, melainkan ruang membangun karakter, disiplin, persaudaraan, dan semangat gotong royong untuk Indonesia Raya.' }}”
                        </blockquote>
                    </div>
                    <div class="mt-8 pt-6 border-t border-zinc-800 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <div class="font-display text-2xl font-bold uppercase tracking-wide text-white">
                                {{ $greetingOfficial?->name ?? 'Nama Pejabat / Pimpinan' }}
                            </div>
                            <div class="text-xs uppercase tracking-[0.18em] text-red-500 font-bold mt-1">
                                {{ $greetingOfficial?->position ?? 'Ketua Umum / Pembina ' . $site->site_name }}
                                @if ($greetingOfficial?->organization)
                                    • {{ $greetingOfficial->organization }}
                                @endif
                            </div>
                        </div>
                        <div class="h-1 w-20 bg-gradient-to-r from-red-600 to-amber-400"></div>
                    </div>
                </div>
            </div>

            <!-- 3-Column Officials Portrait Grid -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @if ($gridOfficials->isNotEmpty())
                    @foreach ($gridOfficials as $idx => $official)
                        <div data-tilt data-delay="{{ ($idx % 3) * 100 }}"
                            class="reveal group relative bg-zinc-950 border border-zinc-800 hover:border-red-600 transition-all duration-300 overflow-hidden">
                            <div class="relative aspect-[3/4] bg-gradient-to-b from-zinc-900 via-zinc-950 to-black flex items-center justify-center overflow-hidden">
                                <div class="absolute inset-0 bg-tactical-grid-red opacity-50 group-hover:opacity-90 transition-opacity"></div>
                                @if ($official->photo_url)
                                    <img src="{{ $official->photo_url }}" alt="{{ $official->name }}"
                                        class="relative z-10 w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-105">
                                @else
                                    <div class="relative z-10 text-center p-6">
                                        <div class="w-24 h-24 mx-auto border border-dashed border-zinc-600 group-hover:border-red-500 bg-zinc-900/80 flex items-center justify-center mb-4 transition-colors">
                                            <svg class="w-11 h-11 text-zinc-600 group-hover:text-red-500 transition-colors" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="square" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.5-1.632Z" />
                                            </svg>
                                        </div>
                                        <span class="px-2.5 py-1 bg-zinc-900 border border-red-600/50 text-red-400 text-[10px] font-bold uppercase tracking-[0.2em]">
                                            Belum Ada Foto
                                        </span>
                                    </div>
                                @endif
                                <div class="absolute inset-x-0 bottom-0 h-1 bg-red-600 scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-300 z-20"></div>
                            </div>

                            <div class="p-6 border-t border-zinc-800">
                                <h3 class="font-display text-xl font-bold uppercase tracking-wide text-white group-hover:text-red-400 transition-colors">
                                    {{ $official->name }}
                                </h3>
                                <p class="text-xs uppercase tracking-[0.16em] text-zinc-400 mt-1 font-semibold">
                                    {{ $official->position }}
                                </p>
                                @if ($official->organization)
                                    <p class="text-[11px] text-zinc-500 mt-1">{{ $official->organization }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    @php
                        $pejabatSlots = [
                            ['tag' => 'Slot Foto Pejabat 01', 'name' => 'Nama Pejabat Pertama', 'role' => 'Ketua Panitia Pelaksana', 'delay' => 0],
                            ['tag' => 'Slot Foto Pejabat 02', 'name' => 'Nama Pejabat Kedua', 'role' => 'Sekretaris Jenderal / Koordinator', 'delay' => 100],
                            ['tag' => 'Slot Foto Pejabat 03', 'name' => 'Nama Pejabat Ketiga', 'role' => 'Penanggung Jawab Turnamen', 'delay' => 200],
                        ];
                    @endphp
                    @foreach ($pejabatSlots as $slot)
                        <div data-tilt data-delay="{{ $slot['delay'] }}"
                            class="reveal group relative bg-zinc-950 border border-zinc-800 hover:border-red-600 transition-all duration-300 overflow-hidden">
                            <div class="relative aspect-[3/4] bg-gradient-to-b from-zinc-900 via-zinc-950 to-black flex items-center justify-center overflow-hidden">
                                <div class="absolute inset-0 bg-tactical-grid-red opacity-50 group-hover:opacity-90 transition-opacity"></div>
                                <div class="relative z-10 text-center p-6">
                                    <div class="w-24 h-24 mx-auto border border-dashed border-zinc-600 group-hover:border-red-500 bg-zinc-900/80 flex items-center justify-center mb-4 transition-colors">
                                        <svg class="w-11 h-11 text-zinc-600 group-hover:text-red-500 transition-colors" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="square" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.5-1.632Z" />
                                        </svg>
                                    </div>
                                    <span class="px-2.5 py-1 bg-zinc-900 border border-red-600/50 text-red-400 text-[10px] font-bold uppercase tracking-[0.2em]">
                                        {{ $slot['tag'] }}
                                    </span>
                                </div>
                                <div class="absolute inset-x-0 bottom-0 h-1 bg-red-600 scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-300"></div>
                            </div>

                            <div class="p-6 border-t border-zinc-800">
                                <h3 class="font-display text-xl font-bold uppercase tracking-wide text-white group-hover:text-red-400 transition-colors">
                                    {{ $slot['name'] }}
                                </h3>
                                <p class="text-xs uppercase tracking-[0.16em] text-zinc-400 mt-1 font-semibold">
                                    {{ $slot['role'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- BENEFITS / BOLD RED HIGHLIGHT SECTION -->
    <section id="keunggulan" class="relative py-24 lg:py-32 bg-gradient-to-br from-red-700 via-red-800 to-red-950 overflow-hidden">
        <div class="absolute inset-0 bg-tactical-grid opacity-30 pointer-events-none"></div>
        <div class="pointer-events-none absolute top-0 right-0 w-96 h-96 bg-amber-400/10 blur-[120px]"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16 reveal">
                <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-amber-300 mb-4">
                    <span class="w-8 h-[2px] bg-amber-300"></span>
                    <span>Mengapa Soekarno Cup</span>
                    <span class="w-8 h-[2px] bg-amber-300"></span>
                </div>
                <h2 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold uppercase text-white leading-none">
                    Panggung Kehormatan <span class="text-amber-300">Sepak Bola Nusantara</span>
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div data-tilt data-delay="0"
                    class="reveal clip-slant-br bg-zinc-950/90 border border-white/15 hover:border-amber-400/70 p-8 sm:p-10 transition-all duration-300">
                    <div class="w-14 h-14 bg-red-600 flex items-center justify-center mb-7">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="square" d="M12 7l3 2.5-1.2 3.5h-3.6L9 9.5 12 7Z" />
                        </svg>
                    </div>
                    <h3 class="font-display text-2xl font-bold uppercase text-white mb-3">Turnamen Nasional</h3>
                    <p class="text-zinc-300 text-sm leading-relaxed">
                        Kompetisi resmi berskala nasional dengan sistem pertandingan profesional, jadwal terukur, dan
                        pengawasan langsung panitia pusat.
                    </p>
                </div>

                <!-- Card 2 -->
                <div data-tilt data-delay="120"
                    class="reveal clip-slant-br bg-zinc-950/90 border border-white/15 hover:border-amber-400/70 p-8 sm:p-10 transition-all duration-300">
                    <div class="w-14 h-14 bg-amber-400 flex items-center justify-center mb-7">
                        <svg class="w-7 h-7 text-zinc-950" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="square" d="M8 21h8m-4-4v4m-5-9a5 5 0 0 0 10 0V4H7v8Zm10-6h3v2a3 3 0 0 1-3 3m-10-5H4v2a3 3 0 0 0 3 3" />
                        </svg>
                    </div>
                    <h3 class="font-display text-2xl font-bold uppercase text-white mb-3">Hadiah &amp; Penghargaan</h3>
                    <p class="text-zinc-300 text-sm leading-relaxed">
                        Piala bergengsi Soekarno Cup, medali, sertifikat resmi, serta penghargaan individu bagi tim,
                        pelatih, dan pemain terbaik.
                    </p>
                </div>

                <!-- Card 3 -->
                <div data-tilt data-delay="240"
                    class="reveal clip-slant-br bg-zinc-950/90 border border-white/15 hover:border-amber-400/70 p-8 sm:p-10 transition-all duration-300">
                    <div class="w-14 h-14 bg-white flex items-center justify-center mb-7">
                        <img src="https://flagcdn.com/w40/id.png" alt="Bendera Indonesia" class="w-8 h-auto border border-zinc-200">
                    </div>
                    <h3 class="font-display text-2xl font-bold uppercase text-white mb-3">Semangat Nasionalisme</h3>
                    <p class="text-zinc-300 text-sm leading-relaxed">
                        Menyatukan pemuda Indonesia dari seluruh penjuru daerah dalam ikatan sportivitas, persatuan,
                        dan nilai-nilai kebangsaan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- COMPETITION TIMELINE SECTION -->
    <section id="timeline" class="relative py-24 lg:py-32 bg-zinc-900/70 border-b border-zinc-800 overflow-hidden">
        <div class="absolute inset-0 bg-tactical-grid opacity-50 pointer-events-none"></div>
        <div class="pointer-events-none absolute right-0 top-1/2 -translate-y-1/2 w-[420px] h-[420px] bg-red-600/15 blur-[130px]"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">
                <div class="reveal-left">
                    <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-red-500 mb-4">
                        <span class="w-8 h-[2px] bg-red-600"></span>
                        <span>Jadwal &amp; Tahapan Resmi</span>
                    </div>
                    <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase text-white leading-none">
                        Timeline <span class="text-red-500">Kompetisi</span>
                    </h2>
                </div>
                <p class="reveal-right text-sm text-zinc-400 max-w-md">
                    Catat setiap tanggal penting mulai dari pendaftaran data tim, verifikasi berkas, hingga persetujuan resmi peserta turnamen.
                </p>
            </div>

            @if (isset($phases) && $phases->isNotEmpty())
                <div class="relative">
                    {{-- Horizontal red rail on desktop --}}
                    <div class="hidden lg:block absolute top-8 left-0 right-0 h-[2px] bg-zinc-800"></div>

                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($phases as $index => $phase)
                            @php
                                $now = now();
                                $start = $phase->start_date?->copy()->startOfDay();
                                $end = $phase->end_date?->copy()->endOfDay();
                                $isOngoing = $start && $end && $now->between($start, $end);
                                $isExpired = $end && $now->gt($end);
                            @endphp

                            <div data-delay="{{ ($index % 4) * 90 }}"
                                class="reveal relative bg-zinc-950 border {{ $isOngoing ? 'border-red-500 shadow-lg shadow-red-950/50' : 'border-zinc-800 hover:border-red-600/60' }} p-6 flex flex-col justify-between transition-all duration-300 group">
                                {{-- Top accent bar --}}
                                <div class="absolute top-0 inset-x-0 h-1 {{ $isOngoing ? 'bg-gradient-to-r from-red-600 via-red-500 to-amber-400' : ($isExpired ? 'bg-zinc-700' : 'bg-red-900/60 group-hover:bg-red-600') }} transition-colors"></div>

                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-5">
                                        <span class="font-display text-3xl font-bold {{ $isOngoing ? 'text-red-500' : 'text-zinc-600 group-hover:text-red-500' }} transition-colors">
                                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>

                                        @if ($isOngoing)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-red-600 text-white text-[10px] font-extrabold uppercase tracking-[0.18em]">
                                                <span class="w-1.5 h-1.5 bg-amber-300 animate-ping"></span>
                                                Berlangsung
                                            </span>
                                        @elseif ($isExpired)
                                            <span class="px-2.5 py-1 bg-zinc-800 text-zinc-400 text-[10px] font-bold uppercase tracking-[0.18em]">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 bg-amber-400/15 border border-amber-400/40 text-amber-300 text-[10px] font-bold uppercase tracking-[0.18em]">
                                                Akan Datang
                                            </span>
                                        @endif
                                    </div>

                                    @if ($phase->competition?->name)
                                        <div class="text-[11px] font-bold uppercase tracking-[0.16em] text-red-400 mb-1.5">
                                            {{ $phase->competition->name }}
                                        </div>
                                    @endif

                                    <h3 class="font-display text-xl font-bold uppercase tracking-wide text-white leading-snug">
                                        {{ $phase->phase_name }}
                                    </h3>

                                    @if ($phase->description)
                                        <p class="text-xs text-zinc-400 mt-2.5 leading-relaxed">
                                            {{ $phase->description }}
                                        </p>
                                    @endif
                                </div>

                                <div class="mt-6 pt-4 border-t border-zinc-800/80 flex items-center gap-2 text-xs font-semibold text-zinc-300">
                                    <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="square" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2Z" />
                                    </svg>
                                    <span>
                                        {{ $phase->start_date?->translatedFormat('d M Y') ?? '-' }}
                                        &mdash;
                                        {{ $phase->end_date?->translatedFormat('d M Y') ?? '-' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="reveal border border-dashed border-zinc-700 bg-zinc-950/70 p-10 text-center">
                    <div class="font-display text-xl font-bold uppercase text-white mb-2">Jadwal Timeline Segera Diumumkan</div>
                    <p class="text-sm text-zinc-400">
                        Tahapan resmi kompetisi akan tampil otomatis di sini setelah diatur melalui Panel Admin → Kelola Kompetisi.
                    </p>
                </div>
            @endif
        </div>
    </section>

    <!-- INTERACTIVE REGISTRATION FLOW SECTION -->
    <section id="alur" class="relative py-24 lg:py-32 bg-zinc-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="reveal max-w-2xl mb-14">
                <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-red-500 mb-4">
                    <span class="w-8 h-[2px] bg-red-600"></span>
                    <span>Alur Pendaftaran Online</span>
                </div>
                <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase text-white leading-none">
                    4 Langkah Menuju <span class="text-red-500">Lapangan Hijau</span>
                </h2>
            </div>

            <div class="grid lg:grid-cols-12 gap-8 items-start">
                <!-- Interactive Step Tabs -->
                <div class="lg:col-span-5 flex flex-col gap-3 reveal-left" role="tablist">
                    <button type="button" role="tab" aria-selected="true" data-step-tab="1"
                        class="text-left p-5 border bg-red-600 text-white border-red-500 transition-all flex items-center justify-between cursor-pointer">
                        <div>
                            <div class="text-[11px] font-extrabold uppercase tracking-[0.2em] opacity-80">Langkah 01</div>
                            <div class="font-display text-xl font-bold uppercase mt-0.5">Buat Akun Tim</div>
                        </div>
                        <span class="font-display text-2xl font-bold">01</span>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-step-tab="2"
                        class="text-left p-5 border bg-zinc-900/80 text-zinc-400 border-zinc-800 hover:border-red-600/50 transition-all flex items-center justify-between cursor-pointer">
                        <div>
                            <div class="text-[11px] font-extrabold uppercase tracking-[0.2em] opacity-80">Langkah 02</div>
                            <div class="font-display text-xl font-bold uppercase mt-0.5">Input Data Tim, Staf &amp; Pemain</div>
                        </div>
                        <span class="font-display text-2xl font-bold">02</span>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-step-tab="3"
                        class="text-left p-5 border bg-zinc-900/80 text-zinc-400 border-zinc-800 hover:border-red-600/50 transition-all flex items-center justify-between cursor-pointer">
                        <div>
                            <div class="text-[11px] font-extrabold uppercase tracking-[0.2em] opacity-80">Langkah 03</div>
                            <div class="font-display text-xl font-bold uppercase mt-0.5">Verifikasi Panitia</div>
                        </div>
                        <span class="font-display text-2xl font-bold">03</span>
                    </button>

                    <button type="button" role="tab" aria-selected="false" data-step-tab="4"
                        class="text-left p-5 border bg-zinc-900/80 text-zinc-400 border-zinc-800 hover:border-red-600/50 transition-all flex items-center justify-between cursor-pointer">
                        <div>
                            <div class="text-[11px] font-extrabold uppercase tracking-[0.2em] opacity-80">Langkah 04</div>
                            <div class="font-display text-xl font-bold uppercase mt-0.5">Unduh SK &amp; Bertanding</div>
                        </div>
                        <span class="font-display text-2xl font-bold">04</span>
                    </button>
                </div>

                <!-- Interactive Step Panels -->
                <div class="lg:col-span-7 reveal-right">
                    <div class="border border-zinc-800 bg-zinc-900/50 p-8 sm:p-10 min-h-[340px] flex flex-col justify-between relative overflow-hidden">
                        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-red-600 via-red-500 to-amber-400"></div>

                        <div data-step-panel="1" class="space-y-5">
                            <span class="text-xs font-extrabold uppercase tracking-[0.22em] text-red-500">Langkah 01 • Registrasi</span>
                            <h3 class="font-display text-3xl font-bold uppercase text-white">Daftarkan Akun Penanggung Jawab Tim</h3>
                            <p class="text-zinc-300 leading-relaxed">
                                Penanggung jawab atau manajer tim membuat akun melalui halaman registrasi resmi. Satu
                                akun mengelola seluruh data profil tim, jajaran ofisial/staf, dan skuad pemain.
                            </p>
                            <ul class="space-y-2.5 text-sm text-zinc-300 pt-2">
                                <li class="flex items-center gap-3"><span class="w-2 h-2 bg-red-500"></span>Isi nama penanggung jawab, email aktif, dan kata sandi.</li>
                                <li class="flex items-center gap-3"><span class="w-2 h-2 bg-red-500"></span>Akses langsung ke dasbor manajemen tim.</li>
                            </ul>
                        </div>

                        <div data-step-panel="2" class="hidden space-y-5">
                            <span class="text-xs font-extrabold uppercase tracking-[0.22em] text-red-500">Langkah 02 • Kelengkapan Data</span>
                            <h3 class="font-display text-3xl font-bold uppercase text-white">Lengkapi Profil Tim, Staf &amp; Skuad Pemain</h3>
                            <p class="text-zinc-300 leading-relaxed">
                                Masukkan nama tim, asal daerah, data staf/pelatih, serta daftar pemain lengkap dengan
                                NIK, nomor punggung, dan berkas pendukung yang dipersyaratkan.
                            </p>
                            <ul class="space-y-2.5 text-sm text-zinc-300 pt-2">
                                <li class="flex items-center gap-3"><span class="w-2 h-2 bg-red-500"></span>Upload dokumen identitas &amp; foto pemain secara digital.</li>
                                <li class="flex items-center gap-3"><span class="w-2 h-2 bg-red-500"></span>Pantau status kelengkapan data secara real-time.</li>
                            </ul>
                        </div>

                        <div data-step-panel="3" class="hidden space-y-5">
                            <span class="text-xs font-extrabold uppercase tracking-[0.22em] text-red-500">Langkah 03 • Validasi</span>
                            <h3 class="font-display text-3xl font-bold uppercase text-white">Proses Verifikasi oleh Panitia Resmi</h3>
                            <p class="text-zinc-300 leading-relaxed">
                                Tim admin liga akan memeriksa kesesuaian data tim, seluruh staf, dan seluruh pemain.
                                Jika ada catatan perbaikan, notifikasi dan catatan verifikasi langsung muncul di dasbor.
                            </p>
                            <ul class="space-y-2.5 text-sm text-zinc-300 pt-2">
                                <li class="flex items-center gap-3"><span class="w-2 h-2 bg-red-500"></span>Transparansi status verifikasi Tim, Staf, dan Pemain.</li>
                                <li class="flex items-center gap-3"><span class="w-2 h-2 bg-red-500"></span>Data terkunci aman setelah dinyatakan terverifikasi.</li>
                            </ul>
                        </div>

                        <div data-step-panel="4" class="hidden space-y-5">
                            <span class="text-xs font-extrabold uppercase tracking-[0.22em] text-red-500">Langkah 04 • Resmi Bertanding</span>
                            <h3 class="font-display text-3xl font-bold uppercase text-white">Unduh Surat Keputusan &amp; Siap Bertanding</h3>
                            <p class="text-zinc-300 leading-relaxed">
                                Begitu Tim, seluruh Staf, dan seluruh Pemain berstatus terverifikasi, tombol unduh Surat
                                Keputusan (PDF) otomatis aktif di halaman <strong>Tim Saya</strong>.
                            </p>
                            <ul class="space-y-2.5 text-sm text-zinc-300 pt-2">
                                <li class="flex items-center gap-3"><span class="w-2 h-2 bg-red-500"></span>Unduh SK Resmi format PDF kapan saja.</li>
                                <li class="flex items-center gap-3"><span class="w-2 h-2 bg-red-500"></span>Tim resmi terdaftar dalam daftar peserta Soekarno Cup.</li>
                            </ul>
                        </div>

                        <div class="pt-8 mt-8 border-t border-zinc-800 flex items-center justify-between">
                            <span class="text-xs text-zinc-400">Siap memulai pendaftaran tim Anda?</span>
                            <a href="{{ auth()->check() ? (auth()->user()->hasRole('admin') ? '/admin' : '/admin/my-team') : '/admin/register' }}"
                                class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-[0.18em] text-red-500 hover:text-amber-400 transition-colors">
                                <span>Mulai Sekarang</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="square" d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MATCH CENTER: TABBED BRACKET, STANDINGS & MATCH HISTORY -->
    <section id="pertandingan" class="relative py-24 bg-zinc-950 border-b border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                <div class="reveal-left">
                    <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-red-500 mb-4">
                        <span class="w-8 h-[2px] bg-red-600"></span>
                        <span>Match Center</span>
                    </div>
                    <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase text-white leading-none">
                        Bagan, Klasemen &amp; <span class="text-red-500">Pertandingan</span>
                    </h2>
                </div>
                <div class="reveal-right">
                    <a href="{{ route('matches.index') }}"
                        class="btn-sharp clip-slant-br inline-flex items-center gap-2.5 px-6 py-3 bg-red-600 text-white hover:text-red-700 text-xs font-extrabold uppercase tracking-[0.18em] transition-colors">
                        <span>Buka Match Center Penuh</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="square" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- 3-Tab Switcher --}}
            <div class="reveal flex flex-wrap items-center gap-2 mb-8 pb-4 border-b border-zinc-800" role="tablist">
                <button type="button" role="tab" aria-selected="true" data-match-tab="bracket"
                    class="px-5 py-3 border bg-red-600 text-white border-red-500 text-xs font-extrabold uppercase tracking-[0.18em] transition-all cursor-pointer">
                    Bagan Turnamen
                </button>
                <button type="button" role="tab" aria-selected="false" data-match-tab="standings"
                    class="px-5 py-3 border bg-zinc-900/80 text-zinc-400 border-zinc-800 hover:border-red-600/50 hover:text-white text-xs font-extrabold uppercase tracking-[0.18em] transition-all cursor-pointer">
                    Klasemen Grup
                </button>
                <button type="button" role="tab" aria-selected="false" data-match-tab="history"
                    class="px-5 py-3 border bg-zinc-900/80 text-zinc-400 border-zinc-800 hover:border-red-600/50 hover:text-white text-xs font-extrabold uppercase tracking-[0.18em] transition-all cursor-pointer">
                    Riwayat &amp; Jadwal ({{ isset($latestMatches) ? $latestMatches->count() : 0 }})
                </button>
            </div>

            {{-- TAB 1: BRACKET --}}
            <div data-match-panel="bracket" class="reveal">
                @include('partials.tournament-bracket', ['bracketRounds' => $bracketRounds ?? []])
            </div>

            {{-- TAB 2: KLASEMEN GRUP --}}
            <div data-match-panel="standings" class="hidden space-y-6">
                @if (! empty($standings))
                    <div class="grid lg:grid-cols-2 gap-6">
                        @foreach ($standings as $groupName => $rows)
                            <div class="bg-zinc-900/60 border border-zinc-800 overflow-hidden">
                                <div class="px-5 py-3.5 bg-gradient-to-r from-red-700 to-red-900 flex items-center justify-between">
                                    <h3 class="font-display text-lg font-bold uppercase tracking-wider text-white">{{ $groupName }}</h3>
                                    <span class="text-[10px] uppercase tracking-widest text-amber-300 font-bold">{{ count($rows) }} Tim</span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left text-xs">
                                        <thead class="bg-zinc-950 text-[10px] uppercase tracking-wider text-zinc-400 border-b border-zinc-800">
                                            <tr>
                                                <th class="px-3 py-2.5 text-center w-9">#</th>
                                                <th class="px-3 py-2.5">Tim</th>
                                                <th class="px-2 py-2.5 text-center" title="Main">M</th>
                                                <th class="px-2 py-2.5 text-center" title="Menang">W</th>
                                                <th class="px-2 py-2.5 text-center" title="Seri">S</th>
                                                <th class="px-2 py-2.5 text-center" title="Kalah">K</th>
                                                <th class="px-2 py-2.5 text-center" title="Selisih Gol">SG</th>
                                                <th class="px-3 py-2.5 text-center text-amber-400">Pts</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-zinc-800">
                                            @foreach ($rows as $pos => $row)
                                                <tr class="{{ $pos < 2 ? 'bg-red-950/20' : '' }} hover:bg-zinc-900">
                                                    <td class="px-3 py-2.5 text-center font-display font-bold {{ $pos < 2 ? 'text-amber-400' : 'text-zinc-400' }}">{{ $pos + 1 }}</td>
                                                    <td class="px-3 py-2.5 font-bold text-white">{{ $row['team_name'] }}</td>
                                                    <td class="px-2 py-2.5 text-center text-zinc-300">{{ $row['played'] }}</td>
                                                    <td class="px-2 py-2.5 text-center text-emerald-400 font-semibold">{{ $row['won'] }}</td>
                                                    <td class="px-2 py-2.5 text-center text-zinc-400">{{ $row['drawn'] }}</td>
                                                    <td class="px-2 py-2.5 text-center text-red-400">{{ $row['lost'] }}</td>
                                                    <td class="px-2 py-2.5 text-center font-semibold {{ $row['gd'] > 0 ? 'text-emerald-400' : ($row['gd'] < 0 ? 'text-red-400' : 'text-zinc-400') }}">
                                                        {{ $row['gd'] > 0 ? '+' . $row['gd'] : $row['gd'] }}
                                                    </td>
                                                    <td class="px-3 py-2.5 text-center font-display text-base font-bold text-amber-400">{{ $row['points'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="border border-dashed border-zinc-700 bg-zinc-900/40 p-10 text-center">
                        <div class="font-display text-xl font-bold uppercase text-white mb-2">Klasemen Belum Tersedia</div>
                        <p class="text-sm text-zinc-400">Klasemen grup akan tampil otomatis setelah ada pertandingan fase grup berstatus Selesai.</p>
                    </div>
                @endif
            </div>

            {{-- TAB 3: RIWAYAT & JADWAL PERTANDINGAN --}}
            <div data-match-panel="history" class="hidden">
                @if (isset($latestMatches) && $latestMatches->isNotEmpty())
                    <div class="grid md:grid-cols-2 gap-5">
                        @foreach ($latestMatches as $match)
                            <div class="bg-zinc-900/60 border {{ $match->status === 'live' ? 'border-red-500' : 'border-zinc-800 hover:border-red-600/60' }} p-6 transition-colors">
                                <div class="flex items-center justify-between gap-2 pb-3 border-b border-zinc-800 text-[11px]">
                                    <span class="font-bold uppercase tracking-[0.14em] text-zinc-400">
                                        {{ $match->group_name ?: ($match->competition?->name ?? 'Turnamen') }}
                                        @if ($match->round_name) • {{ $match->round_name }} @endif
                                    </span>
                                    @if ($match->status === 'live')
                                        <span class="px-2 py-0.5 bg-red-600 text-white font-extrabold uppercase tracking-widest">LIVE</span>
                                    @elseif ($match->status === 'finished')
                                        <span class="px-2 py-0.5 bg-emerald-600/20 text-emerald-400 font-bold uppercase">Selesai</span>
                                    @else
                                        <span class="px-2 py-0.5 bg-zinc-800 text-zinc-300 font-bold uppercase">Terjadwal</span>
                                    @endif
                                </div>
                                <div class="py-5 grid grid-cols-11 items-center gap-2">
                                    <div class="col-span-4 text-right font-display text-lg sm:text-xl font-bold uppercase text-white leading-tight">
                                        {{ $match->homeTeam?->name ?? 'TBD' }}
                                    </div>
                                    <div class="col-span-3 flex justify-center">
                                        <div class="px-3 py-1.5 bg-zinc-950 border border-red-600/50 font-display text-xl font-bold text-white">
                                            @if ($match->home_score !== null && $match->away_score !== null)
                                                {{ $match->home_score }} <span class="text-red-500">:</span> {{ $match->away_score }}
                                            @else
                                                VS
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-span-4 text-left font-display text-lg sm:text-xl font-bold uppercase text-white leading-tight">
                                        {{ $match->awayTeam?->name ?? 'TBD' }}
                                    </div>
                                </div>
                                <div class="pt-3 border-t border-zinc-800/80 flex items-center justify-between text-xs text-zinc-400">
                                    <span>{{ $match->match_date?->translatedFormat('d M Y • H:i') }} WIB</span>
                                    <span class="text-zinc-300 font-semibold">{{ $match->venue ?: 'Stadion TBA' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="border border-dashed border-zinc-700 bg-zinc-900/40 p-10 text-center">
                        <div class="font-display text-xl font-bold uppercase text-white mb-2">Belum Ada Riwayat Pertandingan</div>
                        <p class="text-sm text-zinc-400">Jadwal dan hasil pertandingan akan tampil di sini setelah diatur panitia.</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- PUBLIC VERIFIED TEAMS SHOWCASE -->
    <section id="peserta" class="relative py-24 bg-zinc-950 border-b border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div class="reveal-left">
                    <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-red-500 mb-4">
                        <span class="w-8 h-[2px] bg-red-600"></span>
                        <span>Peserta Resmi</span>
                    </div>
                    <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase text-white leading-none">
                        Tim Peserta <span class="text-red-500">Terverifikasi</span>
                    </h2>
                </div>
                <div class="reveal-right flex items-center gap-4">
                    <a href="{{ route('teams.directory') }}"
                        class="btn-sharp clip-slant-br inline-flex items-center gap-2.5 px-6 py-3 bg-red-600 text-white hover:text-red-700 text-xs font-extrabold uppercase tracking-[0.18em] transition-colors">
                        <span>Lihat Semua ({{ $totalVerifiedTeams ?? 0 }} Tim)</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="square" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>
                </div>
            </div>

            @if (isset($verifiedTeams) && $verifiedTeams->isNotEmpty())
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($verifiedTeams as $idx => $team)
                        <a href="{{ route('teams.directory', ['q' => $team->name]) }}" data-delay="{{ ($idx % 3) * 80 }}"
                            class="reveal group block p-6 bg-zinc-900/50 border border-zinc-800 hover:border-red-600 transition-all">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <span class="inline-flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-[0.2em] text-emerald-400">
                                        <span class="w-1.5 h-1.5 bg-emerald-400"></span>
                                        Terverifikasi
                                    </span>
                                    <h3 class="font-display text-2xl font-bold uppercase text-white group-hover:text-red-400 transition-colors mt-1">
                                        {{ $team->name }}
                                    </h3>
                                    <p class="text-xs uppercase tracking-[0.14em] text-zinc-400 mt-1">
                                        {{ $team->asal_daerah }}
                                    </p>
                                </div>
                                <span class="text-zinc-600 group-hover:text-red-500 transition-colors">→</span>
                            </div>
                            <div class="mt-5 pt-4 border-t border-zinc-800 flex items-center gap-4 text-xs text-zinc-300 font-semibold">
                                <span>{{ $team->verified_players_count }} Pemain</span>
                                <span class="text-zinc-700">•</span>
                                <span>{{ $team->verified_staffs_count }} Official</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="reveal border border-dashed border-zinc-700 bg-zinc-900/40 p-10 text-center">
                    <div class="font-display text-xl font-bold uppercase text-white mb-2">Daftar Tim Resmi Segera Tampil</div>
                    <p class="text-sm text-zinc-400">
                        Tim yang telah dinyatakan terverifikasi oleh panitia akan tampil otomatis di direktori peserta resmi ini.
                    </p>
                </div>
            @endif
        </div>
    </section>

    <!-- DOWNLOAD CENTER / REGULASI & DOKUMEN -->
    <section id="dokumen" class="relative py-24 bg-zinc-900/50 border-b border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div class="reveal-left">
                    <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-red-500 mb-4">
                        <span class="w-8 h-[2px] bg-red-600"></span>
                        <span>Pusat Unduhan Resmi</span>
                    </div>
                    <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase text-white leading-none">
                        Regulasi &amp; <span class="text-red-500">Dokumen Turnamen</span>
                    </h2>
                </div>
                <p class="reveal-right text-sm text-zinc-400 max-w-md">
                    Unduh buku panduan, regulasi resmi, serta format berkas administrasi yang dibutuhkan untuk pendaftaran tim.
                </p>
            </div>

            @if (isset($documents) && $documents->isNotEmpty())
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($documents as $idx => $doc)
                        <div data-delay="{{ ($idx % 3) * 80 }}"
                            class="reveal bg-zinc-950 border border-zinc-800 hover:border-red-600 transition-colors p-6 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-4">
                                    <span class="px-2.5 py-1 bg-red-600/20 border border-red-600/40 text-red-400 text-[10px] font-extrabold uppercase tracking-[0.18em]">
                                        {{ $doc->category_label }}
                                    </span>
                                    <span class="text-[11px] font-mono font-bold text-zinc-500">
                                        {{ $doc->file_extension }}@if ($doc->file_size_formatted) • {{ $doc->file_size_formatted }}@endif
                                    </span>
                                </div>
                                <h3 class="font-display text-xl font-bold uppercase text-white leading-snug">
                                    {{ $doc->title }}
                                </h3>
                                @if ($doc->description)
                                    <p class="text-xs text-zinc-400 mt-2 leading-relaxed">{{ $doc->description }}</p>
                                @endif
                            </div>

                            <div class="mt-6 pt-4 border-t border-zinc-800 flex items-center justify-between gap-3">
                                <span class="text-[11px] text-zinc-500">{{ number_format($doc->download_count) }}× diunduh</span>
                                <a href="{{ route('documents.download', $doc) }}"
                                    class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-500 text-white text-xs font-extrabold uppercase tracking-[0.16em] transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="square" d="M12 4v12m0 0-4-4m4 4 4-4M4 20h16" />
                                    </svg>
                                    <span>Unduh</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="reveal border border-dashed border-zinc-700 bg-zinc-950/70 p-10 text-center">
                    <div class="font-display text-xl font-bold uppercase text-white mb-2">Dokumen Regulasi Segera Tersedia</div>
                    <p class="text-sm text-zinc-400">
                        Admin dapat mengunggah buku panduan &amp; regulasi PDF melalui Panel Admin → Pengaturan Website → Dokumen &amp; Regulasi.
                    </p>
                </div>
            @endif
        </div>
    </section>

    <!-- FAQ ACCORDION SECTION -->
    <section id="faq" class="py-24 bg-zinc-900/40 border-t border-zinc-800">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14 reveal">
                <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-red-500 mb-4">
                    <span class="w-8 h-[2px] bg-red-600"></span>
                    <span>Pertanyaan Umum</span>
                    <span class="w-8 h-[2px] bg-red-600"></span>
                </div>
                <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase text-white">
                    Informasi <span class="text-red-500">Pendaftaran</span>
                </h2>
            </div>

            <div class="space-y-3 reveal">
                @php
                    $faqItems = (isset($faqs) && $faqs->isNotEmpty())
                        ? $faqs->map(fn ($f) => ['q' => $f->question, 'a' => $f->answer])->all()
                        : [
                            [
                                'q' => 'Bagaimana cara mendaftarkan tim ke Soekarno Cup?',
                                'a' => 'Klik tombol "Daftar Tim", buat akun penanggung jawab, lalu masuk ke dasbor untuk mengisi profil tim, data staf, dan daftar pemain beserta dokumen yang diperlukan.',
                            ],
                            [
                                'q' => 'Kapan Surat Keputusan (SK) tim bisa diunduh?',
                                'a' => 'Surat Keputusan dapat langsung diunduh dalam format PDF dari halaman Tim Saya setelah status Tim, seluruh Staf, dan seluruh Pemain dinyatakan terverifikasi oleh panitia.',
                            ],
                            [
                                'q' => 'Apakah data tim masih bisa diubah sebelum diverifikasi?',
                                'a' => 'Ya. Selama status belum diverifikasi, penanggung jawab tim dapat memperbarui nama tim, asal daerah, data staf, maupun data pemain sesuai catatan panitia.',
                            ],
                            [
                                'q' => 'Siapa saja yang dapat berpartisipasi dalam turnamen ini?',
                                'a' => 'Tim sepak bola perwakilan daerah dari seluruh Indonesia yang memenuhi syarat administrasi dan verifikasi resmi panitia Soekarno Cup.',
                            ],
                        ];
                @endphp

                @foreach ($faqItems as $idx => $faq)
                    <div class="faq-item border border-zinc-800 bg-zinc-950 transition-colors hover:border-red-600/50"
                        data-open="{{ $idx === 0 ? 'true' : 'false' }}">
                        <button type="button" data-faq-trigger
                            class="w-full px-6 py-5 flex items-center justify-between gap-4 text-left cursor-pointer">
                            <span class="font-bold text-sm sm:text-base text-white">{{ $faq['q'] }}</span>
                            <span class="faq-icon font-display text-2xl leading-none text-zinc-400 transition-transform duration-300 shrink-0">+</span>
                        </button>
                        <div class="faq-content">
                            <div class="overflow-hidden">
                                <p class="px-6 pb-6 text-sm text-zinc-400 leading-relaxed border-t border-zinc-900 pt-4">
                                    {{ $faq['a'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- KONTAK & HELPDESK PANITIA -->
    <section id="kontak" class="py-20 bg-zinc-950 border-t border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12 reveal">
                <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-red-500 mb-4">
                    <span class="w-8 h-[2px] bg-red-600"></span>
                    <span>Butuh Bantuan?</span>
                    <span class="w-8 h-[2px] bg-red-600"></span>
                </div>
                <h2 class="font-display text-4xl sm:text-5xl font-bold uppercase text-white">
                    Kontak &amp; <span class="text-red-500">Helpdesk Panitia</span>
                </h2>
            </div>

            <div class="grid md:grid-cols-3 gap-5 reveal">
                <div class="p-6 bg-zinc-900/50 border border-zinc-800 flex flex-col justify-between">
                    <div>
                        <div class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-emerald-400 mb-2">WhatsApp Helpdesk</div>
                        <div class="font-display text-2xl font-bold text-white">
                            {{ $site->contact_whatsapp ?: 'Belum diatur' }}
                        </div>
                        <p class="text-xs text-zinc-400 mt-1">Layanan informasi pendaftaran &amp; verifikasi berkas tim.</p>
                    </div>
                    @if ($site->whatsapp_url)
                        <a href="{{ $site->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                            class="mt-5 inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold uppercase tracking-[0.16em] transition-colors">
                            <span>Chat WhatsApp</span>
                        </a>
                    @endif
                </div>

                <div class="p-6 bg-zinc-900/50 border border-zinc-800 flex flex-col justify-between">
                    <div>
                        <div class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-red-500 mb-2">Email Resmi</div>
                        <div class="font-display text-xl font-bold text-white break-all">
                            {{ $site->contact_email ?: 'panitia@soekarnocup.id' }}
                        </div>
                        <p class="text-xs text-zinc-400 mt-1">Korespondensi resmi, surat tugas, dan pertanyaan panitia.</p>
                    </div>
                    @if ($site->contact_email)
                        <a href="mailto:{{ $site->contact_email }}"
                            class="mt-5 inline-flex items-center justify-center gap-2 px-4 py-2.5 border border-zinc-700 hover:border-red-500 text-white text-xs font-extrabold uppercase tracking-[0.16em] transition-colors">
                            <span>Kirim Email</span>
                        </a>
                    @endif
                </div>

                <div class="p-6 bg-zinc-900/50 border border-zinc-800 flex flex-col justify-between">
                    <div>
                        <div class="text-[10px] font-extrabold uppercase tracking-[0.22em] text-amber-400 mb-2">Sekretariat &amp; Media Sosial</div>
                        <p class="text-sm text-zinc-200 leading-relaxed">
                            {{ $site->contact_address ?: 'Sekretariat Panitia Nasional ' . $site->site_name }}
                        </p>
                    </div>
                    @if ($site->social_instagram || $site->social_youtube || $site->social_tiktok)
                        <div class="mt-5 flex flex-wrap gap-2">
                            @if ($site->social_instagram)
                                <a href="{{ $site->social_instagram }}" target="_blank" rel="noopener noreferrer"
                                    class="px-3 py-1.5 border border-zinc-700 hover:border-red-500 text-xs font-bold uppercase tracking-wider text-zinc-200">Instagram</a>
                            @endif
                            @if ($site->social_youtube)
                                <a href="{{ $site->social_youtube }}" target="_blank" rel="noopener noreferrer"
                                    class="px-3 py-1.5 border border-zinc-700 hover:border-red-500 text-xs font-bold uppercase tracking-wider text-zinc-200">YouTube</a>
                            @endif
                            @if ($site->social_tiktok)
                                <a href="{{ $site->social_tiktok }}" target="_blank" rel="noopener noreferrer"
                                    class="px-3 py-1.5 border border-zinc-700 hover:border-red-500 text-xs font-bold uppercase tracking-wider text-zinc-200">TikTok</a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- FINAL CTA BANNER -->
    <section class="relative py-24 overflow-hidden bg-red-600">
        <div class="absolute inset-0 bg-stripes-red opacity-60"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-red-800 via-red-600 to-red-700 opacity-90"></div>
        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal-scale">
            <p class="font-display text-sm sm:text-base uppercase tracking-[0.3em] text-amber-300 font-bold mb-3">
                Tunjukkan Semangat Juara
            </p>
            <h2 class="font-display text-5xl sm:text-6xl lg:text-7xl font-bold uppercase text-white leading-[0.95] mb-6">
                Siap Bertanding di Soekarno Cup?
            </h2>
            <p class="text-red-100 text-base sm:text-lg max-w-2xl mx-auto mb-10">
                Segera daftarkan tim terbaik dari daerahmu, lengkapi verifikasi, dan rebut piala kebanggaan Soekarno Cup.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="{{ auth()->check() ? (auth()->user()->hasRole('admin') ? '/admin' : '/admin/my-team') : '/admin/register' }}"
                    class="btn-sharp btn-sharp-dark clip-slant-br inline-flex items-center gap-3 px-10 py-4 bg-zinc-950 text-white font-extrabold text-sm uppercase tracking-[0.18em] shadow-2xl transition-colors">
                    <span>{{ auth()->check() && ! auth()->user()->hasRole('admin') ? 'Dasbor Tim Saya' : (auth()->check() ? 'Buka Dasbor Admin' : 'Daftar Sekarang') }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="square" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </a>
                @guest
                    <a href="/admin/login"
                        class="inline-flex items-center gap-2 px-8 py-4 border-2 border-white text-white hover:bg-white hover:text-red-700 font-extrabold text-sm uppercase tracking-[0.18em] transition-colors">
                        <span>Masuk Akun Tim</span>
                    </a>
                @endguest
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-zinc-950 border-t border-zinc-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <img src="{{ $site->logo_light_url }}" alt="{{ $site->site_name }}" class="h-9 w-auto">
                    <span class="h-6 w-[1px] bg-zinc-800"></span>
                    <span class="text-xs uppercase tracking-[0.16em] text-zinc-400 font-semibold">
                        {{ $site->site_subtitle }}
                    </span>
                </div>
                <div class="flex items-center gap-6 text-xs uppercase tracking-[0.14em] text-zinc-400 font-semibold">
                    <a href="#tentang" class="hover:text-red-500 transition-colors">Tentang</a>
                    <a href="#tokoh" class="hover:text-red-500 transition-colors">Pejabat</a>
                    <a href="#timeline" class="hover:text-red-500 transition-colors">Timeline</a>
                    <a href="#alur" class="hover:text-red-500 transition-colors">Alur</a>
                    <a href="/admin/login" class="hover:text-red-500 transition-colors">Portal Admin</a>
                </div>
            </div>
            <div class="mt-8 pt-6 border-t border-zinc-900 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-zinc-500">
                <p>{{ $site->footer_copyright }}</p>
                <p class="uppercase tracking-[0.18em] text-red-600/80 font-bold">{{ $site->footer_tagline }}</p>
            </div>
        </div>
    </footer>

    <!-- BACK TO TOP BUTTON -->
    <button id="back-to-top" type="button" aria-label="Kembali ke atas"
        class="fixed bottom-6 right-6 z-40 w-12 h-12 bg-red-600 hover:bg-red-500 text-white border border-red-400/50 shadow-xl shadow-red-950/60 flex items-center justify-center opacity-0 pointer-events-none translate-y-4 transition-all duration-300 cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="square" d="M12 19V5m-6 6 6-6 6 6" />
        </svg>
    </button>

</body>

</html>
