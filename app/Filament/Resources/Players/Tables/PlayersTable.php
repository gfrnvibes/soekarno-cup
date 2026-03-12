<?php

namespace App\Filament\Resources\Players\Tables;

use App\Models\Competition;
use App\Models\Player;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PlayersTable
{
    public static function configure(Table $table): Table
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');

        return $table
            ->defaultSort('positions.name')
            ->defaultPaginationPageOption(25)
            ->defaultGroup('team.name')
            ->groups([
                Group::make('team.name')
                    ->label('Nama Tim'),
                Group::make('is_verified')
                    ->label('Status Verifikasi'),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                $user = auth()->user();

                $query->with(['team.competitions', 'position'])
                    ->leftJoin('positions', 'players.position_id', '=', 'positions.id')
                    ->select('players.*');

                if (!$user->hasRole('admin')) {
                    $query->whereHas('team', fn ($q) => 
                        $q->where('user_id', $user->id)
                    );
                }

                return $query;
            })
            ->columns([
                TextColumn::make('team.name')
                    ->label('Tim')
                    ->badge()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->hidden(!$isAdmin),
                    
                SpatieMediaLibraryImageColumn::make('foto')
                    ->collection('foto')
                    ->imageGallery(),

                TextColumn::make('name')
                    ->label('Nama Pemain')
                    ->sortable()
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where('players.name', 'like', "%{$search}%");
                    }),
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('asal_daerah')
                    ->label('Asal Daerah')
                    ->state(function ($record) {
                        $regency = $record->regency?->name;
                        $province = $record->province?->name;

                        if (!$regency && !$province) {
                            return '-';
                        }

                        $regency = str_replace('KABUPATEN', 'Kab.', $regency);
                        return Str::title("$regency, $province");
                    })

                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('regency', function (Builder $q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        })->orWhereHas('province', function (Builder $q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        });
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('position.code')
                    ->label('Posisi')
                    ->badge()
                    ->color('info')
                    ->sortable()
                    ->alignCenter()
                    ->tooltip(fn ($record) => $record->position->name),
                TextColumn::make('back_number')
                    ->label('No. Punggung')
                    ->alignCenter()
                    ->badge(),
                IconColumn::make('is_verified')
                    ->label('Verifikasi')
                    ->sortable()
                    ->alignCenter()
                    ->boolean()
                    ->tooltip(fn ($record) => $record->is_verified ? 'Diverifikasi' : 'Belum Diverifikasi'),
                TextColumn::make('verification_notes')
                    ->label('Catatan')
                    ->placeholder('Tidak ada')
                    ->limit(20)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Dibuat pada')
                    ->dateTime('d/m/y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diubah pada')
                    ->dateTime('d/m/y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('competitions')
                    ->label('Kompetisi yang diikuti')
                    ->relationship('competitions', 'name', hasEmptyOption: true)
                    ->preload()
                    ->searchable()
                    ->multiple()
                    ->native(false)
                    ->emptyRelationshipOptionLabel('Tidak Mengikuti Kompetisi')
            ])
            ->filtersTriggerAction(
                fn (Action $action) => $action
                    ->button()
                    ->label('Filter'),
            )
            ->recordActions([
                Action::make('print_id')
                    ->label('ID Card')
                    ->icon('heroicon-o-identification')
                    ->color('info')
                    ->modalContent(function ($record): View {
                        return view('filament.actions.player-id-card', [
                            'record' => $record,
                        ]);
                    })
                    ->visible(fn (Player $record): bool => 
                        auth()->user()->hasRole('admin') &&
                        $record->is_verified &&
                        $record->team->competitions()
                            ->wherePivot('is_approved', true)
                            ->exists()
                    )
                    ->modalWidth('md')
                    ->modalSubmitAction(false)
                    ->modalFooterActions([]),

                Action::make('verify_player')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Player $record): bool => 
                        auth()->user()->hasRole('admin') && !$record->is_verified
                        )
                    ->modalWidth('md')
                    ->closeModalByClickingAway(false)
                    ->modalHeading(fn (Player $record): string => "Verifikasi Pemain: {$record->name}")
                    ->form([
                        Select::make('is_verified')
                            ->label('Status')
                            ->options([
                                true => 'Verifikasi (Valid)',
                                false => 'Tolak (Tidak Valid)',
                            ])
                            ->required()
                            ->default(true)
                            ->native(false),

                        Textarea::make('verification_notes')
                            ->label('Catatan / Alasan')
                            ->placeholder('Masukkan alasan jika ditolak...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->action(function (Player $record, array $data): void {
                        $record->update([
                            'is_verified' => $data['is_verified'],
                            'verification_notes' => $data['verification_notes'],
                        ]);
                    })
                    ->requiresConfirmation()
                    ->modalIcon('heroicon-o-exclamation-triangle')
                    ->modalAlignment(Alignment::Center)
                    ->modalDescription('Apakah Anda yakin? Setelah status verifikasi ini disimpan, Anda tidak dapat mengubahnya kembali.')
                    ->modalSubmitActionLabel('Ya, Simpan Status')
                    ->successNotificationTitle('Status verifikasi berhasil diperbarui'),
                        
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('verify_players_bulk')
                            ->label('Verifikasi Massal')
                            ->icon('heroicon-o-check-badge')
                            ->color('success')
                            ->requiresConfirmation()
                            ->modalIcon('heroicon-o-exclamation-triangle')
                            ->modalIconColor('warning')
                            ->modalHeading(fn (Collection $records): string => "Verifikasi " . $records->count() . " Player")                         
                            ->modalDescription('Sistem hanya akan memproses player yang belum terverifikasi. Catatan yang Anda tulis akan diterapkan ke semua player terpilih.')
                            ->form([
                                Select::make('is_verified')
                                    ->label('Status Baru')
                                    ->options([
                                        true => 'Verifikasi (Valid)',
                                        false => 'Tolak (Tidak Valid)',
                                    ])
                                    ->required()
                                    ->native(false)
                                    ->default(true),

                                Textarea::make('verification_notes')
                                    ->label('Catatan / Alasan')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ])
                            ->action(function (Collection $records, array $data): void {
                                $filteredRecords = $records->where('is_verified', false);

                                $filteredRecords->each(function (Player $player) use ($data) {
                                    $player->update([
                                        'is_verified' => $data['is_verified'],
                                        'verification_notes' => $data['verification_notes'],
                                    ]);
                                });

                                $count = $filteredRecords->count();
                                if ($count > 0) {
                                    Notification::make()
                                        ->title("$count Player berhasil diperbarui")
                                        ->success()
                                        ->send();
                                } else {
                                    Notification::make()
                                        ->title("Tidak ada data yang perlu diperbarui")
                                        ->warning()
                                        ->send();
                                }
                            })
                            ->deselectRecordsAfterCompletion()
                ]),
            ]);
    }
    
}
