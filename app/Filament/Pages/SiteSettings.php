<?php

namespace App\Filament\Pages;

use UnitEnum;
use BackedEnum;
use App\Models\SiteSetting;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Concerns\InteractsWithForms;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;

class SiteSettings extends Page implements HasForms
{
    use InteractsWithForms;
    use HasPageShield;

    protected string $view = 'filament.pages.site-settings';
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;
    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::GlobeAlt;
    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan Website';
    protected static ?int $navigationSort = 1;
    protected static ?string $title = 'Identitas Website';
    protected static ?string $navigationLabel = 'Identitas Website';

    public ?array $data = [];

    public function mount(): void
    {
        $setting = SiteSetting::current();

        $this->form->fill($setting->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas & Branding')
                    ->description('Kelola nama website, penyelenggara, logo, favicon, dan banner utama.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Nama Website / Turnamen')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('site_subtitle')
                            ->label('Subjudul Website')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('organizer_name')
                            ->label('Nama Penyelenggara')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('edition_label')
                            ->label('Badge / Label Edisi (Hero)')
                            ->required()
                            ->maxLength(255),

                        FileUpload::make('logo_light')
                            ->label('Logo Terang (Navbar & Footer Landing Page)')
                            ->image()
                            ->disk('public')
                            ->directory('site')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Kosongkan untuk memakai logo bawaan (logo-white.png).'),

                        FileUpload::make('logo_dark')
                            ->label('Logo Gelap / Warna (Panel Admin)')
                            ->image()
                            ->disk('public')
                            ->directory('site')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Kosongkan untuk memakai logo bawaan (logo.png).'),

                        FileUpload::make('favicon')
                            ->label('Favicon Website')
                            ->image()
                            ->disk('public')
                            ->directory('site')
                            ->visibility('public')
                            ->maxSize(1024)
                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Format PNG/ICO, disarankan ukuran persegi 64x64 atau 128x128.'),

                        FileUpload::make('hero_banner')
                            ->label('Gambar Latar Hero (Banner)')
                            ->image()
                            ->disk('public')
                            ->directory('site')
                            ->visibility('public')
                            ->maxSize(5120)
                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Kosongkan untuk memakai banner bawaan (banner.jpg).'),
                    ]),

                Section::make('Konten Hero & Tentang Turnamen')
                    ->description('Teks utama yang tampil di halaman depan landing page.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('hero_title')
                            ->label('Judul Utama Hero (Baris 1)')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('hero_highlight')
                            ->label('Judul Highlight Hero (Baris 2 — Gradasi Merah/Emas)')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('hero_description')
                            ->label('Deskripsi Hero')
                            ->rows(3)
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('stat_regions')
                            ->label('Angka Statistik Wilayah / Daerah')
                            ->numeric()
                            ->minValue(1)
                            ->default(38)
                            ->required(),

                        TextInput::make('about_title')
                            ->label('Judul Bagian Tentang')
                            ->required()
                            ->maxLength(255),

                        Textarea::make('about_description')
                            ->label('Deskripsi Bagian Tentang')
                            ->rows(3)
                            ->required()
                            ->columnSpanFull(),

                        Textarea::make('marquee_text')
                            ->label('Teks Running Ticker (Marquee)')
                            ->rows(2)
                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Pisahkan setiap kalimat dengan tanda garis vertikal "|", contoh: SOEKARNO CUP 2026|SPORTIVITAS|NASIONALISME')
                            ->columnSpanFull(),
                    ]),

                Section::make('Kontak Panitia & Media Sosial')
                    ->description('Informasi helpdesk panitia dan tautan media sosial resmi yang tampil di halaman depan.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('contact_whatsapp')
                            ->label('WhatsApp Helpdesk Panitia')
                            ->placeholder('Contoh: 081234567890')
                            ->hintIcon('heroicon-m-information-circle', tooltip: 'Format angka (mis. 0812... atau 62812...). Otomatis diubah menjadi tombol chat WhatsApp di website.'),

                        TextInput::make('contact_email')
                            ->label('Email Resmi Panitia')
                            ->email()
                            ->placeholder('Contoh: panitia@soekarnocup.id'),

                        Textarea::make('contact_address')
                            ->label('Alamat Sekretariat Panitia')
                            ->rows(2)
                            ->columnSpanFull(),

                        TextInput::make('social_instagram')
                            ->label('URL Instagram')
                            ->url()
                            ->placeholder('https://instagram.com/...'),

                        TextInput::make('social_youtube')
                            ->label('URL YouTube')
                            ->url()
                            ->placeholder('https://youtube.com/...'),

                        TextInput::make('social_tiktok')
                            ->label('URL TikTok')
                            ->url()
                            ->placeholder('https://tiktok.com/@...'),
                    ]),

                Section::make('Footer')
                    ->columns(2)
                    ->schema([
                        TextInput::make('footer_tagline')
                            ->label('Tagline Footer')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('footer_copyright')
                            ->label('Teks Copyright Footer')
                            ->required()
                            ->maxLength(255),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $setting = SiteSetting::current();
        $setting->update($state);

        Notification::make()
            ->title('Identitas website berhasil disimpan!')
            ->success()
            ->send();
    }
}
