<?php

namespace App\Filament\Resources\Players;

use UnitEnum;
use BackedEnum;
use App\Models\Player;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Tables\Filters\Filter;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Illuminate\Contracts\Database\Eloquent\Builder;
use App\Filament\Resources\Players\Pages\ManagePlayers;

class PlayerResource extends Resource
{
    protected static ?string $model = Player::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUser;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::User;
    protected static ?int $navigationSort = 2;
    protected static string|UnitEnum|null $navigationGroup = 'Kelola Tim';

    public static function form(Schema $schema): Schema
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');

        return $schema
            ->components([
                // Jika Admin: Tampil Select. Jika bukan: Hidden.
                Select::make('team_id')
                    ->label('Tim')
                    ->relationship('team', 'name')
                    ->required()
                    // Jika bukan admin, maka disable
                    ->disabled(!$isAdmin) 
                    // PAKSA tetap terkirim ke database meskipun disabled
                    ->dehydrated(true) 
                    // Set default untuk non-admin
                    ->default($isAdmin ? null : $user->team_id)
                    ->searchable()
                    ->preload(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('nik')
                    ->required(),
                TextInput::make('back_number')
                    ->required()
                    ->numeric(),
                Toggle::make('is_verified')
                    ->required(),
                FileUpload::make('media_photo')
                    ->label('Foto')
                    ->image()
                    ->maxSize(5120)
                    ->directory('players')
                    ->visibility('public'),
                FileUpload::make('media_documents')
                    ->label('Dokumen')
                    ->multiple()
                    ->maxSize(10240)
                    ->directory('players/documents')
                    ->visibility('public'),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('team.name')
                    ->label('Nama Tim'),
                TextEntry::make('name')
                    ->label('Nama Pemain'),
                TextEntry::make('nik')
                    ->label('NIK'),
                TextEntry::make('back_number')
                    ->label('No. Punggung')
                    ->numeric(),
                IconEntry::make('is_verified')
                    ->label('Verifikasi')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label('Diupdate')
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
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ])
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
            'index' => ManagePlayers::route('/'),
        ];
    }
}
