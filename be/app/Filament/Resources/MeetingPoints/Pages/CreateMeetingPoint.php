<?php

namespace App\Filament\Resources\MeetingPoints\Pages;

use App\Filament\Resources\MeetingPoints\MeetingPointResource;
use App\Models\MeetingPoint;
use Filament\Resources\Pages\CreateRecord;

class CreateMeetingPoint extends CreateRecord
{
    protected static string $resource = MeetingPointResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['position'] = (int) MeetingPoint::max('position') + 1;

        return $data;
    }
}
