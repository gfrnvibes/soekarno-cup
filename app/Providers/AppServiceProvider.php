<?php

namespace App\Providers;

use App\Models\Player;
use App\Models\SiteSetting;
use App\Models\Staff;
use App\Models\Team;
use App\Models\User;
use App\Services\AdminNotifier;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Joaopaulolndev\FilamentEditProfile\Livewire\EditProfileForm;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Livewire::component('edit_profile_form', EditProfileForm::class);

        // Otomatis izinkan role 'user' (akun tim) mengakses resource, page, & widget miliknya tanpa perlu shield:generate
        Gate::before(function ($user, string $ability): ?bool {
            if (! method_exists($user, 'hasRole') || ! $user->hasRole('user')) {
                return null;
            }

            $allowedForTeam = [
                'ViewAny:Player',
                'View:Player',
                'Create:Player',
                'Update:Player',
                'Delete:Player',
                'ViewAny:Staff',
                'View:Staff',
                'Create:Staff',
                'Update:Staff',
                'Delete:Staff',
                'View:MyTeam',
                'View:Laporan',
                'View:ListRegistration',
                'View:CreateRegistration',
                'View:DetailRegistration',
                'View:EditProfilePage',
                'View:StatsOverview',
                'View:LatestPlayer',
                'View:LatestStaff',
            ];

            return in_array($ability, $allowedForTeam, true) ? true : null;
        });

        // Backup gates (khusus admin)
        foreach (['create-backup', 'download-backup', 'delete-backup'] as $backupAbility) {
            Gate::define($backupAbility, fn ($user): bool => method_exists($user, 'hasRole') && $user->hasRole('admin'));
        }

        // Notifikasi database otomatis ke admin untuk data baru
        User::created(fn (User $user) => AdminNotifier::userCreated($user));
        Team::created(fn (Team $team) => AdminNotifier::teamCreated($team));
        Staff::created(fn (Staff $staff) => AdminNotifier::staffCreated($staff));
        Player::created(fn (Player $player) => AdminNotifier::playerCreated($player));

        // Konfigurasi dinamis disk backup lokal & eksternal dari SiteSetting
        try {
            if (Schema::hasTable('site_settings')) {
                $site = SiteSetting::current();
                $activeDisks = [];

                if ($site->backup_local_enabled ?? true) {
                    $activeDisks[] = 'backups_local';
                }

                if ($site->backup_external_enabled) {
                    $driver = $site->backup_external_driver ?: 's3';
                    $ext = is_array($site->backup_external_config) ? $site->backup_external_config : [];

                    if (in_array($driver, ['s3', 'r2'], true) && ! empty($ext['bucket'])) {
                        config([
                            'filesystems.disks.backups_external' => [
                                'driver' => 's3',
                                'key' => $ext['key'] ?? env('AWS_ACCESS_KEY_ID'),
                                'secret' => $ext['secret'] ?? env('AWS_SECRET_ACCESS_KEY'),
                                'region' => $ext['region'] ?: ($driver === 'r2' ? 'auto' : 'us-east-1'),
                                'bucket' => $ext['bucket'],
                                'endpoint' => $ext['endpoint'] ?? null,
                                'use_path_style_endpoint' => $driver === 'r2',
                                'throw' => false,
                            ],
                        ]);
                        $activeDisks[] = 'backups_external';
                    } elseif ($driver === 'google' && ! empty($ext['client_id']) && ! empty($ext['refresh_token'])) {
                        config([
                            'filesystems.disks.backups_external' => [
                                'driver' => 'google',
                                'clientId' => $ext['client_id'],
                                'clientSecret' => $ext['client_secret'] ?? null,
                                'refreshToken' => $ext['refresh_token'],
                                'folder' => $ext['folder'] ?? '',
                            ],
                        ]);
                        $activeDisks[] = 'backups_external';
                    }
                }

                if (empty($activeDisks)) {
                    $activeDisks = ['backups_local'];
                }

                config([
                    'backup.backup.destination.disks' => $activeDisks,
                    'backup.monitor_backups.0.disks' => $activeDisks,
                ]);
            }
        } catch (\Throwable) {
            // Fallback ke konfigurasi default config/backup.php
        }

        if (config('app.env') !== 'local') {
            URL::forceScheme('https');
        }

        if (app()->environment('staging') || config('app.env') === 'staging') {
            URL::forceScheme('https');
        }
    }
}
