<?php

namespace App\Providers;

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

        if (config('app.env') !== 'local') {
            URL::forceScheme('https');
        }

        if (app()->environment('staging') || config('app.env') === 'staging') {
            URL::forceScheme('https');
        }
    }
}
