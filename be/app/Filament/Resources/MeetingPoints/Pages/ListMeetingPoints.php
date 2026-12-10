<?php

namespace App\Filament\Resources\MeetingPoints\Pages;

use App\Filament\Resources\MeetingPoints\MeetingPointResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMeetingPoints extends ListRecords
{
    protected static string $resource = MeetingPointResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
