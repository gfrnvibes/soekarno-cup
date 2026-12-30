@php
    use App\Filament\Pages\TeamRegistration\ListRegistration;
@endphp

<x-filament::page>
    <div class="space-y-6">
        <!-- Back Button -->
        <div class="flex items-center gap-2">
            <a href="{{ ListRegistration::getUrl() }}"
                class="text-primary-600 hover:text-primary-700 flex items-center gap-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali
            </a>
        </div>

        <form class="space-y-6">
            @php
                $isRegistered = Auth::user()
                    ->team?->competitions()
                    ->where('competition_id', $this->competition->id)
                    ->exists();
            @endphp

            @if ($isRegistered)
                <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400"
                    role="alert">
                    <span class="font-medium">Informasi:</span> Anda sudah terdaftar dalam kompetisi ini. Data
                    pendaftaran sudah dikunci dan sedang diproses.
                </div>
            @endif

            {{ $this->form }}

            <div class="flex gap-3 pt-4">
                @if (!$isRegistered)
                    {{ $this->registerAction }}
                @endif

                <x-filament::button tag="a" href="{{ ListRegistration::getUrl() }}" color="gray"
                    outlined>
                    {{ $isRegistered ? 'Kembali' : 'Batal' }}
                </x-filament::button>
            </div>
        </form>
    </div>
</x-filament::page>
