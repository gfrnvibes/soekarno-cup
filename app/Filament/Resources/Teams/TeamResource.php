<?php

namespace App\Filament\Resources\Teams;

use App\Filament\Resources\Teams\Pages\ManageTeams;
use App\Filament\Resources\Teams\Pages\ViewTeam;
use App\Filament\Resources\Teams\RelationManagers\PlayersRelationManager;
use App\Filament\Resources\Teams\RelationManagers\StaffsRelationManager;
use Relaticle\ActivityLog\Filament\RelationManagers\ActivityLogRelationManager;
use Filament\Schemas\Components\Section;
use App\Models\Team;
use App\Models\User;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\Database\Eloquent\Builder;
use UnitEnum;

class TeamResource extends Resource
{
    protected static ?string $model = Team::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::UserGroup;
    protected static ?int $navigationSort = 3;
    protected static ?string $label = 'Tim';
    protected static ?string $pluralLabel = 'Tim';
    protected static ?string $navigationLabel = 'Tim';
    protected static string|UnitEnum|null $navigationGroup = 'Verifikasi Awal';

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
                        TextInput::make('name')
                            ->label('Nama Tim')
                            ->required(),
                        TextInput::make('asal_daerah')
                            ->label('Asal Daerah')
                            ->required(),
                        Select::make('user_id')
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
                        Select::make('is_verified')
                            ->label('Verifikasi')
                            ->options([
                                '1' => 'Ya, Verifikasi Sekarang',
                                '0' => 'Tidak, Verifikasi Nanti',
                            ])
                            ->default(1)
                            ->required()
                            ->native(false)
                    ])->columnSpanFull()
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Tim')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama Tim')
                            ->weight('bold'),
                        TextEntry::make('asal_daerah')
                            ->label('Asal Daerah'),
                        TextEntry::make('user.name')
                            ->label('Penanggung Jawab')
                            ->badge(),
                        TextEntry::make('is_verified')
                            ->label('Status Verifikasi')
                            ->badge()
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Terverifikasi' : 'Belum Verifikasi')
                            ->color(fn (bool $state): string => $state ? 'success' : 'danger'),
                        TextEntry::make('staffs_summary')
                            ->label('Official Terverifikasi')
                            ->state(fn (Team $record): string => $record->staffs()->where('is_verified', true)->count() . ' / ' . $record->staffs()->count())
                            ->badge()
                            ->color('info'),
                        TextEntry::make('players_summary')
                            ->label('Pemain Terverifikasi')
                            ->state(fn (Team $record): string => $record->players()->where('is_verified', true)->count() . ' / ' . $record->players()->count())
                            ->badge()
                            ->color('info'),
                        TextEntry::make('verification_notes')
                            ->label('Catatan Verifikasi')
                            ->placeholder('Tidak ada catatan')
                            ->columnSpanFull(),
                        TextEntry::make('created_at')
                            ->label('Dibuat pada')
                            ->dateTime('l, d/m/y, H:i')
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->label('Diubah pada')
                            ->dateTime('l, d/m/y, H:i')
                            ->placeholder('-'),
                    ])
                    ->columnSpanFull(),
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
                Action::make('verify_team')
                        ->label('Verifikasi')
                        ->icon('heroicon-o-check-circle')
                        ->color('info')
                        ->visible(fn (Team $record): bool => 
                            auth()->user()->hasRole('admin') && 
                            !$record->is_verified &&

                            $record->staffs->isNotEmpty() && 
                            $record->staffs->every(fn ($staff) => $staff->is_verified) &&
                            
                            $record->players->isNotEmpty() && 
                            $record->players->every(fn ($player) => $player->is_verified)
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
                                ->hintIcon('heroicon-m-information-circle', tooltip: 'Catatan ini akan dikirimkan/dilihat oleh tim.')
                                ->columnSpanFull(),
                        ])
                        ->action(function (Team $record, array $data): void {
                            $record->update([
                                'is_verified' => $data['is_verified'],
                                'verification_note' => $data['verification_note'], 
                            ]);
                        })
                        ->successNotificationTitle('Status verifikasi berhasil diperbarui'),
                ViewAction::make()
                    ->label('Detail'),
                ActionGroup::make([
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

    public static function getRelations(): array
    {
        return [
            StaffsRelationManager::class,
            PlayersRelationManager::class,
            ActivityLogRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTeams::route('/'),
            'view' => ViewTeam::route('/{record}'),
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
