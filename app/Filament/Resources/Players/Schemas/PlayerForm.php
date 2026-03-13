<?php

namespace App\Filament\Resources\Players\Schemas;

use App\Models\Province;
use App\Models\Regency;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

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
                            Grid::make(4)->schema([
                                Select::make('team_id')
                                    ->label('Tim')
                                    ->relationship('team', 'name')
                                    ->required()
                                    ->disabled(!$isAdmin) 
                                    ->dehydrated(true) 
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
                                        // ->createOptionForm([
                                        //     TextInput::make('code')
                                        //         ->required(),
                                        //     TextInput::make('name')
                                        //         ->required(),
                                        // ])
                                        ,
                                    TextInput::make('back_number')
                                        ->label('Nomor Punggung')
                                        ->required()
                                        ->numeric()
                                        ->minValue(1)
                                        ->maxValue(99)
                                        ->rule('integer'),
                                        
                                    Select::make('province_id')
                                        ->label('Provinsi')
                                        ->required()
                                        ->searchable()
                                        ->options(function () {
                                            $response = Http::get('https://wilayah.web.id/api/provinces');

                                            return collect($response['data'])
                                                ->pluck('name', 'code');
                                        })
                                        ->live()
                                        ->afterStateUpdated(function ($state, callable $set) {
                                            $set('regency_id', null);
                                        })
                                        ->native(false),

                                    Select::make('regency_id')
                                        ->label('Kabupaten / Kota')
                                        ->required()
                                        ->searchable()
                                        ->options(function (callable $get) {

                                            $province = $get('province_id');

                                            if (!$province) return [];

                                            $response = Http::get("https://wilayah.web.id/api/regencies/$province");

                                            return collect($response['data'])
                                                ->pluck('name', 'code');
                                        })
                                        ->live()
                                        ->native(false),

                                    Select::make('is_verified')
                                            ->label('Verifikasi')
                                            ->options([
                                                '1' => 'Ya, Verifikasi Sekarang',
                                                '0' => 'Tidak, Verifikasi Nanti',
                                            ])
                                            ->default(1)
                                            ->required()
                                            ->native(false)
                                            ->visible(fn () => $isAdmin),
                                    
                                ]),
                        ]),
    
                    Section::make('Berkas Pendukung')
                        ->schema([
                            Grid::make(3)->schema([
                                SpatieMediaLibraryFileUpload::make('foto')
                                    ->label('Foto')
                                    ->required()
                                    ->maxSize(2048)
                                    ->image()
                                    ->openable()
                                    ->previewable(false)
                                    ->collection('foto')
                                    ->conversion('preview')
                                    ->disk('public')
                                    ->conversionsDisk('public'),
                                    
                                SpatieMediaLibraryFileUpload::make('kartu_identitas')
                                    ->label('KTP/SIM/Kartu Pelajar')
                                    ->required()
                                    ->image()                                    
                                    ->maxSize(2048)                                   
                                    ->previewable(false)
                                    ->openable()
                                    ->collection('kartu_identitas')
                                    ->conversion('preview')
                                    ->disk('public')
                                    ->conversionsDisk('public'),

                                SpatieMediaLibraryFileUpload::make('ijazah')
                                    ->label('Ijazah Terakhir')
                                    ->required()
                                    ->image()                                   
                                    ->maxSize(2048)                                    
                                    ->previewable(false)
                                    ->openable()
                                    ->collection('ijazah')
                                    ->conversion('preview')
                                    ->disk('public')
                                    ->conversionsDisk('public'),

                                SpatieMediaLibraryFileUpload::make('kk')
                                    ->label('Kartu Kelurga')
                                    ->required()
                                    ->image()                                   
                                    ->maxSize(2048)                                    
                                    ->previewable(false)
                                    ->openable()
                                    ->collection('kk')
                                    ->conversion('preview')
                                    ->disk('public')
                                    ->conversionsDisk('public'),

                                SpatieMediaLibraryFileUpload::make('akta_kelahiran')
                                    ->label('Akta Kelahiran')
                                    ->required()
                                    ->image()                                    
                                    ->maxSize(2048)                                    
                                    ->previewable(false)
                                    ->openable()
                                    ->collection('akta_kelahiran')
                                    ->conversion('preview')
                                    ->disk('public')
                                    ->conversionsDisk('public'),
                            ])
                        ]),
                ])->columnSpanFull()
            ]);
    }
}
