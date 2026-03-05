<?php

namespace App\Filament\Resources\Players;

use App\Filament\Resources\Players\Pages\CreatePlayer;
use App\Filament\Resources\Players\Pages\EditPlayer;
use App\Filament\Resources\Players\Pages\ListPlayers;
use App\Filament\Resources\Players\Pages\PlayerCard;
use App\Filament\Resources\Players\Pages\ViewPlayer;
use App\Filament\Resources\Players\Schemas\PlayerForm;
use App\Filament\Resources\Players\Schemas\PlayerInfolist;
use App\Filament\Resources\Players\Tables\PlayersTable;
use App\Models\Competition;
use App\Models\Player;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PlayerResource extends Resource
{
    protected static ?string $model = Player::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUser;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::User;
    protected static ?int $navigationSort = 5;
    protected static ?string $navigationLabel = 'Pendaftaran Pemain Awal';

    protected static string|UnitEnum|null $navigationGroup = 'Kelola Pendaftaran Tim';

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Jumlah Pemain yang belum diverifikasi';
    }

    public static function canCreate(): bool
    {
        $activeCompetition = Competition::where('is_active', true)->first();
        
        if (!$activeCompetition) return false;

        $phase = $activeCompetition->phases()
            ->where('phase_code', 'PLAYER_REGISTRATION')
            ->first();

        return $phase ? $phase->isOpen() : false;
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

    public static function form(Schema $schema): Schema
    {
        return PlayerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PlayerInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PlayersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPlayers::route('/'),
            'create' => CreatePlayer::route('/create'),
            'view' => ViewPlayer::route('/{record}'),
            'edit' => EditPlayer::route('/{record}/edit'),
            // 'view_card' => PlayerCard::route('/{record}/card')
        ];
    }
}
