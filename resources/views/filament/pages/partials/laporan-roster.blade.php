@php
    $staffs = $team->staffs ?? collect();
    $players = $team->players ?? collect();
    $verifiedStaff = $staffs->where('is_verified', true)->count();
    $verifiedPlayers = $players->where('is_verified', true)->count();
@endphp

<div class="space-y-6">
    {{-- Ringkasan Tim --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <div class="rounded-lg border border-gray-200 dark:border-gray-700 p-3.5 bg-gray-50/70 dark:bg-gray-800/60">
            <div class="text-xs text-gray-500 dark:text-gray-400">Asal Daerah &amp; PJ</div>
            <div class="text-sm font-semibold text-gray-900 dark:text-white mt-1">{{ $team->asal_daerah }}</div>
            <div class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">PJ: {{ $team->user?->name ?? '-' }}</div>
        </div>
        <div class="rounded-lg border border-gray-200 dark:border-gray-700 p-3.5 bg-gray-50/70 dark:bg-gray-800/60">
            <div class="text-xs text-gray-500 dark:text-gray-400">Official Terverifikasi</div>
            <div class="text-lg font-bold text-gray-900 dark:text-white mt-1">
                {{ $verifiedStaff }} / {{ $staffs->count() }}
            </div>
        </div>
        <div class="rounded-lg border border-gray-200 dark:border-gray-700 p-3.5 bg-gray-50/70 dark:bg-gray-800/60">
            <div class="text-xs text-gray-500 dark:text-gray-400">Pemain Terverifikasi</div>
            <div class="text-lg font-bold text-gray-900 dark:text-white mt-1">
                {{ $verifiedPlayers }} / {{ $players->count() }}
            </div>
        </div>
    </div>

    {{-- Tabel Official --}}
    <div>
        <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-2">
            Daftar Official ({{ $staffs->count() }})
        </h3>
        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
            <table class="w-full text-left text-sm divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-800 text-xs uppercase text-gray-500 dark:text-gray-400">
                    <tr>
                        <th class="px-3.5 py-2.5 w-10">#</th>
                        <th class="px-3.5 py-2.5">Nama Official</th>
                        <th class="px-3.5 py-2.5">Jabatan</th>
                        <th class="px-3.5 py-2.5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900">
                    @forelse ($staffs as $idx => $staff)
                        <tr>
                            <td class="px-3.5 py-2 text-gray-500">{{ $idx + 1 }}</td>
                            <td class="px-3.5 py-2 font-medium text-gray-900 dark:text-white">{{ $staff->name }}</td>
                            <td class="px-3.5 py-2 text-gray-600 dark:text-gray-300">{{ $staff->position }}</td>
                            <td class="px-3.5 py-2 text-center">
                                @if ($staff->is_verified)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400">
                                        Valid
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-400">
                                        Pending
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-3.5 py-4 text-center text-gray-500">Belum ada data official.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tabel Pemain --}}
    <div>
        <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-2">
            Daftar Pemain ({{ $players->count() }})
        </h3>
        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
            <table class="w-full text-left text-sm divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-800 text-xs uppercase text-gray-500 dark:text-gray-400">
                    <tr>
                        <th class="px-3.5 py-2.5 w-16 text-center">No.</th>
                        <th class="px-3.5 py-2.5">Nama Pemain</th>
                        <th class="px-3.5 py-2.5">Posisi</th>
                        <th class="px-3.5 py-2.5">NIK</th>
                        <th class="px-3.5 py-2.5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900">
                    @forelse ($players as $player)
                        <tr>
                            <td class="px-3.5 py-2 text-center font-bold text-gray-700 dark:text-gray-200">
                                #{{ $player->back_number ?? '-' }}
                            </td>
                            <td class="px-3.5 py-2 font-medium text-gray-900 dark:text-white">{{ $player->name }}</td>
                            <td class="px-3.5 py-2 text-gray-600 dark:text-gray-300">{{ $player->position?->name ?? '-' }}</td>
                            <td class="px-3.5 py-2 font-mono text-xs text-gray-600 dark:text-gray-400">{{ $player->nik ?? '-' }}</td>
                            <td class="px-3.5 py-2 text-center">
                                @if ($player->is_verified)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400">
                                        Valid
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-red-50 text-red-700 dark:bg-red-500/15 dark:text-red-400">
                                        Pending
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3.5 py-4 text-center text-gray-500">Belum ada data pemain.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
