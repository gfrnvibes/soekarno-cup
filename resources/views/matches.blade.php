<!doctype html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal, Skor &amp; Klasemen — {{ $site->site_name }}</title>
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

    {{-- Navbar --}}
    <header class="sticky top-0 z-40 border-b border-white/10 bg-zinc-950/95 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img src="{{ $site->logo_light_url }}" alt="{{ $site->site_name }}" class="h-10 w-auto object-contain">
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}"
                    class="px-4 py-2 text-xs font-bold uppercase tracking-[0.16em] text-zinc-300 border border-white/20 hover:border-red-500 hover:text-white transition-colors">
                    Beranda
                </a>
                <a href="{{ route('teams.directory') }}"
                    class="hidden sm:inline-flex px-4 py-2 text-xs font-bold uppercase tracking-[0.16em] text-zinc-300 border border-white/20 hover:border-red-500 hover:text-white transition-colors">
                    Tim Peserta
                </a>
                @auth
                    <a href="/admin"
                        class="btn-sharp clip-slant-br px-5 py-2 text-xs font-extrabold uppercase tracking-[0.16em] bg-red-600 text-white hover:text-red-700 transition-colors">
                        Dasbor
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero --}}
    <section class="relative py-16 border-b border-zinc-800 overflow-hidden">
        <div class="absolute inset-0 bg-tactical-grid opacity-60 pointer-events-none"></div>
        <div class="pointer-events-none absolute right-0 top-0 w-96 h-96 bg-red-600/20 blur-[130px]"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8">
                <div>
                    <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-red-500 mb-3">
                        <span class="w-8 h-[2px] bg-red-600"></span>
                        <span>Match Center Resmi</span>
                    </div>
                    <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold uppercase text-white leading-none">
                        Jadwal, Skor &amp; <span class="text-red-500">Klasemen</span>
                    </h1>
                </div>

                {{-- Filter Bar --}}
                @php
                    $activeTab = in_array(request('tab'), ['bracket', 'standings', 'history'], true)
                        ? request('tab')
                        : (! empty($bracketRounds) ? 'bracket' : 'history');
                @endphp
                <form method="GET" action="{{ route('matches.index') }}" class="flex flex-wrap gap-2">
                    <input type="hidden" name="tab" value="{{ $activeTab }}">
                    @if ($competitions->isNotEmpty())
                        <select name="competition"
                            class="px-4 py-2.5 bg-zinc-900 border border-zinc-700 text-xs font-bold text-white focus:border-red-500 focus:outline-none">
                            <option value="">Semua Kompetisi</option>
                            @foreach ($competitions as $comp)
                                <option value="{{ $comp->id }}" @selected((string) $competitionId === (string) $comp->id)>
                                    {{ $comp->name }} ({{ $comp->season_year }})
                                </option>
                            @endforeach
                        </select>
                    @endif

                    <select name="status"
                        class="px-4 py-2.5 bg-zinc-900 border border-zinc-700 text-xs font-bold text-white focus:border-red-500 focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="live" @selected($statusFilter === 'live')>Sedang Berlangsung (LIVE)</option>
                        <option value="scheduled" @selected($statusFilter === 'scheduled')>Terjadwal</option>
                        <option value="finished" @selected($statusFilter === 'finished')>Selesai</option>
                        <option value="postponed" @selected($statusFilter === 'postponed')>Ditunda</option>
                    </select>

                    <button type="submit"
                        class="px-5 py-2.5 bg-red-600 hover:bg-red-500 text-white text-xs font-extrabold uppercase tracking-[0.16em] cursor-pointer">
                        Terapkan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <main class="flex-1 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- 3-Tab Switcher (compact horizontal strip on mobile) --}}
            <div class="flex items-center gap-1.5 sm:gap-2 mb-6 sm:mb-8 pb-3 sm:pb-4 border-b border-zinc-800 overflow-x-auto whitespace-nowrap" role="tablist">
                <button type="button" role="tab" aria-selected="{{ $activeTab === 'bracket' ? 'true' : 'false' }}" data-match-tab="bracket"
                    class="px-3 py-2 sm:px-5 sm:py-3 border text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.1em] sm:tracking-[0.18em] transition-all cursor-pointer shrink-0 {{ $activeTab === 'bracket' ? 'bg-red-600 text-white border-red-500' : 'bg-zinc-900/80 text-zinc-400 border-zinc-800 hover:border-red-600/50 hover:text-white' }}">
                    Bagan
                </button>
                <button type="button" role="tab" aria-selected="{{ $activeTab === 'standings' ? 'true' : 'false' }}" data-match-tab="standings"
                    class="px-3 py-2 sm:px-5 sm:py-3 border text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.1em] sm:tracking-[0.18em] transition-all cursor-pointer shrink-0 {{ $activeTab === 'standings' ? 'bg-red-600 text-white border-red-500' : 'bg-zinc-900/80 text-zinc-400 border-zinc-800 hover:border-red-600/50 hover:text-white' }}">
                    Klasemen
                </button>
                <button type="button" role="tab" aria-selected="{{ $activeTab === 'history' ? 'true' : 'false' }}" data-match-tab="history"
                    class="px-3 py-2 sm:px-5 sm:py-3 border text-[11px] sm:text-xs font-extrabold uppercase tracking-[0.1em] sm:tracking-[0.18em] transition-all cursor-pointer shrink-0 {{ $activeTab === 'history' ? 'bg-red-600 text-white border-red-500' : 'bg-zinc-900/80 text-zinc-400 border-zinc-800 hover:border-red-600/50 hover:text-white' }}">
                    Jadwal &amp; Skor ({{ $matches->count() }})
                </button>
            </div>

            {{-- TAB 1: KNOCKOUT BRACKET TREE --}}
            <section data-match-panel="bracket" class="{{ $activeTab === 'bracket' ? '' : 'hidden' }}">
                <div class="mb-6">
                    <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-amber-400 mb-2">
                        <span class="w-8 h-[2px] bg-amber-400"></span>
                        <span>Fase Gugur • Auto-Advance</span>
                    </div>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold uppercase text-white">
                        Bagan <span class="text-red-500">Turnamen</span>
                    </h2>
                </div>
                @include('partials.tournament-bracket', ['bracketRounds' => $bracketRounds])
            </section>

            {{-- TAB 2: AUTOMATIC GROUP STANDINGS --}}
            <section data-match-panel="standings" class="{{ $activeTab === 'standings' ? '' : 'hidden' }}">
                <div class="mb-6">
                    <div class="inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[0.24em] text-red-500 mb-2">
                        <span class="w-8 h-[2px] bg-red-600"></span>
                        <span>Dihitung Otomatis dari Pertandingan Selesai</span>
                    </div>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold uppercase text-white">
                        Klasemen <span class="text-red-500">Turnamen</span>
                    </h2>
                </div>

                @if (! empty($standings))
                    <div class="space-y-8">
                        @foreach ($standings as $groupName => $rows)
                            <div class="bg-zinc-900/60 border border-zinc-800 overflow-hidden">
                                <div class="px-6 py-4 bg-gradient-to-r from-red-700 to-red-900 flex items-center justify-between">
                                    <h3 class="font-display text-xl font-bold uppercase tracking-wider text-white">{{ $groupName }}</h3>
                                    <span class="text-[11px] uppercase tracking-widest text-amber-300 font-bold">{{ count($rows) }} Tim</span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left text-sm">
                                        <thead class="bg-zinc-950 text-[11px] uppercase tracking-wider text-zinc-400 border-b border-zinc-800">
                                            <tr>
                                                <th class="px-4 py-3 w-12 text-center">#</th>
                                                <th class="px-4 py-3">Tim</th>
                                                <th class="px-3 py-3 text-center" title="Main">M</th>
                                                <th class="px-3 py-3 text-center" title="Menang">W</th>
                                                <th class="px-3 py-3 text-center" title="Seri">S</th>
                                                <th class="px-3 py-3 text-center" title="Kalah">K</th>
                                                <th class="px-3 py-3 text-center" title="Gol Masuk">GM</th>
                                                <th class="px-3 py-3 text-center" title="Gol Kemasukan">GK</th>
                                                <th class="px-3 py-3 text-center" title="Selisih Gol">SG</th>
                                                <th class="px-4 py-3 text-center text-amber-400">Poin</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-zinc-800">
                                            @foreach ($rows as $pos => $row)
                                                <tr class="{{ $pos < 2 ? 'bg-red-950/20' : '' }} hover:bg-zinc-900">
                                                    <td class="px-4 py-3 text-center font-display font-bold {{ $pos < 2 ? 'text-amber-400' : 'text-zinc-400' }}">
                                                        {{ $pos + 1 }}
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        <div class="font-bold text-white">{{ $row['team_name'] }}</div>
                                                        <div class="text-[11px] text-zinc-500">{{ $row['asal_daerah'] }}</div>
                                                    </td>
                                                    <td class="px-3 py-3 text-center text-zinc-300">{{ $row['played'] }}</td>
                                                    <td class="px-3 py-3 text-center text-emerald-400 font-semibold">{{ $row['won'] }}</td>
                                                    <td class="px-3 py-3 text-center text-zinc-400">{{ $row['drawn'] }}</td>
                                                    <td class="px-3 py-3 text-center text-red-400">{{ $row['lost'] }}</td>
                                                    <td class="px-3 py-3 text-center text-zinc-300">{{ $row['gf'] }}</td>
                                                    <td class="px-3 py-3 text-center text-zinc-300">{{ $row['ga'] }}</td>
                                                    <td class="px-3 py-3 text-center font-semibold {{ $row['gd'] > 0 ? 'text-emerald-400' : ($row['gd'] < 0 ? 'text-red-400' : 'text-zinc-400') }}">
                                                        {{ $row['gd'] > 0 ? '+' . $row['gd'] : $row['gd'] }}
                                                    </td>
                                                    <td class="px-4 py-3 text-center font-display text-lg font-bold text-amber-400">
                                                        {{ $row['points'] }}
                                                    </td>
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
                        <p class="text-sm text-zinc-400">Klasemen akan terhitung otomatis segera setelah ada pertandingan berstatus <strong>Selesai</strong>.</p>
                    </div>
                @endif
            </section>

            {{-- TAB 3: MATCH SCHEDULE & SCORES --}}
            <section data-match-panel="history" class="{{ $activeTab === 'history' ? '' : 'hidden' }}">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-display text-xl sm:text-3xl font-bold uppercase text-white">
                        Jadwal &amp; Hasil Pertandingan <span class="text-red-500">({{ $matches->count() }})</span>
                    </h2>
                </div>

                @if ($matches->isNotEmpty())
                    <div class="grid md:grid-cols-2 gap-4 sm:gap-5">
                        @foreach ($matches as $match)
                            <div class="bg-zinc-900/60 border {{ $match->status === 'live' ? 'border-red-500 shadow-lg shadow-red-950/50' : 'border-zinc-800' }} p-4 sm:p-6">
                                {{-- Top Meta --}}
                                <div class="flex items-center justify-between gap-2 pb-3 border-b border-zinc-800 text-[10px] sm:text-[11px]">
                                    <div class="font-bold uppercase tracking-[0.1em] text-zinc-400 truncate">
                                        {{ $match->competition?->name }}
                                        @if ($match->group_name) • <span class="text-red-400">{{ $match->group_name }}</span> @endif
                                        @if ($match->round_name) • {{ $match->round_name }} @endif
                                    </div>
                                    @if ($match->status === 'live')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-600 text-white font-extrabold uppercase tracking-wider shrink-0">
                                            <span class="w-1.5 h-1.5 bg-amber-300 animate-ping"></span> LIVE
                                        </span>
                                    @elseif ($match->status === 'finished')
                                        <span class="px-2 py-0.5 bg-emerald-600/20 border border-emerald-500/40 text-emerald-400 font-bold uppercase tracking-wider shrink-0">Selesai</span>
                                    @elseif ($match->status === 'postponed')
                                        <span class="px-2 py-0.5 bg-amber-500/20 border border-amber-500/40 text-amber-300 font-bold uppercase tracking-wider shrink-0">Ditunda</span>
                                    @else
                                        <span class="px-2 py-0.5 bg-zinc-800 text-zinc-300 font-bold uppercase tracking-wider shrink-0">Terjadwal</span>
                                    @endif
                                </div>

                                {{-- Scoreboard --}}
                                <div class="py-4 sm:py-5 flex items-center justify-between gap-2.5 sm:gap-4">
                                    <div class="flex-1 min-w-0 text-right">
                                        <div class="font-display text-sm sm:text-xl font-bold uppercase text-white leading-snug">
                                            {{ $match->homeTeam?->name ?? 'TBD' }}
                                        </div>
                                        <div class="text-[10px] sm:text-[11px] text-zinc-500 mt-0.5 truncate">{{ $match->homeTeam?->asal_daerah }}</div>
                                    </div>

                                    <div class="shrink-0">
                                        @if ($match->home_score !== null && $match->away_score !== null)
                                            <div class="px-2.5 py-1 sm:px-4 sm:py-2 bg-zinc-950 border border-red-600/60 font-display text-lg sm:text-2xl font-bold text-white tracking-wider whitespace-nowrap">
                                                {{ $match->home_score }} <span class="text-red-500">:</span> {{ $match->away_score }}
                                            </div>
                                        @else
                                            <div class="px-2.5 py-1 sm:px-4 sm:py-2 bg-zinc-950 border border-zinc-800 font-display text-sm sm:text-lg font-bold text-zinc-400 whitespace-nowrap">
                                                VS
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex-1 min-w-0 text-left">
                                        <div class="font-display text-sm sm:text-xl font-bold uppercase text-white leading-snug">
                                            {{ $match->awayTeam?->name ?? 'TBD' }}
                                        </div>
                                        <div class="text-[10px] sm:text-[11px] text-zinc-500 mt-0.5 truncate">{{ $match->awayTeam?->asal_daerah }}</div>
                                    </div>
                                </div>

                                {{-- Bottom Venue & Date --}}
                                <div class="pt-3 border-t border-zinc-800/80 flex flex-wrap items-center justify-between gap-1.5 text-[11px] sm:text-xs text-zinc-400">
                                    <span>{{ $match->match_date?->translatedFormat('d M Y • H:i') }} WIB</span>
                                    <span class="text-zinc-300 font-semibold">{{ $match->venue ?: 'Stadion TBA' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="border border-dashed border-zinc-700 bg-zinc-900/40 p-12 text-center">
                        <div class="font-display text-2xl font-bold uppercase text-white mb-2">Belum Ada Jadwal Pertandingan</div>
                        <p class="text-sm text-zinc-400">Jadwal pertandingan dan hasil skor resmi akan tampil otomatis setelah ditambahkan oleh panitia.</p>
                    </div>
                @endif
            </section>

        </div>
    </main>

    <footer class="bg-zinc-950 border-t border-zinc-800 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-zinc-500">
            <p>{{ $site->footer_copyright }}</p>
            <p class="uppercase tracking-[0.18em] text-red-600/80 font-bold">{{ $site->footer_tagline }}</p>
        </div>
    </footer>

</body>

</html>
