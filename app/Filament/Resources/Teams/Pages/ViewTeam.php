<?php

namespace App\Filament\Resources\Teams\Pages;

use App\Filament\Resources\Teams\TeamResource;
use App\Models\Team;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;

class ViewTeam extends ViewRecord
{
    protected static string $resource = TeamResource::class;

    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }

    public function getContentTabLabel(): ?string
    {
        return 'Profil Tim';
    }

    public function getContentTabIcon(): string | \BackedEnum | null
    {
        return Heroicon::OutlinedUserGroup;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('verify_team')
                ->label('Verifikasi Tim')
                ->icon('heroicon-o-check-circle')
                ->color('info')
                ->visible(fn (): bool =>
                    auth()->user()->hasRole('admin') &&
                    ! $this->record->is_verified &&
                    $this->record->staffs()->exists() &&
                    $this->record->staffs()->where('is_verified', false)->doesntExist() &&
                    $this->record->players()->exists() &&
                    $this->record->players()->where('is_verified', false)->doesntExist()
                )
                ->modalIcon('heroicon-o-exclamation-triangle')
                ->modalAlignment(Alignment::Center)
                ->modalHeading(fn (): string => "Verifikasi Tim: {$this->record->name}")
                ->modalDescription('Apakah Anda yakin? Setelah status verifikasi ini disimpan, Anda tidak dapat mengubahnya kembali.')
                ->modalSubmitActionLabel('Ya, Simpan Status')
                ->modalWidth('md')
                ->closeModalByClickingAway(false)
                ->form([
                    Select::make('is_verified')
                        ->label('Status')
                        ->options([
                            true => 'Verifikasi (Valid)',
                            false => 'Tolak (Tidak Valid)',
                        ])
                        ->required()
                        ->native(false)
                        ->default(true),

                    Textarea::make('verification_notes')
                        ->label('Catatan / Alasan')
                        ->placeholder('Masukkan alasan jika ditolak...')
                        ->rows(3)
                        ->hintIcon('heroicon-m-information-circle', tooltip: 'Catatan ini akan dikirimkan/dilihat oleh tim.')
                        ->columnSpanFull(),
                ])
                ->action(function (array $data): void {
                    $this->record->update([
                        'is_verified' => $data['is_verified'],
                        'verification_notes' => $data['verification_notes'],
                    ]);
                })
                ->successNotificationTitle('Status verifikasi tim berhasil diperbarui'),

            EditAction::make()
                ->modalWidth('md'),
        ];
    }
}
