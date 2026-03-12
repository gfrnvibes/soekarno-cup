<?php

namespace App\Livewire;

use App\Filament\Resources\Players\Schemas\PlayerInfolist;
use App\Models\Player;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Model;

class CompetitionPlayerTable extends TableWidget
{
    public ?int $competitionId = null;

    public function table(Table $table): Table
    {
        return $table
            ->recordUrl(
                fn (Model $record): string => route('filament.admin.resources.players.view', [
                    'record' => $record,
                ])
            )
            ->paginated(false)
            ->heading('Player Terdaftar')
            ->query(function () {
                return Player::query()
                    ->whereHas('competitions', fn ($q) => $q->where('competitions.id', $this->competitionId));
            })
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Player')
                    ->weight(FontWeight::SemiBold),
                TextColumn::make('position.code')
                    ->label('Posisi')
                    ->badge()
                    ->color('info')
                    ->alignCenter()
                    ->tooltip(fn ($record) => $record->position->name),
                TextColumn::make('back_number')
                    ->label('No. Punggung')
                    ->badge()
                    ->alignCenter(),
            ]);
    }
}
