<?php

namespace App\Filament\Resources\Competitions\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CompetitionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                ->schema([

                    Section::make('Informasi Utama')
                        ->schema([
                            TextInput::make('name')
                                ->label('Nama Kompetisi')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('title')
                                ->label('Judul / Tagline')
                                ->maxLength(255),

                            TextInput::make('level')
                                ->label('Level')
                                ->required()
                                ->maxLength(100),

                            TextInput::make('season_year')
                                ->label('Tahun Musim')
                                ->numeric()
                                ->required()
                                ->minValue(2000)
                                ->maxValue(date('Y') + 5),
                        ])
                        ->columnSpan(1),

                    Section::make('Periode & Status')
                        ->schema([
                            DatePicker::make('start_date')
                                ->label('Tanggal Mulai')
                                ->required(),

                            DatePicker::make('end_date')
                                ->label('Tanggal Selesai')
                                ->required()
                                ->after('start_date'),

                            Toggle::make('is_active')
                                ->label('Aktifkan Kompetisi')
                                ->onColor('success')
                                ->offColor('danger')
                                ->inline(false),
                        ])
                        ->columnSpan(1),

                    Section::make('Branding')
                        ->schema([
                            FileUpload::make('banner')
                                ->label('Banner')
                                ->image()
                                ->directory('competitions/banner')
                                ->imagePreviewHeight('150')
                                ->maxSize(2048),

                            FileUpload::make('logo')
                                ->label('Logo')
                                ->image()
                                ->directory('competitions/logo')
                                ->imagePreviewHeight('120')
                                ->maxSize(1024),

                            ColorPicker::make('theme_color')
                                ->label('Warna Tema'),
                        ])
                        ->columnSpan(1),

                    Section::make('Deskripsi')
                        ->schema([
                            Textarea::make('description')
                                ->label('Deskripsi Kompetisi')
                                ->rows(5)
                                ->columnSpanFull(),
                        ])
                        ->columnSpan(1),
                ])
                ->columnSpanFull(),
            ]);
    }
}
