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

        // Cari data player berdasarkan ID dari URL
        $player = \App\Models\Player::findOrFail($record);

        // Jika player belum diverifikasi, lempar error 404 (Not Found)
        if (!$player->is_verified) {
            abort(404);
        }
    }
}
