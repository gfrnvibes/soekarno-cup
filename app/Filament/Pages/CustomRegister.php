<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Auth\Pages\Register;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class CustomRegister extends Register
{
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getNameFormComponent(),
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getPasswordConfirmationFormComponent(),    
            ]);
    }

    protected function handleRegistration(array $data): Model
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        $user->assignRole('akun_tim');

        // Kalau ADMIN → auto verified
        if ($user->hasRole('admin')) {
            $user->markEmailAsVerified();
        } else {
            // User biasa → kirim email verifikasi
            event(new Registered($user));
        }

        Auth::login($user);

        return $user;
        
        // Notif ke admin (kalau ketemu)
        // if ($admin) {
        //     Notification::make()
        //         ->title('Nasabah baru terdaftar')
        //         ->body('Akun ' . $user->name . ' baru saja mendaftar.')
        //         ->icon('heroicon-o-user-plus')
        //         ->sendToDatabase($admin);
        // }

        // Notif ke user yang baru daftar
        // if ($user) {
        //     Notification::make()
        //         ->title('Pendaftaran berhasil')
        //         ->body('Halo ' . $user->name . ', akun kamu sudah berhasil dibuat.')
        //         ->icon('heroicon-o-check-circle')
        //         ->sendToDatabase($user);
        // }
    }
}
