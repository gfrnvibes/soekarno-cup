<?php

namespace App\Filament\Resources\Players\Pages;

use App\Filament\Resources\Players\PlayerResource;
use App\Models\Player;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\View\View;
use Relaticle\ActivityLog\Filament\Actions\ActivityLogAction;

class ViewPlayer extends ViewRecord
{
    protected static string $resource = PlayerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view_card')
                ->label('Lihat ID Card')
                ->visible(fn (Player $record): bool => $record->is_verified)
                ->icon('heroicon-m-identification')
                ->modalContent(function ($record): View {
                        return view('filament.actions.player-id-card', [
                            'record' => $record,
                        ]);
                    })
                ->modalWidth('md')
                ->modalSubmitAction(false)
                ->modalFooterActions([])
                ->color('success'),
            ActivityLogAction::make()
                ->label('Aktivitas'),
            EditAction::make(),
        ];
    }
}
