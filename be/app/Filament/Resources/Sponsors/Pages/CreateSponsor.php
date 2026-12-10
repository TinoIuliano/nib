<?php

namespace App\Filament\Resources\Sponsors\Pages;

use App\Filament\Resources\Sponsors\SponsorResource;
use App\Models\Sponsor;
use Filament\Resources\Pages\CreateRecord;

class CreateSponsor extends CreateRecord
{
    protected static string $resource = SponsorResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['position'] = (int) Sponsor::max('position') + 1;

        return $data;
    }
}
