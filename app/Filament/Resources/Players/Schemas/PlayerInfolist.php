<?php

namespace App\Filament\Resources\Players\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PlayerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Pemain & Tim')
                    ->inlineLabel()
                    ->description('Informasi dasar mengenai pemain dan tim yang diikuti.')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama Pemain'),

                        TextEntry::make('team.name')
                            ->label('Tim')
                            ->badge()
                            ->color('primary'),

                        TextEntry::make('nik')
                            ->label('NIK')
                            ->copyable(),

                        TextEntry::make('competitions.name')
                            ->label('Riwayat Kompetisi')
                            ->placeholder('Tidak ada atau belum terdaftar'),

TextEntry::make('asal_daerah')
    ->label('Asal Daerah')
    ->state(function ($record) {
        $provinceId = $record->province_id;
        $regencyId  = $record->regency_id;

        if (!$provinceId && !$regencyId) {
            return '-';
        }

        // Cache province name (optional, biar cepat)
        $provinceName = Cache::remember("province_name_{$provinceId}", now()->addHours(24), function () use ($provinceId) {
            $response = Http::get("https://wilayah.web.id/api/provinces");
            $data = $response->json()['data'] ?? [];
            $province = collect($data)->firstWhere('code', $provinceId);
            return $province['name'] ?? 'Provinsi Tidak Ditemukan';
        });

        // Cache regency name
        $regencyName = Cache::remember("regency_name_{$regencyId}", now()->addHours(24), function () use ($regencyId) {
            // Ambil province_id dari regency_id (ambil 2 digit pertama)
            $provinceIdFromRegency = substr($regencyId, 0, 2);
            $response = Http::get("https://wilayah.web.id/api/regencies/{$provinceIdFromRegency}");
            $data = $response->json()['data'] ?? [];
            $regency = collect($data)->firstWhere('code', $regencyId);
            return $regency['name'] ?? 'Kab/Kota Tidak Ditemukan';
        });

        $regencyShort = str_replace(['Kabupaten ', 'Kota '], ['Kab. ', ''], $regencyName);

        return Str::title("{$regencyShort}, {$provinceName}");
    }),

                        TextEntry::make('is_verified')
                            ->label('Status Verifikasi')
                            ->badge()
                            ->formatStateUsing(fn (bool $state) => $state ? 'Terverifikasi' : 'Belum Verifikasi')
                            ->color(fn (bool $state) => $state ? 'success' : 'danger'),

                        TextEntry::make('position.code')
                            ->label('Posisi')
                            ->badge()
                            ->color('info'),

                        TextEntry::make('created_at')
                            ->label('Tanggal Dibuat')
                            ->dateTime()
                            ->placeholder('-'),

                        TextEntry::make('back_number')
                            ->label('Nomor Punggung')
                            ->badge()
                            ->numeric(),

                        TextEntry::make('updated_at')
                            ->label('Terakhir Diubah')
                            ->dateTime()
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                Section::make('Berkas')
                    ->description('Lampiran foto resmi dan dokumen pemain.')
                    ->schema([
                        Grid::make(3)->schema([
                            SpatieMediaLibraryImageEntry::make('foto')
                                ->label('Foto Pemain')
                                ->collection('foto')
                                ->imageGallery()
                                ->grow(false),
                            SpatieMediaLibraryImageEntry::make('kartu_identitas')
                                ->label('KTP/SIM/Kartu Pelajar')
                                ->collection('kartu_identitas')
                                ->imageGallery()
                                ->grow(false),
                            SpatieMediaLibraryImageEntry::make('ijazah')
                                ->label('Ijazah Terakhir')
                                ->collection('ijazah')
                                ->imageGallery()
                                ->grow(false),
                            SpatieMediaLibraryImageEntry::make('kk')
                                ->label('Kartu Keluarga')
                                ->collection('kk')
                                ->imageGallery()
                                ->grow(false),
                            SpatieMediaLibraryImageEntry::make('akta_kelahiran')
                                ->label('Akta Kelahiran')
                                ->collection('akta_kelahiran')
                                ->imageGallery()
                                ->grow(false),
                        ])
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
