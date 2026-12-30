<!doctype html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Direktori Tim Peserta — {{ $site->site_name }}</title>
    <link rel="icon" href="{{ $site->favicon_url }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Oswald:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-zinc-950 text-zinc-100 font-sans antialiased overflow-x-hidden flex flex-col selection:bg-red-600 selection:text-white">

    <div class="h-1 w-full bg-gradient-to-r from-red-700 via-red-500 to-amber-400"></div>

    {{-- Top Navbar --}}
    <header class="sticky top-0 z-40 border-b border-white/10 bg-zinc-950/95 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <img src="{{ $site->logo_light_url }}" alt="{{ $site->site_name }}" class="h-10 w-auto object-contain">
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}"
                    class="px-4 py-2 text-xs font-bold uppercase tracking-[0.16em] text-zinc-300 border border-white/20 hover:border-red-500 hover:text-white transition-colors">
                    Beranda
                </a>
                @auth
                    <a href="/admin"
                        class="btn-sharp clip-slant-br px-5 py-2 text-xs font-extrabold uppercase tracking-[0.16em] bg-red-600 text-white hover:text-red-700 transition-colors">
                        Dasbor
                    </a>
                @else
                    <a href="/admin/register"
                        class="btn-sharp clip-slant-br px-5 py-2 text-xs font-extrabold uppercase tracking-[0.16em] bg-red-600 text-white hover:text-red-700 transition-colors">
                        Daftar Tim
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Page Hero --}}
    <section class="relative py-16 border-b border-zinc-800 overflow-hidden">
        <div class="absolute inset-0 bg-tactical-grid opacity-60 pointer-events-none"></div>
        <div class="pointer-events-none absolute right-0 top-0 w-96 h-96 bg-red-600/20 blur-[130px]"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8">
                <div>
                    <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-red-500 mb-3">
                        <span class="w-8 h-[2px] bg-red-600"></span>
                        <span>Peserta Resmi Terverifikasi</span>
                    </div>
                    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold uppercase text-white leading-none">
                        Direktori <span class="text-red-500">Tim Peserta</span>
                    </h1>
                    <p class="text-sm text-zinc-400 mt-3 max-w-xl">
                        Daftar resmi tim, ofisial, dan skuad pemain yang telah lolos verifikasi panitia {{ $site->site_name }}.
                    </p>
                </div>

                {{-- Search Form --}}
                <form method="GET" action="{{ route('teams.directory') }}" class="flex w-full lg:w-auto gap-2">
                    <input type="text" name="q" value="{{ $search }}"
                        placeholder="Cari nama tim atau asal daerah..."
                        class="w-full lg:w-80 px-4 py-3 bg-zinc-900 border border-zinc-700 focus:border-red-500 focus:outline-none text-sm text-white placeholder:text-zinc-500">
                    <button type="submit"
                        class="px-6 py-3 bg-red-600 hover:bg-red-500 text-white text-xs font-extrabold uppercase tracking-[0.18em] transition-colors cursor-pointer">
                        Cari
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('teams.directory') }}"
                            class="px-4 py-3 border border-zinc-700 text-zinc-300 hover:text-white text-xs font-bold uppercase tracking-[0.14em] flex items-center">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </section>

    {{-- Teams Grid --}}
    <main class="flex-1 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex items-center justify-between text-xs uppercase tracking-[0.18em] text-zinc-400 font-bold">
                <span>Menampilkan {{ $teams->count() }} Tim Terverifikasi</span>
                @if ($search !== '')
                    <span class="text-red-400">Filter: "{{ $search }}"</span>
                @endif
            </div>

            @if ($teams->isNotEmpty())
                <div class="grid md:grid-cols-2 gap-6">
                    @foreach ($teams as $team)
                        <div class="bg-zinc-900/60 border border-zinc-800 hover:border-red-600/70 transition-colors overflow-hidden">
                            {{-- Team Header --}}
                            <div class="p-6 border-b border-zinc-800 flex items-start justify-between gap-4 bg-gradient-to-r from-red-950/30 to-transparent">
                                <div>
                                    <div class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.2em] text-emerald-400 mb-1.5">
                                        <span class="w-1.5 h-1.5 bg-emerald-400"></span>
                                        Terverifikasi Resmi
                                    </div>
                                    <h2 class="font-display text-2xl font-bold uppercase tracking-wide text-white">
                                        {{ $team->name }}
                                    </h2>
                                    <p class="text-xs uppercase tracking-[0.16em] text-zinc-400 mt-1">
                                        {{ $team->asal_daerah }}
                                    </p>
                                </div>
                                <div class="text-right shrink-0 space-y-1">
                                    <div class="px-2.5 py-1 bg-red-600/20 border border-red-600/40 text-red-300 text-[11px] font-bold">
                                        {{ $team->players->count() }} Pemain
                                    </div>
                                    <div class="px-2.5 py-1 bg-zinc-800 text-zinc-300 text-[11px] font-bold">
                                        {{ $team->staffs->count() }} Official
                                    </div>
                                </div>
                            </div>

                            {{-- Expandable Roster Details --}}
                            <details class="group">
                                <summary class="px-6 py-3.5 text-xs font-extrabold uppercase tracking-[0.18em] text-red-400 hover:text-amber-300 cursor-pointer flex items-center justify-between list-none select-none">
                                    <span>Lihat Daftar Skuad &amp; Official</span>
                                    <span class="font-display text-lg transition-transform group-open:rotate-45">+</span>
                                </summary>

                                <div class="px-6 pb-6 pt-2 border-t border-zinc-800/80 space-y-5 text-xs">
                                    {{-- Officials --}}
                                    <div>
                                        <div class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-zinc-400 mb-2">
                                            Official ({{ $team->staffs->count() }})
                                        </div>
                                        @if ($team->staffs->isNotEmpty())
                                            <div class="grid sm:grid-cols-2 gap-2">
                                                @foreach ($team->staffs as $staff)
                                                    <div class="px-3 py-2 bg-zinc-950 border border-zinc-800 flex items-center justify-between gap-2">
                                                        <span class="font-semibold text-white">{{ $staff->name }}</span>
                                                        <span class="text-[11px] text-amber-400 font-semibold">{{ $staff->position }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-zinc-500">Belum ada official terverifikasi.</p>
                                        @endif
                                    </div>

                                    {{-- Players --}}
                                    <div>
                                        <div class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-zinc-400 mb-2">
                                            Skuad Pemain ({{ $team->players->count() }})
                                        </div>
                                        @if ($team->players->isNotEmpty())
                                            <div class="grid sm:grid-cols-2 gap-2">
                                                @foreach ($team->players as $player)
                                                    <div class="px-3 py-2 bg-zinc-950 border border-zinc-800 flex items-center justify-between gap-2">
                                                        <div class="flex items-center gap-2.5 min-w-0">
                                                            <span class="px-1.5 py-0.5 bg-red-600 text-white font-display font-bold text-xs shrink-0">
                                                                #{{ $player->back_number ?? '-' }}
                                                            </span>
                                                            <span class="font-semibold text-white truncate">{{ $player->name }}</span>
                                                        </div>
                                                        <span class="text-[11px] text-zinc-400 shrink-0">{{ $player->position?->code ?? '-' }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-zinc-500">Belum ada pemain terverifikasi.</p>
                                        @endif
                                    </div>
                                </div>
                            </details>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="border border-dashed border-zinc-700 bg-zinc-900/40 p-12 text-center">
                    <div class="font-display text-2xl font-bold uppercase text-white mb-2">Belum Ada Tim Ditemukan</div>
                    <p class="text-sm text-zinc-400">
                        {{ $search !== '' ? 'Tidak ada tim terverifikasi yang cocok dengan kata kunci pencarian Anda.' : 'Tim peserta yang telah lolos verifikasi panitia akan ditampilkan di sini.' }}
                    </p>
                </div>
            @endif
        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-zinc-950 border-t border-zinc-800 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-zinc-500">
            <p>{{ $site->footer_copyright }}</p>
            <p class="uppercase tracking-[0.18em] text-red-600/80 font-bold">{{ $site->footer_tagline }}</p>
        </div>
    </footer>

</body>

</html>
