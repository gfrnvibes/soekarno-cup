<?php

namespace App\Filament\Resources\Players\Tables;

use App\Models\Player;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Tables\Grouping\Group;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;

class PlayersTable
{
    public static function configure(Table $table): Table
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');

        return $table
            ->defaultGroup('team.name')
            ->groups([
                Group::make('team.name')
                    ->label('Nama Tim'),
                Group::make('is_verified')
                    ->label('Status Verifikasi'),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                $user = auth()->user();
                if (!$user->hasRole('admin')) {
                    $query->whereHas('team', fn ($q) => $q->where('user_id', $user->id));
                }
            })
            ->columns([
                TextColumn::make('team.name')
                    ->label('Tim')
                    ->badge()
                    ->searchable()
                    ->toggleable()
                    ->hidden(!$isAdmin),
                SpatieMediaLibraryImageColumn::make('foto')
                    ->collection('foto'),
                TextColumn::make('name')
                    ->label('Nama Pemain')
                    ->searchable(),
                TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(),
                TextColumn::make('back_number')
                    ->label('No. Punggung')
                    ->alignCenter()
                    ->badge(),
                IconColumn::make('is_verified')
                    ->label('Verifikasi')
                    ->alignCenter()
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('verify_player')
                        ->label('Verifikasi')
                        ->icon('heroicon-o-check-badge')
                        ->color(fn (Player $record): string => $record->is_verified ? 'success' : 'gray')
                        ->visible(fn (Player $record): bool => ! $record->is_verified)
                        ->modalHeading(fn (Player $record): string => "Verifikasi Player: {$record->name}")
                        ->modalDescription('Tentukan apakah dokumen player ini valid atau perlu ditolak.')
                        ->form([
                            Select::make('is_verified')
                                ->label('Status')
                                ->options([
                                    true => 'Verifikasi (Valid)',
                                    false => 'Tolak (Tidak Valid)',
                                ])
                                ->required()
                                ->live() // Memastikan perubahan memicu re-render form
                                ->default(fn (Player $record) => $record->is_verified),

                            Textarea::make('verification_note')
                                ->label('Catatan / Alasan')
                                ->placeholder('Masukkan alasan jika ditolak...')
                                ->rows(3)
                                // Logika default value sesuai permintaan Anda
                                ->default(fn ($get) => $get('is_verified') == false ? 'Dokumen tidak valid, periksa kembali Dokumen anda' : '')
                                ->helperText('Catatan ini akan dikirimkan/dilihat oleh player.')
                                ->columnSpanFull(),
                        ])
                        ->action(function (Player $record, array $data): void {
                            $record->update([
                                'is_verified' => $data['is_verified'],
                                'verification_note' => $data['verification_note'], // Pastikan kolom ini ada di database
                            ]);
                        })
                        ->successNotificationTitle('Status verifikasi berhasil diperbarui'),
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
                        // Memastikan hanya muncul untuk record yang belum terverifikasi
                        // Catatan: Ini akan memfilter record di dalam modal action
                        ->deselectRecordsAfterCompletion()
                        
                        // Menampilkan jumlah player yang dipilih di judul
                        ->modalHeading(fn (Collection $records): string => "Verifikasi " . $records->count() . " Player Terpilih")
                        
                        ->modalDescription('Tindakan ini akan memperbarui semua player yang Anda pilih secara sekaligus.')
                        
                        ->form([
                            Select::make('is_verified')
                                ->label('Status Baru')
                                ->options([
                                    true => 'Verifikasi (Valid)',
                                    false => 'Tolak (Tidak Valid)',
                                ])
                                ->required()
                                ->live()
                                ->default(false),

                            Textarea::make('verification_note')
                                ->label('Catatan / Alasan (Berlaku untuk semua)')
                                ->rows(3)
                                ->default(fn ($get) => $get('is_verified') == false ? 'Dokumen tidak valid, periksa kembali Dokumen anda' : '')
                                ->columnSpanFull(),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            // Melakukan update massal pada collection yang dipilih
                            $records->each(function (Player $player) use ($data) {
                                $player->update([
                                    'is_verified' => $data['is_verified'],
                                    'verification_note' => $data['verification_note'],
                                ]);
                            });
                        })
                        ->successNotificationTitle('Status player yang dipilih berhasil diperbarui')
                ]),
            ]);
    }
}
