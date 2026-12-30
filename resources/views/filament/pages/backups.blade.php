<x-filament-panels::page>
    <div x-data="{ activeTab: 'files' }" class="space-y-6">
        {{-- Unified Tabs --}}
        <x-filament::tabs>
            <x-filament::tabs.item
                alpine-active="activeTab === 'files'"
                x-on:click="activeTab = 'files'"
                icon="heroicon-o-archive-box-arrow-down"
            >
                File Cadangan &amp; Penyimpanan
            </x-filament::tabs.item>

            <x-filament::tabs.item
                alpine-active="activeTab === 'monitor'"
                x-on:click="activeTab = 'monitor'"
                icon="heroicon-o-clipboard-document-check"
            >
                Riwayat Monitor Backup
            </x-filament::tabs.item>
        </x-filament::tabs>

        {{-- Tab 1: ShuvroRoy Backup Management (Status + Downloadable Files) --}}
        <div x-show="activeTab === 'files'" class="space-y-6">
            @if ($this->shouldDisplayStatusListRecords())
                <div class="space-y-2">
                    <h2 class="text-sm font-semibold text-gray-600 dark:text-gray-300">
                        Status Penyimpanan Backup
                    </h2>
                    @livewire(ShuvroRoy\FilamentSpatieLaravelBackup\Components\BackupDestinationStatusListRecords::class)
                </div>
            @endif

            <div class="space-y-2">
                <h2 class="text-sm font-semibold text-gray-600 dark:text-gray-300">
                    Daftar File Cadangan
                </h2>
                @livewire(ShuvroRoy\FilamentSpatieLaravelBackup\Components\BackupDestinationListRecords::class)
            </div>
        </div>

        {{-- Tab 2: Brimham Backup Monitor Run History --}}
        <div x-show="activeTab === 'monitor'" x-cloak class="space-y-2">
            <h2 class="text-sm font-semibold text-gray-600 dark:text-gray-300">
                Riwayat Eksekusi &amp; Kesehatan Backup
            </h2>
            {{ $this->table }}
        </div>

        {{-- Create Backup Modal --}}
        <x-filament::modal id="backup-option" width="lg">
            <x-slot name="heading">
                Buat Cadangan Baru
            </x-slot>

            <x-slot name="description">
                Pilih jenis cadangan yang ingin dibuat. File backup akan tersimpan ke seluruh penyimpanan yang aktif dan dapat diunduh dari tabel.
            </x-slot>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2">
                <x-filament::button wire:click="create('only-db')" color="danger" icon="heroicon-o-circle-stack" class="w-full justify-center">
                    Hanya DB
                </x-filament::button>

                <x-filament::button wire:click="create('only-files')" color="info" icon="heroicon-o-folder" class="w-full justify-center">
                    Hanya Berkas
                </x-filament::button>

                <x-filament::button wire:click="create('db-and-files')" color="success" icon="heroicon-o-archive-box" class="w-full justify-center">
                    DB &amp; Berkas
                </x-filament::button>
            </div>
        </x-filament::modal>
    </div>
</x-filament-panels::page>
