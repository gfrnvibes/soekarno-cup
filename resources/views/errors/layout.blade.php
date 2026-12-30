@php
    $siteName = 'Soekarno Cup';
    $logoUrl = asset('logo-white.png');
    $faviconUrl = asset('favicon.ico');

    try {
        if (class_exists(\App\Models\SiteSetting::class)) {
            $site = \App\Models\SiteSetting::current();
            $siteName = $site->site_name ?: $siteName;
            $logoUrl = $site->logo_light_url ?: $logoUrl;
            $faviconUrl = $site->favicon_url ?: $faviconUrl;
        }
    } catch (\Throwable) {
        // Keep safe static fallbacks when database is unavailable (e.g. 500/503)
    }
@endphp
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code', 'Error') — @yield('title', 'Terjadi Kesalahan') | {{ $siteName }}</title>
    <link rel="icon" href="{{ $faviconUrl }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100 font-sans antialiased overflow-x-hidden flex flex-col selection:bg-red-600 selection:text-white">

    {{-- Top Crimson Accent Line --}}
    <div class="h-1 w-full bg-gradient-to-r from-red-700 via-red-500 to-amber-400"></div>

    {{-- Background Effects --}}
    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-br from-zinc-950 via-red-950/50 to-zinc-950"></div>
        <div class="absolute inset-0 bg-tactical-grid opacity-70"></div>
        <div class="absolute -right-24 top-0 bottom-0 w-1/2 bg-gradient-to-b from-red-600/15 via-red-700/5 to-transparent -skew-x-12 border-l border-red-500/20 hidden lg:block"></div>
        <div class="absolute left-1/2 top-1/3 -translate-x-1/2 w-[420px] h-[420px] bg-red-600/20 blur-[130px]"></div>
    </div>

    {{-- Header --}}
    <header class="relative z-10 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="h-10 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
            </a>
            <a href="{{ url('/') }}"
                class="px-4 py-2 text-xs font-bold uppercase tracking-[0.16em] text-zinc-300 border border-white/15 hover:border-red-500 hover:text-white transition-colors">
                Ke Beranda
            </a>
        </div>
    </header>

    {{-- Main Error Showcase --}}
    <main class="relative z-10 flex-1 flex items-center justify-center px-4 sm:px-6 py-16">
        <div class="relative w-full max-w-2xl">
            {{-- Sharp Corner L-Brackets --}}
            <div class="absolute -top-3 -left-3 w-10 h-10 border-t-4 border-l-4 border-red-500 pointer-events-none"></div>
            <div class="absolute -top-3 -right-3 w-10 h-10 border-t-4 border-r-4 border-amber-400 pointer-events-none"></div>
            <div class="absolute -bottom-3 -left-3 w-10 h-10 border-b-4 border-l-4 border-amber-400 pointer-events-none"></div>
            <div class="absolute -bottom-3 -right-3 w-10 h-10 border-b-4 border-r-4 border-red-500 pointer-events-none"></div>

            <div class="relative bg-zinc-950/90 border border-white/15 p-8 sm:p-12 shadow-2xl shadow-black/80 overflow-hidden">
                <div class="absolute inset-0 bg-stripes-red opacity-20 pointer-events-none"></div>
                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-red-600 via-red-500 to-amber-400"></div>

                <div class="relative z-10 space-y-6">
                    {{-- Status Badge --}}
                    <div class="inline-flex items-center gap-3 px-3.5 py-1.5 bg-red-600/20 border-l-4 border-red-500">
                        <span class="w-2 h-2 bg-red-500"></span>
                        <span class="text-[11px] font-extrabold uppercase tracking-[0.22em] text-red-200">
                            HTTP @yield('code', 'ERROR') • @yield('tag', 'Pemberitahuan Sistem')
                        </span>
                    </div>

                    {{-- Giant Sharp Code + Title --}}
                    <div>
                        <div class="font-display text-7xl sm:text-8xl font-bold leading-none tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-red-500 via-red-400 to-amber-400">
                            @yield('code', 'ERR')
                        </div>
                        <h1 class="font-display text-3xl sm:text-4xl font-bold uppercase tracking-wide text-white mt-3 leading-tight">
                            @yield('title', 'Terjadi Kesalahan')
                        </h1>
                    </div>

                    {{-- Description --}}
                    <p class="text-sm sm:text-base text-zinc-300 leading-relaxed border-l-2 border-white/15 pl-4">
                        @yield('message', 'Maaf, permintaan Anda tidak dapat diproses saat ini.')
                    </p>

                    {{-- Action Buttons --}}
                    <div class="pt-4 flex flex-wrap items-center gap-3">
                        @hasSection('actions')
                            @yield('actions')
                        @else
                            <a href="{{ url('/') }}"
                                class="btn-sharp clip-slant-br inline-flex items-center gap-2.5 px-7 py-3.5 bg-red-600 text-white hover:text-red-700 font-extrabold text-xs uppercase tracking-[0.18em] transition-colors">
                                <span>Kembali ke Beranda</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="square" d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>
                            </a>
                            <button type="button" onclick="window.history.back()"
                                class="inline-flex items-center gap-2 px-6 py-3.5 border border-white/25 bg-white/5 hover:bg-white/10 hover:border-red-500 text-white font-bold text-xs uppercase tracking-[0.16em] transition-all cursor-pointer">
                                <span>Halaman Sebelumnya</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="relative z-10 border-t border-zinc-800/80 py-5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-zinc-500">
            <span>© {{ date('Y') }} {{ $siteName }}</span>
            <span class="uppercase tracking-[0.18em] text-red-600/80 font-bold">Sportivitas • Persatuan • Nasionalisme</span>
        </div>
    </footer>

</body>

</html>
