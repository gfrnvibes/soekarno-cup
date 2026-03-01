<?php

namespace App\Filament\Resources\Teams;

use UnitEnum;
use BackedEnum;
use App\Models\Team;
use App\Models\User;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Support\Enums\Alignment;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use App\Filament\Resources\Teams\Pages\ManageTeams;

class TeamResource extends Resource
{
    protected static ?string $model = Team::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::UserGroup;
    protected static ?int $navigationSort = 1;
    protected static ?string $label = 'Pendaftaran Tim Awal';
    protected static string|UnitEnum|null $navigationGroup = 'Kelola Pendaftaran Tim';

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('admin');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(1)
                    ->schema([
                        // Select::make('competition_id')
                        //     ->label('Kompetisi')
                        //     ->relationship('competition', 'name')
                        //     ->getOptionLabelFromRecordUsing(
                        // fn ($record) => "{$record->season_year} - {$record->name}"
                        //     )
                        //     ->preload()
                        //     ->searchable()
                        //     ->required(),
                        TextInput::make('name')
                            ->label('Nama Team')
                            ->required(),
                        TextInput::make('asal_daerah')
                            ->label('Asal Daerah')
                            ->required(),
                        Select::make('user_id') // Pastikan menggunakan nama kolom foreign key (biasanya user_id)
                            ->label('Penanggung Jawab')
                            ->relationship(
                                'user', 
                                'name', 
                                fn ($query) => $query->whereDoesntHave('roles', function ($query) {
                                    $query->where('name', 'admin');
                                })
                            )
                            ->preload()
                            ->searchable()
                            ->native(false)
                            ->required(),
                        Toggle::make('is_verified')
                            ->label('Verifikasi')
                            ->onColor('success')
                            ->offColor('danger')
                            ->offIcon(Heroicon::XCircle)
                            ->onIcon(Heroicon::CheckBadge)
                            ->required(),
                    ])->columnSpanFull()
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('Penanggung Jawab')
                    ->badge(),
                TextEntry::make('name')
                    ->label('Nama Tim'),
                TextEntry::make('is_verified')
                    ->label('Status Verifikasi')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Terverifikasi' : 'Belum Verifikasi')
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger'),
                TextEntry::make('created_at')
                    ->label('Dibuat pada')
                    ->dateTime('l, d/m/y, H:i')
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label('Diubah pada')
                    ->dateTime('l, d/m/y, H:i')
                    ->placeholder('-'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Tim')
                    ->searchable(),
                TextColumn::make('asal_daerah')
                    ->label('Asal Daerah')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Penanggung Jawab')
                    ->badge()
                    ->searchable(),
                IconColumn::make('is_verified')
                    ->label('Verifikasi')
                    ->alignCenter()
                    ->boolean()
                     ->tooltip(fn ($record) => $record->is_verified ? 'Diverifikasi' : 'Belum Diverifikasi'),
                TextColumn::make('verification_notes')
                    ->label('Catatan')
                    ->placeholder('Tidak ada')
                    ->limit(20)
                    ->toggleable(),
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
                //
            ])
            ->recordActions([
                Action::make('pdf')
                    ->label('Surat Keputusan')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->visible(function (?Team $record): bool {

                        if (!$record || !$record->is_verified) {
                            return false;
                        }

                        // Pastikan ada staff & player
                        $hasStaff = $record->staffs()->exists();
                        $hasPlayers = $record->players()->exists();

                        if (!$hasStaff || !$hasPlayers) {
                            return false;
                        }

                        // Cek apakah ada yang belum verified
                        $hasUnverifiedStaff = $record->staffs()
                            ->where('is_verified', false)
                            ->exists();

                        $hasUnverifiedPlayer = $record->players()
                            ->where('is_verified', false)
                            ->exists();

                        return !$hasUnverifiedStaff && !$hasUnverifiedPlayer;
                    })

                    ->action(function ($record) {
                        // Logika generate PDF
                        $pdf = Pdf::loadView('template-surat', ['record' => $record]);
                        
                        // Return stream agar langsung ter-download
                        return response()->streamDownload(function () use ($pdf) {
                            echo $pdf->output();
                        }, "surat-{$record->id}.pdf");
                    }),
                Action::make('verify_team')
                        ->label('Verifikasi')
                        ->icon('heroicon-o-check-circle')
                        ->color('info')
                        ->visible(fn (Team $record): bool => 
                            auth()->user()->hasRole('admin') && !$record->is_verified
                        )
                        ->modalIcon('heroicon-o-exclamation-triangle')
                        ->modalAlignment(Alignment::Center)
                        ->modalHeading('Konfirmasi Verifikasi')
                        ->modalDescription('Apakah Anda yakin? Setelah status verifikasi ini disimpan, Anda tidak dapat mengubahnya kembali.')
                        ->modalSubmitActionLabel('Ya, Simpan Status')
                        ->modalHeading(fn (Team $record): string => "Verifikasi Team: {$record->name}")
                        ->modalWidth('md')
                        ->closeModalByClickingAway(false)
                        ->form([
                            Select::make('is_verified')
                                ->label('Status')
                                ->options([
                                    true => 'Verifikasi (Valid)',
                                    false => 'Tolak (Tidak Valid)',
                                ])
                                ->required()
                                ->live()
                                ->native(false)
                                ->default(fn (Team $record) => $record->is_verified),

                            Textarea::make('verification_note')
                                ->label('Catatan / Alasan')
                                ->placeholder('Masukkan alasan jika ditolak...')
                                ->rows(3)
                                ->helperText('Catatan ini akan dikirimkan/dilihat oleh player.')
                                ->columnSpanFull(),
                        ])
                        ->action(function (Team $record, array $data): void {
                            $record->update([
                                'is_verified' => $data['is_verified'],
                                'verification_note' => $data['verification_note'], // Pastikan kolom ini ada di database
                            ]);
                        })
                        ->successNotificationTitle('Status verifikasi berhasil diperbarui'),
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make()
                        ->modalWidth('md'),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTeams::route('/'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $user = auth()->user();
        $query = static::getModel()::where('is_verified', false);

        if (! $user->hasRole('admin')) {
            $query->where('team_id', $user->team_id);
        }

        $count = $query->count();

        return $count > 0 ? (string) $count : null;
    }

        public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah Tim yang belum diverifikasi';
    }

}
