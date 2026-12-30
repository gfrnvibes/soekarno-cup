<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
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

        if (config('app.env') !== 'local') {
            URL::forceScheme('https');
        }

        if (app()->environment('staging') || config('app.env') === 'staging') {
            URL::forceScheme('https');
        }
    }
}
