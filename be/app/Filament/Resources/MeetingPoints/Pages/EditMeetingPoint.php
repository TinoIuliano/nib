<?php

namespace App\Filament\Resources\MeetingPoints\Pages;

use App\Filament\Resources\MeetingPoints\MeetingPointResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMeetingPoint extends EditRecord
{
    protected static string $resource = MeetingPointResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
