<?php

namespace App\Filament\Resources\Staff;

use UnitEnum;
use BackedEnum;
use App\Models\Staff;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Actions\DeleteAction;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use App\Filament\Resources\Staff\Pages\ManageStaff;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class StaffResource extends Resource
{
    protected static ?string $model = Staff::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Users;
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationLabel = 'Kelola Staff';

    protected static string|UnitEnum|null $navigationGroup = 'Kelola Tim';

    public static function form(Schema $schema): Schema
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');
        $myTeamId = $user->team?->id;

        return $schema
            ->components([
                Section::make('Identitas Diri')
                    ->schema([
                        Grid::make(1)
                            ->schema([
                                Select::make('team_id')
                                    ->label('Tim')
                                    ->relationship('team', 'name')
                                    ->default(fn () => !$isAdmin ? $myTeamId : null)
                                    ->preload()
                                    ->searchable()
                                    ->native(false)
                                    ->disabled(!$isAdmin)
                                    ->dehydrated(true)
                                    ->required(),
                                
                                TextInput::make('name')
                                    ->label('Nama Lengkap')
                                    ->required(),
        
                                TextInput::make('position')
                                    ->label('Jabatan')
                                    ->required(),
        
                                Toggle::make('is_verified')
                                    ->hidden(!$isAdmin)
                                    ->label('Verifikasi')
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->offIcon(Heroicon::XCircle)
                                    ->onIcon(Heroicon::CheckBadge)
                                    ->required(),
                                    
                            ])->columnSpanFull()
                ]),
                Section::make('Berkas Pendukung')
                    ->columnSpan(1)
                    ->schema([
                                SpatieMediaLibraryFileUpload::make('foto')
                                    ->label('Foto')
                                    ->maxSize(2048)
                                    ->image()
                                    ->openable()
                                    ->previewable(false)
                                    ->collection('foto')
                                    ->conversion('preview')
                                    ->disk('local')
                                    ->conversionsDisk('local'),
                                    
                                SpatieMediaLibraryFileUpload::make('dokumen')
                                    ->label('Dokumen (SIM/KTP, KK, Akta)')
                                    ->image()
                                    ->multiple()
                                    ->maxSize(2048)
                                    ->maxFiles(3)
                                    ->previewable(false)
                                    ->openable()
                                    ->collection('dokumen')
                                    ->conversion('preview')
                                    ->disk('local')
                                    ->conversionsDisk('local'),
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('team.name')
                    ->label('Tim')
                    ->badge(),
                TextEntry::make('name')
                    ->label('Nama Lengkap'),
                TextEntry::make('position')
                    ->label('Jabatan')
                    ->badge(),
                IconEntry::make('is_verified')
                    ->label('Verifikasi')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');

        return $table
            ->defaultGroup('team.name')
            ->modifyQueryUsing(function (Builder $query) {
                $user = auth()->user();
                if (!$user->hasRole('admin')) {
                    $query->whereHas('team', fn ($q) => $q->where('user_id', $user->id));
                }
            })
            ->columns([
                TextColumn::make('team.name')
                    ->label('Nama Tim')
                    ->badge()
                    ->searchable()
                    ->toggleable()
                    ->hidden(!$isAdmin),
                TextColumn::make('name')
                    ->label('Nama Staff')
                    ->searchable(),
                TextColumn::make('position')
                    ->label(label: 'Jabatan')
                    ->badge()
                    ->searchable(),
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
                ViewAction::make()
                    ->extraModalFooterActions(
                        fn (Action $action): array => [
                            $action->makeModalSubmitAction('createAnother', arguments: ['another' => true]),
                        ]
                    ),
                EditAction::make(),
                DeleteAction::make(),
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
            'index' => ManageStaff::route('/'),
        ];
    }
}
