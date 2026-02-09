<?php

namespace App\Filament\Resources\Players\Pages;

use App\Filament\Resources\Players\PlayerResource;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;

class PlayerCard extends Page
{
    use InteractsWithRecord;

    protected static string $resource = PlayerResource::class;

    protected string $view = 'filament.resources.players.pages.player-card';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }
}
