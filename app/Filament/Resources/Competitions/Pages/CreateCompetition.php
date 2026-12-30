<?php

namespace App\Filament\Resources\Competitions\Pages;

use App\Filament\Resources\Competitions\CompetitionResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\Support\Htmlable;

class CreateCompetition extends CreateRecord
{
    protected static string $resource = CompetitionResource::class;

    public function getTitle(): string | Htmlable
    {
        return __('Buat Kompetisi Baru');
    }
}
