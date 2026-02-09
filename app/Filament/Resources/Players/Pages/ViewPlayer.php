<?php

namespace App\Filament\Resources\Players\Pages;

use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\Players\PlayerResource;

class ViewPlayer extends ViewRecord
{
    protected static string $resource = PlayerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_card')
                ->label('Lihat ID Card')
                ->url(fn ($record) => PlayerCard::getUrl(['record' => $record]))
                ->icon('heroicon-m-credit-card')
                ->color('success'),
            EditAction::make(),
        ];
    }
}
