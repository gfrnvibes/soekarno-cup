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
                TextEntry::make('name')
                    ->label('Nama Pemain'),
                TextEntry::make('team.name')
                    ->label('Tim')
                    ->badge(),
                TextEntry::make('nik')
                    ->label('NIK'),
                TextEntry::make('back_number')
                    ->label('Nomor Punggung')
                    ->badge()
                    ->numeric(),
                IconEntry::make('is_verified')
                    ->label('Status Verifikasi')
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
