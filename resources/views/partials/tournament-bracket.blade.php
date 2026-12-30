@if (! empty($bracketRounds))
    @php
        $sortedRounds = collect($bracketRounds)->sortKeys();
        $finalRound = $sortedRounds->last();
        $finalMatch = $finalRound ? $finalRound->first() : null;
        $championId = ($finalMatch && $finalMatch->status === \App\Models\CompetitionMatch::STATUS_FINISHED)
            ? $finalMatch->winnerTeamId()
            : null;
        $championTeam = $championId
            ? ($championId === $finalMatch->home_team_id ? $finalMatch->homeTeam : $finalMatch->awayTeam)
            : null;
    @endphp

    <div class="overflow-x-auto pb-4">
        <div class="inline-flex items-stretch gap-8 min-w-full">
            @foreach ($sortedRounds as $roundNum => $roundMatches)
                @php
                    $roundTitle = $roundMatches->first()?->round_name ?: "Babak {$roundNum}";
                @endphp
                <div class="w-72 shrink-0 flex flex-col">
                    {{-- Round Header --}}
                    <div class="mb-4 px-4 py-2.5 bg-gradient-to-r from-red-700 to-red-900 border-l-4 border-amber-400 flex items-center justify-between">
                        <span class="font-display text-sm font-bold uppercase tracking-[0.2em] text-white">
                            {{ $roundTitle }}
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-amber-300">
                            {{ $roundMatches->count() }} Laga
                        </span>
                    </div>

                    {{-- Matches spaced vertically to align as a bracket tree --}}
                    <div class="flex-1 flex flex-col justify-around gap-5">
                        @foreach ($roundMatches as $match)
                            @php
                                $winnerId = $match->status === 'finished' ? $match->winnerTeamId() : null;
                                $homeWon = $winnerId && $winnerId === $match->home_team_id;
                                $awayWon = $winnerId && $winnerId === $match->away_team_id;
                                $isLive = $match->status === 'live';
                            @endphp

                            <div class="relative bg-zinc-950 border {{ $isLive ? 'border-red-500 shadow-lg shadow-red-950/60' : 'border-zinc-800 hover:border-red-600/70' }} transition-colors">
                                {{-- Connector line to next round --}}
                                @if (! $loop->parent->last)
                                    <div class="hidden sm:block absolute top-1/2 -right-8 w-8 h-[2px] bg-red-600/50"></div>
                                @endif

                                {{-- Match Meta --}}
                                <div class="px-3.5 py-2 bg-zinc-900/90 border-b border-zinc-800 flex items-center justify-between text-[10px] uppercase tracking-wider">
                                    <span class="text-zinc-400 font-semibold">
                                        {{ $match->match_date?->translatedFormat('d M • H:i') ?? 'TBA' }}
                                    </span>
                                    @if ($isLive)
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 bg-red-600 text-white font-extrabold">
                                            <span class="w-1.5 h-1.5 bg-amber-300 animate-ping"></span> LIVE
                                        </span>
                                    @elseif ($match->status === 'finished')
                                        <span class="text-emerald-400 font-bold">FT</span>
                                    @else
                                        <span class="text-zinc-500 font-bold">VS</span>
                                    @endif
                                </div>

                                {{-- Home Team Row --}}
                                <div class="px-3.5 py-2.5 flex items-center justify-between gap-2 border-b border-zinc-800/80 {{ $homeWon ? 'bg-red-950/40 border-l-2 border-l-red-500' : '' }}">
                                    <span class="text-xs font-bold uppercase truncate {{ $match->homeTeam ? ($homeWon ? 'text-white' : 'text-zinc-300') : 'text-zinc-500 italic' }}">
                                        {{ $match->homeTeam?->name ?? 'Menunggu Pemenang' }}
                                    </span>
                                    <div class="flex items-center gap-1 shrink-0">
                                        @if ($match->home_penalty !== null)
                                            <span class="text-[10px] text-amber-400 font-bold">({{ $match->home_penalty }})</span>
                                        @endif
                                        <span class="w-7 h-7 flex items-center justify-center font-display text-base font-bold {{ $homeWon ? 'bg-red-600 text-white' : 'bg-zinc-900 text-zinc-300' }}">
                                            {{ $match->home_score ?? '-' }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Away Team Row --}}
                                <div class="px-3.5 py-2.5 flex items-center justify-between gap-2 {{ $awayWon ? 'bg-red-950/40 border-l-2 border-l-red-500' : '' }}">
                                    <span class="text-xs font-bold uppercase truncate {{ $match->awayTeam ? ($awayWon ? 'text-white' : 'text-zinc-300') : 'text-zinc-500 italic' }}">
                                        {{ $match->awayTeam?->name ?? 'Menunggu Pemenang' }}
                                    </span>
                                    <div class="flex items-center gap-1 shrink-0">
                                        @if ($match->away_penalty !== null)
                                            <span class="text-[10px] text-amber-400 font-bold">({{ $match->away_penalty }})</span>
                                        @endif
                                        <span class="w-7 h-7 flex items-center justify-center font-display text-base font-bold {{ $awayWon ? 'bg-red-600 text-white' : 'bg-zinc-900 text-zinc-300' }}">
                                            {{ $match->away_score ?? '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- Champion Showcase Column --}}
            <div class="w-60 shrink-0 flex flex-col justify-center">
                <div class="border-2 {{ $championTeam ? 'border-amber-400 bg-gradient-to-b from-amber-500/20 via-red-950/60 to-zinc-950' : 'border-dashed border-zinc-700 bg-zinc-950/60' }} p-6 text-center">
                    <div class="text-3xl mb-2">🏆</div>
                    <div class="text-[10px] font-extrabold uppercase tracking-[0.24em] text-amber-400">
                        Juara Turnamen
                    </div>
                    <div class="font-display text-2xl font-bold uppercase text-white mt-2">
                        {{ $championTeam?->name ?? 'Menunggu Final' }}
                    </div>
                    @if ($championTeam?->asal_daerah)
                        <div class="text-xs text-zinc-400 mt-1">{{ $championTeam->asal_daerah }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@else
    <div class="border border-dashed border-zinc-700 bg-zinc-900/40 p-10 text-center">
        <div class="font-display text-xl font-bold uppercase text-white mb-2">Bagan Gugur Belum Tersedia</div>
        <p class="text-sm text-zinc-400">
            Admin dapat men-generate bagan turnamen otomatis dari Panel Admin → Kelola Kompetisi → tombol <strong>Generate Bagan</strong>.
        </p>
    </div>
@endif
