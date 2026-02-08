<?php

namespace App\Filament\Resources\Players\Schemas;

use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class PlayerForm
{
    public static function configure(Schema $schema): Schema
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
                    ->label('NIK')
                    ->required(),
                TextInput::make('back_number')
                    ->label('Nomor Punggung')
                    ->required()
                    ->numeric(),
                Toggle::make('is_verified')
                    ->required(),
                SpatieMediaLibraryFileUpload::make('foto')
                    ->label('Foto')
                    ->collection('foto')
                    ->disk('local')
                    ->multiple()
                    ->image()
                    ->conversion('preview')
                    ->conversionsDisk('local'),
                SpatieMediaLibraryFileUpload::make('dokumen')
                    ->label('Dokumen')
                    ->collection('dokumen')
                    ->disk('local')
                    ->multiple()
                    ->image()
                    ->conversion('preview')
                    ->conversionsDisk('local')
            ]);
    }
}
