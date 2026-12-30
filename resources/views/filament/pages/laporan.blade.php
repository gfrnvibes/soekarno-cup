<x-filament-panels::page>
    @php
        $summary = $this->getSummaryStats();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-2">
        <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Tim</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $summary['total_teams'] }}</span>
                <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">{{ $summary['ready_teams'] }} lengkap</span>
            </div>
        </div>

        <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Official Terverifikasi</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $summary['verified_staffs'] }}</span>
                <span class="text-sm font-medium text-gray-400">/ {{ $summary['total_staffs'] }}</span>
            </div>
        </div>

        <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Pemain Terverifikasi</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $summary['verified_players'] }}</span>
                <span class="text-sm font-medium text-gray-400">/ {{ $summary['total_players'] }}</span>
            </div>
        </div>

        <div class="fi-wi-stats-overview-stat relative rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
            <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Perlu Verifikasi</div>
            <div class="mt-2 flex items-baseline gap-2">
                <span class="text-3xl font-bold tracking-tight {{ $summary['pending_teams'] > 0 ? 'text-red-600 dark:text-red-400' : 'text-emerald-600 dark:text-emerald-400' }}">
                    {{ $summary['pending_teams'] }}
                </span>
                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">tim belum lengkap</span>
            </div>
        </div>
    </div>

    {{ $this->table }}
</x-filament-panels::page>
