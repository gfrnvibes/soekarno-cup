<?php

namespace App\Filament\Resources\Players\Schemas;

use Filament\Schemas\Schema;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;

class PlayerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('team_id')
                    ->numeric(),
                TextEntry::make('name'),
                TextEntry::make('nik'),
                TextEntry::make('back_number')
                    ->numeric(),
                IconEntry::make('is_verified')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                SpatieMediaLibraryImageEntry::make('foto')
                    ->collection('foto')
            ]);
    }
}
