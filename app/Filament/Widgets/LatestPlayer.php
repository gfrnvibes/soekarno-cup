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
            ->heading('Pemain Terbaru')
            ->query(function () {
                $user = auth()->user();

                return Player::query()
                    ->where('is_verified', false)
                    ->when(!$user->hasRole('admin'), function ($query) use ($user) {
                        // Jika bukan admin, filter Player yang Team-nya dimiliki oleh User ini
                        return $query->whereHas('team', function ($q) use ($user) {
                            $q->where('user_id', $user->id);
                        });
                    })
                    ->latest()
                    ->take(5);
            })
            ->columns([
                TextColumn::make('team.name')
                    ->label('Tim')
                    ->sortable()
                    ->visible(fn () => auth()->user()?->hasRole('admin')),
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
                TextColumn::make('position.code')
                    ->label('Posisi')
                    ->badge()
                    ->color('info')
                    ->placeholder('Tidak ada'),
                IconColumn::make('is_verified')
                    ->label('Verifikasi')
                    ->alignCenter()
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Dibuat pada')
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
