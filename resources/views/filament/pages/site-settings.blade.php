<x-filament-panels::page>
    <form wire:submit.prevent="save" class="space-y-6">
        {{ $this->form }}

        <div class="flex justify-end">
            <x-filament::button type="submit" size="lg">
                Simpan Pengaturan Website
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
