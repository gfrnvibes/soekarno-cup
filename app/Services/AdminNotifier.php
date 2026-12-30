<?php

namespace App\Services;

use App\Filament\Resources\Players\PlayerResource;
use App\Filament\Resources\Staff\StaffResource;
use App\Filament\Resources\Teams\TeamResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Player;
use App\Models\Staff;
use App\Models\Team;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Schema;

class AdminNotifier
{
    protected static function notifyAdmins(Notification $notification): void
    {
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return;
        }

        try {
            if (! Schema::hasTable('notifications') || ! Schema::hasTable('roles')) {
                return;
            }

            $admins = User::role('admin')->get();
            if ($admins->isEmpty()) {
                return;
            }

            $notification->sendToDatabase($admins);
        } catch (\Throwable) {
            // Do not interrupt user actions if notification storage is unavailable
        }
    }

    public static function userCreated(User $user): void
    {
        static::notifyAdmins(
            Notification::make()
                ->title('User Baru Terdaftar')
                ->body("Akun {$user->name} ({$user->email}) baru saja mendaftar.")
                ->icon('heroicon-o-user-plus')
                ->info()
                ->actions([
                    Action::make('lihat')
                        ->label('Lihat User')
                        ->url(UserResource::getUrl('index'))
                        ->markAsRead(),
                ])
        );
    }

    public static function teamCreated(Team $team): void
    {
        static::notifyAdmins(
            Notification::make()
                ->title('Tim Baru Terdaftar')
                ->body("Tim {$team->name} ({$team->asal_daerah}) baru saja didaftarkan.")
                ->icon('heroicon-o-user-group')
                ->success()
                ->actions([
                    Action::make('lihat')
                        ->label('Detail Tim')
                        ->url(TeamResource::getUrl('view', ['record' => $team]))
                        ->markAsRead(),
                ])
        );
    }

    public static function staffCreated(Staff $staff): void
    {
        $teamName = $staff->team?->name ?? '-';

        static::notifyAdmins(
            Notification::make()
                ->title('Official / Staff Baru')
                ->body("{$staff->name} ({$staff->position}) ditambahkan ke tim {$teamName}.")
                ->icon('heroicon-o-identification')
                ->warning()
                ->actions([
                    Action::make('lihat')
                        ->label('Lihat Official')
                        ->url(StaffResource::getUrl('index'))
                        ->markAsRead(),
                ])
        );
    }

    public static function playerCreated(Player $player): void
    {
        $teamName = $player->team?->name ?? '-';

        static::notifyAdmins(
            Notification::make()
                ->title('Pemain Baru Terdaftar')
                ->body("{$player->name} (#{$player->back_number}) ditambahkan ke tim {$teamName}.")
                ->icon('heroicon-o-user')
                ->success()
                ->actions([
                    Action::make('lihat')
                        ->label('Detail Pemain')
                        ->url(PlayerResource::getUrl('view', ['record' => $player]))
                        ->markAsRead(),
                ])
        );
    }
}
