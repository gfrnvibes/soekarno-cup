<?php

namespace App\Filament\Resources\Players\Schemas;

use Filament\Infolists\Components\SpatieMediaLibraryImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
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

        // Province name dengan proteksi
        $provinceName = Cache::remember("province_name_{$provinceId}", now()->addHours(24), function () use ($provinceId) {
            try {
                $response = Http::timeout(15)
                    ->retry(2, 500)
                    ->withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36')
                    ->get('https://wilayah.web.id/api/provinces');

                if (!$response->successful()) {
                    Log::warning("Province API failed for {$provinceId}: status " . $response->status());
                    return 'Provinsi Tidak Ditemukan (API error)';
                }

                $data = $response->json()['data'] ?? [];
                $province = collect($data)->firstWhere('code', $provinceId);

                return $province['name'] ?? 'Provinsi Tidak Ditemukan';
            } catch (\Throwable $e) {
                Log::error("Province fetch error for {$provinceId}: " . $e->getMessage());
                return 'Provinsi Tidak Ditemukan (Exception)';
            }
        });

        // Regency name
        $regencyName = Cache::remember("regency_name_{$regencyId}", now()->addHours(24), function () use ($regencyId) {
            try {
                $provincePrefix = substr($regencyId, 0, 2);
                $response = Http::timeout(15)
                    ->retry(2, 500)
                    ->withUserAgent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36')
                    ->get("https://wilayah.web.id/api/regencies/{$provincePrefix}");

                if (!$response->successful()) {
                    Log::warning("Regency API failed for {$regencyId} (prov {$provincePrefix}): status " . $response->status());
                    return 'Kab/Kota Tidak Ditemukan (API error)';
                }

                $data = $response->json()['data'] ?? [];
                $regency = collect($data)->firstWhere('code', $regencyId);

                return $regency['name'] ?? 'Kab/Kota Tidak Ditemukan';
            } catch (\Throwable $e) {
                Log::error("Regency fetch error for {$regencyId}: " . $e->getMessage());
                return 'Kab/Kota Tidak Ditemukan (Exception)';
            }
        });

        $regencyShort = str_replace(['Kabupaten ', 'Kota '], ['Kab. ', ''], $regencyName);

        return Str::title(trim("{$regencyShort}, {$provinceName}"));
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
