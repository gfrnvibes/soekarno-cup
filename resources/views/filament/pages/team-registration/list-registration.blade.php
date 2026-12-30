@php
    use Filament\Support\Icons\Heroicon;
@endphp
<x-filament::page>

    <x-filament::section collapsible>
        <x-slot name="heading">
            Kompetisi
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-3 gap-4 items-stretch">
            @foreach ($this->competitions->sortByDesc('is_active')->take(3) as $competition)
                @php
                    $isRegistered = $this->registrations->contains('id', $competition->id);
                    $isInactive = !$competition->is_active;
                    $canRegister = $this->teamVerified;
                    $hasOpenPhase = $competition->hasOpenPhase();
                    $registrationPhase = $competition->phases->firstWhere('phase_code', 'COMPETITION_REGISTRATION');
                    $phaseEndDate = $registrationPhase?->end_date;
                    $regClosed = $registrationPhase?->end_date?->isPast() ?? true;
                @endphp

                <div class="flex">
                    <x-filament::section @class([
                        'w-full flex flex-col',
                        'opacity-70 grayscale bg-gray-50/50' => $isInactive,
                    ])>



                        <div class="flex-grow space-y-3">
                            {{-- <div class="flex justify-between items-start gap-4"> --}}
                            <div class="flex gap-2 flex-wrap">
                                <x-filament::badge :icon="Heroicon::Signal" :color="$isInactive ? 'danger' : 'success'">
                                    {{ $isInactive ? 'Selesai' : 'Aktif' }}
                                </x-filament::badge>
                                <x-filament::badge color="gray" variant="outline">
                                    Tingkat {{ $competition->level }}
                                </x-filament::badge>
                            </div>
                            <h2 class="text-xl font-bold tracking-tight leading-tight">
                                {{ $competition->name }} &#128900; {{ $competition->season_year }}
                            </h2>
                            {{-- </div> --}}

                            <p class="text-sm text-gray-500 font-regular">
                                Durasi Pertandingan: <br>
                                {{ $competition->start_date->format('d M Y') }} -
                                {{ $competition->end_date->format('d M Y') }}
                            </p>

                            <p class="text-sm text-red-600 font-regular">
                                Batas Pendaftaran: <br>
                                {{ $phaseEndDate?->format('d M Y') ?? '-' }}
                            </p>
                        </div>

                        <div class="pt-8 mt-auto">
                            @if ($isInactive)
                                <x-filament::button disabled color="gray" icon="heroicon-m-lock-closed"
                                    class="w-full">
                                    Kompetisi Ditutup
                                </x-filament::button>
                            @elseif($regClosed)
                                <x-filament::button disabled color="gray" icon="heroicon-m-lock-closed"
                                    class="w-full">
                                    Pendaftaran Ditutup
                                </x-filament::button>
                            @elseif($isRegistered)
                                <x-filament::button disabled color="gray" icon="heroicon-m-check-circle"
                                    class="w-full">
                                    Sudah Mendaftar
                                </x-filament::button>
                            @elseif(!$canRegister)
                                <x-filament::button disabled color="gray" icon="heroicon-m-exclamation-circle"
                                    class="w-full">
                                    Tidak bisa mendaftar karena terdapat data belum diverifikasi
                                </x-filament::button>
                            @else
                                {{ ($this->registerAction)(['competition' => $competition->id]) }}
                            @endif
                        </div>
                    </x-filament::section>
                </div>
            @endforeach
        </div>
    </x-filament::section>


    <div class="space-y-4">
        <h1 class="text-lg font-bold">Riwayat Pendaftaran</h1>
        {{ $this->table }}
    </div>
</x-filament::page>
