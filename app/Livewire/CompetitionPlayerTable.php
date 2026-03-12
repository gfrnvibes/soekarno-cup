<?php

namespace App\Livewire;

use App\Models\CompetitionPlayer;
use App\Models\Player;
use Filament\Actions\Action;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Model;

class CompetitionPlayerTable extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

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
            ->heading('Pemain Terdaftar')
            ->query(function () {
                return Player::query()
                    ->select('players.*', 'competition_player.is_approved as pivot_approved')
                    ->join('competition_player', 'players.id', '=', 'competition_player.player_id')
                    ->where('competition_player.competition_id', $this->competitionId);
            })
            ->columns([
                SpatieMediaLibraryImageColumn::make('foto')
                    ->collection('foto')
                    ->imageGallery(),  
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
                IconColumn::make('pivot_approved') // Sesuaikan dengan alias di query
                    ->label('Verifikasi')
                    ->alignCenter()
                    ->boolean()
                    ->tooltip(fn ($record) => $record->pivot_approved ? 'Diverifikasi' : 'Belum Diverifikasi'),       
            ])
            ->recordActions([
                Action::make('Setujui')
                    ->action(function (Player $record) {
                        $pivotRecord = CompetitionPlayer::where('competition_id', $this->competitionId)
                            ->where('player_id', $record->id)
                            ->first();

                        if ($pivotRecord) {
                            $pivotRecord->update([
                                'is_approved' => true
                            ]);
                        }
                    })
                    ->icon('heroicon-s-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Persetujuan')
                    ->modalDescription('Apakah kamu yakin akan menyetujui pemain ini?')
                    ->modalSubmitActionLabel('Ya, Saya yakin')
                    ->hidden(function (Player $record): bool {
                        $pivotRecord = CompetitionPlayer::where('competition_id', $this->competitionId)
                            ->where('player_id', $record->id)
                            ->first();
                            
                        return $pivotRecord?->is_approved ?? false;
                    })
                    ->visible(fn (Player $record): bool => 
                            auth()->user()->hasRole('admin') && !$record->pivot_approved
                        ),
            ]);
    }
}
