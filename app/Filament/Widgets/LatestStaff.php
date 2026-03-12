<?php

namespace App\Filament\Widgets;

use App\Models\Staff;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class LatestStaff extends TableWidget
{
    protected static ?int $sort = 3;
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
        ->heading('Official Terbaru')
        ->paginated(false)
            ->query(fn (): Builder => Staff::query()
                ->where('is_verified', false)
                ->latest()
                ->take(5)
            )
            ->columns([
                TextColumn::make('team.name')
                    ->label('Nama Tim')
                    ->visible(fn () => auth()->user()?->hasRole('admin')),
                TextColumn::make('name')
                    ->label('Nama Staff'),
                TextColumn::make('position')
                    ->label('Jabatan'),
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
