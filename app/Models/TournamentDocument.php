<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class TournamentDocument extends Model
{
    use LogsActivity;

    protected $fillable = [
        'title',
        'category',
        'description',
        'file_path',
        'download_count',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'download_count' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'category', 'is_active'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    public static function categoryOptions(): array
    {
        return [
            'regulasi' => 'Regulasi Turnamen',
            'panduan' => 'Buku Panduan',
            'formulir' => 'Formulir & Surat',
            'lainnya' => 'Dokumen Lainnya',
        ];
    }

    public function getCategoryLabelAttribute(): string
    {
        return static::categoryOptions()[$this->category] ?? ucfirst($this->category);
    }

    public function getFileUrlAttribute(): ?string
    {
        if (! $this->file_path) {
            return null;
        }

        return asset('storage/' . ltrim($this->file_path, '/'));
    }

    public function getFileExtensionAttribute(): string
    {
        return strtoupper(pathinfo((string) $this->file_path, PATHINFO_EXTENSION) ?: 'FILE');
    }

    public function getFileSizeFormattedAttribute(): ?string
    {
        if (! $this->file_path || ! Storage::disk('public')->exists($this->file_path)) {
            return null;
        }

        $bytes = Storage::disk('public')->size($this->file_path);

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }

        return number_format(max(1, $bytes / 1024), 0) . ' KB';
    }
}
