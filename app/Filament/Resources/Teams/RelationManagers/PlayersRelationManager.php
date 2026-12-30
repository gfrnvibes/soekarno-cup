<?php

namespace App\Filament\Resources\Teams\RelationManagers;

use App\Filament\Resources\Players\PlayerResource;
use App\Models\Player;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;

class PlayersRelationManager extends RelationManager
{
    protected static string $relationship = 'players';

    protected static ?string $title = 'Pemain';

    protected static string|BackedEnum|null $icon = Heroicon::OutlinedUser;

    public static function getBadge(Model $ownerRecord, string $pageClass): ?string
    {
        $count = $ownerRecord->players()->count();

        return $count > 0 ? (string) $count : null;
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                SpatieMediaLibraryImageColumn::make('foto_formal')
                    ->label('Foto')
                    ->collection('foto_formal')
                    ->circular(),
                TextColumn::make('back_number')
                    ->label('No.')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama Pemain')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('position.name')
                    ->label('Posisi')
                    ->badge()
                    ->placeholder('-'),
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->toggleable(),
                IconColumn::make('is_verified')
                    ->label('Verifikasi')
                    ->boolean()
                    ->alignCenter()
                    ->tooltip(fn (Player $record): string => $record->is_verified ? 'Terverifikasi' : 'Belum Diverifikasi'),
                TextColumn::make('verification_notes')
                    ->label('Catatan')
                    ->placeholder('Tidak ada')
                    ->limit(25),
            ])
            ->recordActions([
                Action::make('verify_player')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->visible(fn (Player $record): bool => auth()->user()->hasRole('admin') && ! $record->is_verified)
                    ->modalIcon('heroicon-o-exclamation-triangle')
                    ->modalAlignment(Alignment::Center)
                    ->modalHeading(fn (Player $record): string => "Verifikasi Pemain: {$record->name}")
                    ->modalWidth('md')
                    ->form([
                        Select::make('is_verified')
                            ->label('Status')
                            ->options([
                                true => 'Verifikasi (Valid)',
                                false => 'Tolak (Tidak Valid)',
                            ])
                            ->required()
                            ->native(false)
                            ->default(true),
                        Textarea::make('verification_notes')
                            ->label('Catatan / Alasan')
                            ->placeholder('Masukkan alasan jika ditolak...')
                            ->rows(3)
                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Catatan ini akan dikirimkan/dilihat oleh pemain/tim.')
                            ->columnSpanFull(),
                    ])
                    ->action(function (Player $record, array $data): void {
                        $record->update([
                            'is_verified' => $data['is_verified'],
                            'verification_notes' => $data['verification_notes'],
                        ]);
                    })
                    ->successNotificationTitle('Status verifikasi pemain berhasil diperbarui'),
                Action::make('print_id')
                    ->label('ID Card')
                    ->icon('heroicon-o-identification')
                    ->color('danger')
                    ->visible(fn (Player $record): bool => (bool) $record->is_verified)
                    ->modalHeading(fn (Player $record): string => "ID Card — {$record->name}")
                    ->modalContent(fn (Player $record): View => view('filament.actions.player-id-card', [
                        'record' => $record,
                    ]))
                    ->modalWidth('md')
                    ->modalSubmitAction(false)
                    ->modalFooterActions([]),
                Action::make('view_player')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->url(fn (Player $record): string => PlayerResource::getUrl('view', ['record' => $record])),
                DeleteAction::make(),
            ]);
    }
}
