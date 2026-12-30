<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Brimham\BackupMonitor\Models\BackupRun;
use Brimham\FilamentBackupMonitor\Widgets\LatestBackupsWidget;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Number;
use ShuvroRoy\FilamentSpatieLaravelBackup\FilamentSpatieLaravelBackup;
use ShuvroRoy\FilamentSpatieLaravelBackup\Pages\Backups as BaseBackups;

class Backups extends BaseBackups implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.backups';

    protected function getHeaderWidgets(): array
    {
        return [
            LatestBackupsWidget::class,
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(BackupRun::query())
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y, H:i')
                    ->since()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'success', 'healthy' => 'success',
                        'failed', 'unhealthy' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('disk')
                    ->label('Penyimpanan')
                    ->badge()
                    ->color('gray')
                    ->placeholder('-'),
                TextColumn::make('size_bytes')
                    ->label('Ukuran')
                    ->formatStateUsing(fn (?int $state): string => $state !== null ? Number::fileSize($state) : '-')
                    ->sortable(),
                TextColumn::make('error_message')
                    ->label('Catatan / Error')
                    ->limit(50)
                    ->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'success' => 'Sukses',
                        'failed' => 'Gagal',
                        'healthy' => 'Sehat',
                        'unhealthy' => 'Tidak Sehat',
                    ])
                    ->native(false),
                SelectFilter::make('type')
                    ->label('Jenis')
                    ->options([
                        'backup' => 'Backup',
                        'cleanup' => 'Cleanup',
                        'health_check' => 'Health Check',
                    ])
                    ->native(false),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('storage_settings')
                ->label('Pengaturan Penyimpanan')
                ->icon('heroicon-o-cog-6-tooth')
                ->color('gray')
                ->slideOver()
                ->modalWidth('xl')
                ->modalHeading('Pengaturan Penyimpanan Backup')
                ->modalSubmitActionLabel('Simpan Pengaturan')
                ->fillForm(function (): array {
                    $site = SiteSetting::current();

                    return [
                        'backup_local_enabled' => $site->backup_local_enabled ?? true,
                        'backup_external_enabled' => $site->backup_external_enabled ?? false,
                        'backup_external_driver' => $site->backup_external_driver ?? 's3',
                        'backup_external_config' => is_array($site->backup_external_config) ? $site->backup_external_config : [],
                    ];
                })
                ->form([
                    Section::make('Tujuan Penyimpanan')
                        ->columns(2)
                        ->schema([
                            Toggle::make('backup_local_enabled')
                                ->label('Aktifkan Backup Lokal')
                                ->default(true)
                                ->onColor('success')
                                ->hintIcon('heroicon-m-information-circle', tooltip: 'Menyimpan file ZIP backup di server lokal (storage/app/backups) dan dapat diunduh kapan saja.'),

                            Toggle::make('backup_external_enabled')
                                ->label('Aktifkan Backup Eksternal')
                                ->default(false)
                                ->live()
                                ->onColor('success')
                                ->hintIcon('heroicon-m-information-circle', tooltip: 'Mengirim salinan backup otomatis ke Amazon S3, Cloudflare R2, atau Google Drive.'),
                        ]),

                    Section::make('Konfigurasi Penyimpanan Eksternal')
                        ->columns(2)
                        ->visible(fn ($get): bool => (bool) $get('backup_external_enabled'))
                        ->schema([
                            Select::make('backup_external_driver')
                                ->label('Provider Penyimpanan Eksternal')
                                ->options([
                                    's3' => 'Amazon S3',
                                    'r2' => 'Cloudflare R2 (S3 Compatible)',
                                    'google' => 'Google Drive',
                                ])
                                ->default('s3')
                                ->live()
                                ->native(false)
                                ->required()
                                ->columnSpanFull(),

                            TextInput::make('backup_external_config.key')
                                ->label('Access Key ID')
                                ->required(fn ($get): bool => in_array($get('backup_external_driver'), ['s3', 'r2'], true))
                                ->visible(fn ($get): bool => in_array($get('backup_external_driver'), ['s3', 'r2'], true)),

                            TextInput::make('backup_external_config.secret')
                                ->label('Secret Access Key')
                                ->password()
                                ->revealable()
                                ->required(fn ($get): bool => in_array($get('backup_external_driver'), ['s3', 'r2'], true))
                                ->visible(fn ($get): bool => in_array($get('backup_external_driver'), ['s3', 'r2'], true)),

                            TextInput::make('backup_external_config.bucket')
                                ->label('Nama Bucket')
                                ->required(fn ($get): bool => in_array($get('backup_external_driver'), ['s3', 'r2'], true))
                                ->visible(fn ($get): bool => in_array($get('backup_external_driver'), ['s3', 'r2'], true)),

                            TextInput::make('backup_external_config.region')
                                ->label('Region')
                                ->placeholder('Contoh: ap-southeast-1 atau auto (R2)')
                                ->visible(fn ($get): bool => in_array($get('backup_external_driver'), ['s3', 'r2'], true)),

                            TextInput::make('backup_external_config.endpoint')
                                ->label('Custom Endpoint (R2 / S3 Compatible)')
                                ->placeholder('https://<account_id>.r2.cloudflarestorage.com')
                                ->hintIcon('heroicon-m-information-circle', tooltip: 'Wajib diisi untuk Cloudflare R2 atau MinIO; opsional untuk Amazon S3 standar.')
                                ->visible(fn ($get): bool => in_array($get('backup_external_driver'), ['s3', 'r2'], true))
                                ->columnSpanFull(),

                            TextInput::make('backup_external_config.client_id')
                                ->label('Google Client ID')
                                ->visible(fn ($get): bool => $get('backup_external_driver') === 'google'),

                            TextInput::make('backup_external_config.client_secret')
                                ->label('Google Client Secret')
                                ->password()
                                ->revealable()
                                ->visible(fn ($get): bool => $get('backup_external_driver') === 'google'),

                            TextInput::make('backup_external_config.refresh_token')
                                ->label('Google Refresh Token')
                                ->password()
                                ->revealable()
                                ->visible(fn ($get): bool => $get('backup_external_driver') === 'google'),

                            TextInput::make('backup_external_config.folder')
                                ->label('Folder ID / Nama Folder')
                                ->hintIcon('heroicon-m-information-circle', tooltip: 'Memerlukan paket adapter Google Drive (mis. masbug/flysystem-google-drive-ext) jika memakai driver google.')
                                ->visible(fn ($get): bool => $get('backup_external_driver') === 'google'),
                        ]),
                ])
                ->action(function (array $data): void {
                    $site = SiteSetting::current();
                    $site->update([
                        'backup_local_enabled' => (bool) ($data['backup_local_enabled'] ?? true),
                        'backup_external_enabled' => (bool) ($data['backup_external_enabled'] ?? false),
                        'backup_external_driver' => $data['backup_external_driver'] ?? 's3',
                        'backup_external_config' => $data['backup_external_config'] ?? [],
                    ]);

                    FilamentSpatieLaravelBackup::clearBackupDestinationCaches();

                    Notification::make()
                        ->title('Pengaturan penyimpanan backup berhasil disimpan!')
                        ->success()
                        ->send();

                    $this->redirect(static::getUrl());
                }),

            ...parent::getHeaderActions(),
        ];
    }
}
