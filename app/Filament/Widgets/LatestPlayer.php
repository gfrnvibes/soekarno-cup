<?php

namespace App\Filament\Widgets;

use App\Models\Player;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestPlayer extends TableWidget
{
    protected int|string|array $columnSpan = 'full';
    protected static ?int $sort = 4;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Player::query()
                ->where('is_verified', false)
                ->latest()
                ->limit(5)
            )
            ->columns([
                TextColumn::make('team.name')
                    ->label('Tim')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama Pemain'),
                TextColumn::make('nik')
                    ->label('NIK'),
                TextColumn::make('back_number')
                    ->badge()
                    ->label('No. Punggung')
                    ->alignCenter()
                    ->numeric()
                    ->sortable(),
                TextColumn::make('verification_notes')
                    ->label('Catatan Verifikasi')
                    ->limit(20)
                    ->placeholder('Tidak ada'),
                IconColumn::make('is_verified')
                    ->label('Verifikasi')
                    ->alignCenter()
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Dibuat pada')
                    ->dateTime('d/m/y, H:i')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Diubah pada')
                    ->dateTime('d/m/y, H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                //
            ])
            ->recordActions([
                //
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }
}
