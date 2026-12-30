<?php

namespace App\Filament\Resources\Competitions\Tables;

use App\Models\Competition;
use App\Services\TournamentGeneratorService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CompetitionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // ImageColumn::make('logo')
                //     ->label('Logo')
                //     ->circular(),

                TextColumn::make('name')
                    ->label('Nama Kompetisi')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('level')
                    ->label('Tingkat')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('format')
                    ->label('Format')
                    ->badge()
                    ->color('warning')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        Competition::FORMAT_KNOCKOUT => 'Gugur',
                        Competition::FORMAT_ROUND_ROBIN => 'Liga',
                        default => 'Grup + Gugur',
                    }),

                TextColumn::make('season_year')
                    ->label('Musim')
                    ->sortable(),

                TextColumn::make('start_date')
                    ->label('Mulai')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->label('Selesai')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state): string => match ((string) $state) {
                        '0' => 'gray',
                        '1' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => $state ? 'Aktif' : 'Tidak Aktif'),

                    //  Pendaftaran Tim, Sedang Berlangsung, Belum Dimulai

                // ColorColumn::make('theme_color')
                //     ->label('Tema'),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('generate_bracket')
                    ->label('Generate Bagan')
                    ->icon('heroicon-o-sparkles')
                    ->color('danger')
                    ->modalHeading(fn (Competition $record): string => "Generate Jadwal & Bagan — {$record->name}")
                    ->modalDescription('Sistem akan menyusun jadwal pertandingan dan bagan gugur secara otomatis berdasarkan format turnamen.')
                    ->modalWidth('md')
                    ->form([
                        Toggle::make('shuffle')
                            ->label('Acak Urutan / Undian Tim')
                            ->default(true)
                            ->onColor('success'),
                        Toggle::make('reset_existing')
                            ->label('Hapus Jadwal Lama Sebelum Generate')
                            ->default(true)
                            ->onColor('danger')
                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Jika aktif, seluruh jadwal pertandingan lama di kompetisi ini akan diganti dengan hasil generate baru.'),
                        TextInput::make('default_venue')
                            ->label('Stadion Default')
                            ->placeholder('Contoh: Stadion Gelora Bung Karno'),
                    ])
                    ->action(function (Competition $record, array $data): void {
                        $count = TournamentGeneratorService::generate(
                            $record,
                            (bool) ($data['shuffle'] ?? true),
                            (bool) ($data['reset_existing'] ?? false),
                            $data['default_venue'] ?? null,
                        );

                        if ($count === 0) {
                            Notification::make()
                                ->title('Gagal Generate')
                                ->body('Minimal dibutuhkan 2 tim terverifikasi untuk men-generate jadwal & bagan.')
                                ->warning()
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->title("{$count} pertandingan berhasil di-generate!")
                            ->success()
                            ->send();
                    }),
                Action::make('seed_knockout')
                    ->label('Isi Bagan Gugur')
                    ->icon('heroicon-o-trophy')
                    ->color('warning')
                    ->visible(fn (Competition $record): bool => ($record->format ?? Competition::FORMAT_GROUP_KNOCKOUT) === Competition::FORMAT_GROUP_KNOCKOUT)
                    ->requiresConfirmation()
                    ->modalHeading('Isi Bagan Gugur dari Klasemen Grup?')
                    ->modalDescription('Tim peringkat teratas tiap grup (berdasarkan pertandingan selesai) akan otomatis dimasukkan ke babak gugur pertama.')
                    ->action(function (Competition $record): void {
                        $updated = TournamentGeneratorService::seedKnockoutFromStandings($record);
                        if ($updated === 0) {
                            Notification::make()
                                ->title('Belum Ada Klasemen')
                                ->body('Pastikan pertandingan fase grup sudah ada yang berstatus Selesai dan bagan gugur sudah di-generate.')
                                ->warning()
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->title("Bagan gugur ({$updated} laga) berhasil diisi dari klasemen grup!")
                            ->success()
                            ->send();
                    }),
                ActionGroup::make([
                    EditAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
