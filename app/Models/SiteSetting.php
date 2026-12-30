<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'site_subtitle',
        'edition_label',
        'hero_title',
        'hero_highlight',
        'hero_description',
        'about_title',
        'about_description',
        'organizer_name',
        'footer_tagline',
        'footer_copyright',
        'logo_light',
        'logo_dark',
        'favicon',
        'hero_banner',
        'marquee_text',
        'stat_regions',
        'backup_local_enabled',
        'backup_external_enabled',
        'backup_external_driver',
        'backup_external_config',
    ];

    protected $casts = [
        'stat_regions' => 'integer',
        'backup_local_enabled' => 'boolean',
        'backup_external_enabled' => 'boolean',
        'backup_external_config' => 'array',
    ];

    public static function defaults(): array
    {
        return [
            'site_name' => 'Soekarno Cup',
            'site_subtitle' => 'Turnamen Sepak Bola Nasional',
            'edition_label' => 'Pendaftaran Resmi Dibuka • Edisi 2026',
            'hero_title' => 'SOEKARNO',
            'hero_highlight' => 'CUP 2026',
            'hero_description' => 'Diselenggarakan oleh Partai PDI Perjuangan sebagai ajang sportivitas, persatuan, dan semangat gotong royong serta nasionalisme generasi muda Indonesia.',
            'about_title' => 'Membangun Prestasi & Jiwa Nasionalisme Lewat Sepak Bola',
            'about_description' => 'Soekarno Cup adalah turnamen sepak bola tingkat nasional yang dirancang dengan tata kelola modern untuk mempererat solidaritas, menjaring talenta terbaik daerah, dan menghidupkan semangat gotong royong anak bangsa.',
            'organizer_name' => 'Partai PDI Perjuangan',
            'footer_tagline' => 'Sportivitas • Persatuan • Nasionalisme',
            'footer_copyright' => '© 2026 Soekarno Cup — Diselenggarakan oleh Partai PDI Perjuangan.',
            'marquee_text' => 'SOEKARNO CUP 2026|SPORTIVITAS TANPA BATAS|SEMANGAT GOTONG ROYONG|PERSATUAN & NASIONALISME|PARTAI PDI PERJUANGAN',
            'stat_regions' => 38,
            'backup_local_enabled' => true,
            'backup_external_enabled' => false,
            'backup_external_driver' => 's3',
            'backup_external_config' => [],
        ];
    }

    public static function current(): self
    {
        try {
            if (! \Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
                return new static(static::defaults());
            }

            return static::firstOrCreate([], static::defaults());
        } catch (\Throwable) {
            return new static(static::defaults());
        }
    }

    public function getLogoLightUrlAttribute(): string
    {
        return $this->logo_light
            ? asset('storage/' . ltrim($this->logo_light, '/'))
            : asset('logo-white.png');
    }

    public function getLogoDarkUrlAttribute(): string
    {
        return $this->logo_dark
            ? asset('storage/' . ltrim($this->logo_dark, '/'))
            : asset('logo.png');
    }

    public function getFaviconUrlAttribute(): string
    {
        return $this->favicon
            ? asset('storage/' . ltrim($this->favicon, '/'))
            : asset('favicon.ico');
    }

    public function getHeroBannerUrlAttribute(): string
    {
        return $this->hero_banner
            ? asset('storage/' . ltrim($this->hero_banner, '/'))
            : asset('banner.jpg');
    }

    public function getMarqueeItemsAttribute(): array
    {
        $raw = $this->marquee_text ?: static::defaults()['marquee_text'];

        return array_values(array_filter(array_map('trim', explode('|', $raw))));
    }
}
