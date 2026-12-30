<?php

namespace App\Filament\Resources\Competitions\Schemas;

use App\Models\Competition;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;

class CompetitionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(2)
                ->schema([
                    // Tabs::make('Tabs')
                    //     ->tabs([
                    //         Tab::make('Tab 1')
                    //             ->schema([

                    //             ]),
                    //         Tab::make('Tab 2')
                    //             ->schema([

                    //             ]),
                    //     ]),

                    Wizard::make([
                        Step::make('Informasi Kompetisi')
                            ->description('Informasi, Periode, dan Status')
                            ->completedIcon(Heroicon::CheckCircle)
                            ->icon(Heroicon::InformationCircle)
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Nama Kompetisi')
                                            ->required()
                                            ->placeholder('Contoh: Soekarno Cup U-20')
                                            ->maxLength(255),

                                        TextInput::make('level')
                                            ->label('Level')
                                            ->required()
                                            ->placeholder('Contoh: Provinsi, Kota/Kab')
                                            ->maxLength(100),

                                        TextInput::make('season_year')
                                            ->label('Tahun Musim')
                                            ->placeholder('Contoh: 2026/2027')
                                            ->numeric()
                                            ->required()
                                            ->minValue(2000)
                                            ->maxValue(date('Y') + 5),
                                    ]),
                                Grid::make(3)
                                    ->schema([
                                        DatePicker::make('start_date')
                                            ->label('Tanggal Mulai')
                                            ->required(),
        
                                        DatePicker::make('end_date')
                                            ->label('Tanggal Selesai')
                                            ->required()
                                            ->after('start_date'),
        
                                        Select::make('is_active')
                                            ->label('Status Kompetisi')
                                            ->options([
                                                1 => 'Aktif',
                                                0 => 'Tidak Aktif',
                                            ])
                                            ->required()
                                            ->native(false),
                                    ]),
                                Grid::make(3)
                                    ->schema([
                                        Select::make('format')
                                            ->label('Format Turnamen')
                                            ->options(Competition::formatOptions())
                                            ->default(Competition::FORMAT_GROUP_KNOCKOUT)
                                            ->live()
                                            ->native(false)
                                            ->required()
                                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Menentukan cara Bracket Generator menyusun jadwal & bagan pertandingan otomatis.'),

                                        TextInput::make('group_count')
                                            ->label('Jumlah Grup')
                                            ->numeric()
                                            ->default(2)
                                            ->minValue(1)
                                            ->maxValue(16)
                                            ->visible(fn ($get): bool => ($get('format') ?? Competition::FORMAT_GROUP_KNOCKOUT) === Competition::FORMAT_GROUP_KNOCKOUT)
                                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Jumlah grup pada fase penyisihan (mis. 2 = Grup A & B, 4 = Grup A–D).'),

                                        TextInput::make('advance_per_group')
                                            ->label('Tim Lolos per Grup')
                                            ->numeric()
                                            ->default(2)
                                            ->minValue(1)
                                            ->maxValue(4)
                                            ->visible(fn ($get): bool => ($get('format') ?? Competition::FORMAT_GROUP_KNOCKOUT) === Competition::FORMAT_GROUP_KNOCKOUT)
                                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Jumlah tim teratas dari tiap grup yang lolos ke fase gugur (knockout).'),
                                    ]),
                            ]),
                        // Step::make('Periode & Status')
                        //     ->description('Review your basket')
                        //     ->completedIcon(Heroicon::CheckCircle)
                        //     ->icon(Heroicon::Calendar)
                        //     ->schema([
                        //         DatePicker::make('start_date')
                        //             ->label('Tanggal Mulai')
                        //             ->required(),

                        //         DatePicker::make('end_date')
                        //             ->label('Tanggal Selesai')
                        //             ->required()
                        //             ->after('start_date'),

                        //         Toggle::make('is_active')
                        //             ->label('Aktifkan Kompetisi')
                        //             ->onColor('success')
                        //             ->offColor('danger')
                        //             ->inline(false),
                        //     ]),
                        Step::make('Timeline Kompetisi')
                            ->description('Atur jadwal penting turnamen.')
                            ->completedIcon(Heroicon::CheckCircle)
                            ->icon(Heroicon::CalendarDays)
                            ->schema([
                                // Callout::make('Sesuaikan Tahapan dengan Kode Sistem!')
                                //     ->description('Jumlah Tahapan sebaiknya sesuai dengan Jumlah Kode Sistem.')
                                //     ->warning(),
                                Repeater::make('phases')
                                    ->label('Tahapan')
                                    ->relationship('phases')
                                    ->table([
                                        TableColumn::make('Nama Tahapan')
                                            ->markAsRequired(),
                                        TableColumn::make('Kode Sistem')
                                            ->markAsRequired(),
                                        TableColumn::make('Waktu Mulai')
                                            ->markAsRequired()
                                            ->width('180px'),
                                        TableColumn::make('Waktu Berakhir')
                                            ->markAsRequired()
                                            ->width('180px'),
                                    ])
                                    ->compact()
                                    ->schema([
                                        TextInput::make('phase_name')
                                            ->label('Nama Tahapan')
                                            ->placeholder('Contoh: Pendaftaran Pemain')
                                            ->required(),

                                        Select::make('phase_code')
                                            ->label('Kode Sistem')
                                            ->options([
                                                'DATA_COMPLETION' => 'Pendaftaran & Melengkapi Data',
                                                'VERIFICATION_DATA' => 'Verifikasi Data',
                                                'COMPETITION_REGISTRATION' => 'Pendaftaran Kompetisi',
                                                'REGISTRATION_APPROVAL' => 'Persetujuan Petugas',
                                            ])
                                            ->required()
                                            ->native(false),

                                        DatePicker::make('start_date')
                                            ->label('Waktu Mulai')
                                            ->required(),

                                        DatePicker::make('end_date')
                                            ->label('Waktu Berakhir')
                                            ->required()
                                            ->after('start_date'),
                                    ])
                                    ->defaultItems(4)
                                    ->addActionLabel('Tambah Tahapan Baru')
                            ]),

                        // Step::make('Branding')
                        //     ->description('Untuk ditampilkan di Landing Page')
                        //     ->completedIcon(Heroicon::CheckCircle)
                        //     ->icon(Heroicon::Tag)
                        //     ->schema([
                        //         Grid::make(2)->schema([           
                        //             TextInput::make('title')
                        //                 ->label('Judul / Tagline')
                        //                 ->maxLength(255)
                        //                 ->placeholder('Contoh: Turnamen Sepak Bola'),                                                         
                        //             ColorPicker::make('theme_color')
                        //                 ->label('Warna Tema'),
                        //             ]),
                        //         Textarea::make('description')
                        //             ->label('Deskripsi Kompetisi')
                        //             ->rows(5),
                        //         Grid::make(2)->schema([                                    
                        //             FileUpload::make('banner')
                        //                 ->label('Banner')
                        //                 ->image()
                        //                 ->directory('competitions/banner')
                        //                 ->imagePreviewHeight('150')
                        //                 ->maxSize(2048),
    
                        //             FileUpload::make('logo')
                        //                 ->label('Logo')
                        //                 ->image()
                        //                 ->directory('competitions/logo')
                        //                 ->imagePreviewHeight('120')
                        //                 ->maxSize(1024),
                        //             ]),
                        //     ]),
                                
                    ])
                    ->submitAction(new HtmlString('<button type="submit">Submit</button>'))
                    ->skippable()
                    ->columnSpanFull(),

                    

                    

                //     Section::make('Informasi Utama')
                //         ->schema([

                //         ])
                //         ->columnSpan(1),

                //     Section::make('Periode & Status')
                //         ->schema([

                //         ])
                //         ->columnSpan(1),

                //     Section::make('Branding')
                //         ->schema([

                //         ])
                //         ->columnSpan(1),

                //     Section::make('Deskripsi')
                //         ->schema([
                //             Textarea::make('description')
                //                 ->label('Deskripsi Kompetisi')
                //                 ->rows(5)
                //                 ->columnSpanFull(),
                //         ])
                //         ->columnSpan(1),

                //     // Tambahkan di dalam array schema() kamu
                // Section::make('Timeline Tahapan Kompetisi')
                //     ->description('Atur jadwal penting untuk setiap tahapan turnamen.')
                //     ->schema([
                //         Repeater::make('phases')
                //             // ->relationship('phases') 
                //             ->schema([
                //                 TextInput::make('phase_name')
                //                     ->label('Nama Tahapan')
                //                     ->placeholder('Contoh: Pendaftaran Pemain')
                //                     ->required()
                //                     ->columnSpan(2),

                //                 Select::make('phase_code')
                //                     ->label('Kode Sistem')
                //                     ->options([
                //                         'REGISTRATION_ACCOUNT' => 'Pendaftaran Akun',
                //                         'DATA_COMPLETION' => 'Melengkapi Data & Berkas',
                //                         'VERIFICATION_DATA' => 'Verifikasi Berkas',
                //                         'COMPETITION_REGISTRATION' => 'Pendaftaran Kompetisi',
                //                         'REGISTRATION_APPROVAL' => 'Persetujuan Petugas',
                //                     ])
                //                     ->required()
                //                     ->columnSpan(1),

                //                 DateTimePicker::make('start_date')
                //                     ->label('Waktu Mulai')
                //                     ->required()
                //                     ->columnSpan(1),

                //                 DateTimePicker::make('end_date')
                //                     ->label('Waktu Berakhir')
                //                     ->required()
                //                     ->after('start_date')
                //                     ->columnSpan(1),
                //             ])
                //             ->columns(3) // Membuat layout repeater jadi lebih rapi (grid)
                //             ->defaultItems(1)
                //             ->addActionLabel('Tambah Tahapan Baru')
                //             ->collapsible() // Bisa di-minimize agar tidak panjang memenuhi layar
                //     ])
                //     ->columnSpanFull(),
                ])
                ->columnSpanFull(),
            ]);
    }
}
