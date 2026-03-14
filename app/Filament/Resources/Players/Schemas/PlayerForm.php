<?php

namespace App\Filament\Resources\Players\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PlayerForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        
        // Null checking untuk user
        if (!$user) {
            throw new \Exception('User not authenticated');
        }
        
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
                                        ->native(false),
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
                                        ->options(fn () => Cache::remember('provinces', 3600, function () {
                                            try {
                                                $response = Http::timeout(30)->retry(3, 1000)->get('https://wilayah.web.id/api/provinces');
                                                if (!$response->successful()) {
                                                    Log::warning('Province API returned non-successful status: ' . $response->status());
                                                    return self::getFallbackProvinces();
                                                }
                                                $data = $response->json();
                                                if (!isset($data['data']) || !is_array($data['data'])) {
                                                    Log::warning('Province API returned invalid data structure');
                                                    return self::getFallbackProvinces();
                                                }
                                                return collect($data['data'])->pluck('name', 'code');
                                            } catch (\Throwable $e) {
                                                Log::error('Failed to fetch provinces: ' . $e->getMessage());
                                                return self::getFallbackProvinces();
                                            }
                                        }))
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

                                            return Cache::remember("regencies_{$province}", 3600, function () use ($province) {
                                                try {
                                                    $response = Http::timeout(30)->retry(3, 1000)->get("https://wilayah.web.id/api/regencies/$province");
                                                    if (!$response->successful()) {
                                                        Log::warning("Regency API returned non-successful status for province {$province}: " . $response->status());
                                                        return [];
                                                    }
                                                    $data = $response->json();
                                                    if (!isset($data['data']) || !is_array($data['data'])) {
                                                        Log::warning("Regency API returned invalid data structure for province {$province}");
                                                        return [];
                                                    }
                                                    return collect($data['data'])->pluck('name', 'code');
                                                } catch (\Throwable $e) {
                                                    Log::error("Failed to fetch regencies for province {$province}: " . $e->getMessage());
                                                    return [];
                                                }
                                            });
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
    
    /**
     * Fallback provinces data jika API tidak tersedia
     */
    private static function getFallbackProvinces(): array
    {
        return [
            '11' => 'ACEH',
            '12' => 'SUMATERA UTARA',
            '13' => 'SUMATERA BARAT',
            '14' => 'RIAU',
            '15' => 'JAMBI',
            '16' => 'SUMATERA SELATAN',
            '17' => 'BENGKULU',
            '18' => 'LAMPUNG',
            '19' => 'KEPULAUAN BANGKA BELITUNG',
            '21' => 'KEPULAUAN RIAU',
            '31' => 'DKI JAKARTA',
            '32' => 'JAWA BARAT',
            '33' => 'JAWA TENGAH',
            '34' => 'DI YOGYAKARTA',
            '35' => 'JAWA TIMUR',
            '36' => 'BANTEN',
            '51' => 'BALI',
            '52' => 'NUSA TENGGARA BARAT',
            '53' => 'NUSA TENGGARA TIMUR',
            '61' => 'KALIMANTAN BARAT',
            '62' => 'KALIMANTAN TENGAH',
            '63' => 'KALIMANTAN SELATAN',
            '64' => 'KALIMANTAN TIMUR',
            '65' => 'KALIMANTAN UTARA',
            '71' => 'SULAWESI UTARA',
            '72' => 'SULAWESI TENGAH',
            '73' => 'SULAWESI SELATAN',
            '74' => 'SULAWESI TENGGARA',
            '75' => 'GORONTALO',
            '76' => 'SULAWESI BARAT',
            '81' => 'MALUKU',
            '82' => 'MALUKU UTARA',
            '91' => 'PAPUA BARAT',
            '94' => 'PAPUA',
        ];
    }
}
