<?php

namespace App\Providers\Filament;

use Filament\Panel;
use Filament\PanelProvider;
use Filament\Actions\Action;
use Filament\Pages\Dashboard;
use Filament\Support\Assets\Js;
use Filament\Support\Enums\Width;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use App\Filament\Pages\CustomRegister;
use Filament\Widgets\FilamentInfoWidget;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Filament\Http\Middleware\AuthenticateSession;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Joaopaulolndev\FilamentEditProfile\Pages\EditProfilePage;
use Joaopaulolndev\FilamentEditProfile\FilamentEditProfilePlugin;
use App\Filament\Pages\Backups;
use Brimham\FilamentBackupMonitor\Widgets\LatestBackupsWidget;
use Relaticle\ActivityLog\Filament\ActivityLogPlugin;
use ShuvroRoy\FilamentSpatieLaravelBackup\FilamentSpatieLaravelBackupPlugin;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->registration(CustomRegister::class)
            // ->passwordReset()
            // ->emailVerification()
            ->colors([
                'primary' => Color::Red,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                // AccountWidget::class,
                // FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->plugins([
                FilamentShieldPlugin::make()
                    ->navigationGroup('Akun')
                    ->navigationSort(10),
                FilamentEditProfilePlugin::make()
                    ->shouldShowDeleteAccountForm(false)
                    ->shouldRegisterNavigation(false)
                    ->shouldShowEmailForm(false),
                ActivityLogPlugin::make(),
                FilamentSpatieLaravelBackupPlugin::make()
                    ->usingPage(Backups::class)
                    ->authorize(fn (): bool => auth()->user()?->hasRole('admin') ?? false)
                    ->navigationGroup('Pengaturan Website')
                    ->navigationLabel('Backup Data')
                    ->navigationSort(5)
                    ->usingQueueConnection(config('app.env') === 'local' ? 'sync' : (string) config('queue.default', 'sync')),
            ])
            ->livewireComponents([
                LatestBackupsWidget::class,
            ])
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->userMenuItems([
                    'profile' => Action::make('profile')
                        ->label(fn() => auth()->user()->name)
                        ->url(fn (): string => EditProfilePage::getUrl())
                        ->icon('heroicon-m-user-circle'),
                ])
            ->assets([
                Js::make('html2canvas', 'https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js'),
            ])
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups([
                'Kelola Kompetisi',
                'Verifikasi Awal',
                'Akun',
                'Pengaturan Website',
            ])
            ->brandName(function (): string {
                try {
                    return Schema::hasTable('site_settings') ? SiteSetting::current()->site_name : 'Soekarno Cup';
                } catch (\Throwable) {
                    return 'Soekarno Cup';
                }
            })
            ->brandLogo(function (): string {
                try {
                    return Schema::hasTable('site_settings') ? SiteSetting::current()->logo_dark_url : asset('logo.png');
                } catch (\Throwable) {
                    return asset('logo.png');
                }
            })
            ->brandLogoHeight('2rem')
            ->favicon(function (): string {
                try {
                    return Schema::hasTable('site_settings') ? SiteSetting::current()->favicon_url : asset('favicon.ico');
                } catch (\Throwable) {
                    return asset('favicon.ico');
                }
            })
            ->sidebarWidth('20rem');

    }
}
