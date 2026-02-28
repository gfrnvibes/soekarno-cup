<?php

namespace App\Filament\Resources\Players\Schemas;

use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class PlayerForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        $isAdmin = $user->hasRole('admin');
        $userTeamId = $user->team?->id;

        return $schema
            ->components([
                Grid::make(1)->schema([
                    Section::make('Informasi Pemain')
                        ->schema([
                            Grid::make(3)->schema([
                                Select::make('team_id')
                                    ->label('Tim')
                                    ->relationship('team', 'name')
                                    ->required()
                                    // 1. Admin bisa pilih, tapi User biasa akan terkunci (disabled)
                                    ->disabled(!$isAdmin) 
                                    // 2. Penting: Agar data tetap terkirim ke DB saat save meski di-disable
                                    ->dehydrated(true) 
                                    // 3. Set default ke tim milik user tersebut jika dia bukan admin
                                    ->default(fn () => !$isAdmin ? $userTeamId : null)
                                    ->searchable()
                                    ->preload(),
                                TextInput::make('name')
                                    ->label('Nama Lengkap Pemain')
                                    ->required(),
                                TextInput::make('nik')
                                    ->label('NIK')
                                    ->required()
                                    ->regex('/^\d+$/')
                                    ->rule('digits:16')
                                    ->validationMessages([
                                        'unique' => 'NIK ini sudah terdaftar.',
                                        'digits' => 'NIK harus terdiri dari 16 digit.',
                                        'regex' => 'NIK hanya boleh berisi angka.',
                                    ]),
                            ]),
                            Grid::make(3)
                                ->schema([
                                    Select::make('position_id')
                                        ->label('Posisi')
                                        ->relationship('position', 'code')
                                        ->getOptionLabelFromRecordUsing(
                                            fn ($record) => "{$record->code} ({$record->name})"
                                        )
                                        ->preload()
                                        ->searchable()
                                        ->required()
                                        ->native(false)
                                        ->createOptionForm([
                                            TextInput::make('code')
                                                ->required(),
                                            TextInput::make('name')
                                                ->required(),
                                        ]),
                                    TextInput::make('back_number')
                                        ->label('Nomor Punggung')
                                        ->required()
                                        ->numeric()
                                        ->minValue(1)
                                        ->maxValue(99)
                                        ->rule('integer'),
                                    Select::make('is_verified')
                                        ->label('Verifikasi')
                                        ->options([
                                            '1' => 'Ya, Verifikasi Sekarang',
                                            '0' => 'Tidak, Verifikasi Nanti',
                                        ])
                                        ->required()
                                        ->native(false)
                                ]),
                        ]),
    
                    Section::make('Berkas Pendukung')
                        ->schema([
                            Grid::make(2)->schema([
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
                            ])
                        ]),
                ])->columnSpanFull()
            ]);
    }
}
