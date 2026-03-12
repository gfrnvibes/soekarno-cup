<?php

namespace App\Filament\Widgets;

use App\Models\Team;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestTeam extends TableWidget
{
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Tim Terbaru')
            ->paginated(false)
            ->query(fn (): Builder => Team::query()
                ->where('is_verified', false)
                ->latest()
                ->take(5)
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Tim'),
                TextColumn::make('asal_daerah'),
                IconColumn::make('is_verified')
                    ->label('Verifikasi')
                    ->alignCenter()
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Dibuat pada')
                    ->dateTime('d/m/y, H:i'),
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
