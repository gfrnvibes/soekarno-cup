<x-filament-panels::page>
    <form wire:submit.prevent="save" class="">
        {{ $this->form }}
        <br>
        @if (!$this->record->is_verified && !$this->isEditing)
            <x-filament::button wire:click="$toggle('isEditing')" type="button">
                Edit
            </x-filament::button>
        @endif
        
        @if ($this->isEditing)
            <x-filament::button type="submit">
                Simpan
            </x-filament::button>
        @endif
    </form>
</x-filament-panels::page>
