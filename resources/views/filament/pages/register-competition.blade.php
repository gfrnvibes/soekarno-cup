<x-filament::page>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8 items-stretch">
        @foreach ($this->competitions->sortByDesc('is_active')->take(3) as $competition)
            @php
                $isRegistered = $this->registrations->contains('id', $competition->id);
                $isInactive = !$competition->is_active;
            @endphp

            <div class="flex">
                <x-filament::section
                    @class([
                        'w-full flex flex-col', 
                        'opacity-70 grayscale bg-gray-50/50' => $isInactive,
                    ])
                >

                    <div class="flex-grow space-y-3">
                        <div class="flex justify-between items-start gap-4">
                            <h2 class="text-xl font-bold tracking-tight leading-tight">
                                {{ $competition->name }}
                            </h2>
                            <x-filament::badge :color="$isInactive ? 'danger' : 'success'">
                                {{ $isInactive ? 'Selesai' : 'Aktif' }}
                            </x-filament::badge>
                        </div>

                        <p class="text-sm text-gray-500 font-medium">
                            Musim {{ $competition->season_year }}
                        </p>

                        <div class="flex gap-2 flex-wrap">
                            <x-filament::badge color="gray" variant="outline">
                                {{ $competition->level }}
                            </x-filament::badge>
                        </div>
                    </div>

                    <div class="pt-8 mt-auto">
                        @if($isInactive)
                            <x-filament::button
                                disabled
                                color="gray"
                                icon="heroicon-m-lock-closed"
                                class="w-full"
                            >
                                Kompetisi Ditutup
                            </x-filament::button>

                        @elseif($isRegistered)
                            <x-filament::button
                                disabled
                                color="gray"
                                icon="heroicon-m-check-circle"
                                class="w-full"
                            >
                                Sudah Terdaftar
                            </x-filament::button>

                        @else

                                {{ ($this->registerAction)([ 'competition' => $competition->id ]) }}
                        @endif
                    </div>
                </x-filament::section>
            </div>
        @endforeach
    </div>


    <div class="space-y-4">
        <h1 class="text-lg font-bold">Riwayat Pendaftaran</h1>
        {{ $this->table }}
    </div>
</x-filament::page>