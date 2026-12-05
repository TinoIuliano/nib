<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use App\Models\Page;
use Filament\Resources\Pages\CreateRecord;

class CreatePage extends CreateRecord
{
    protected static string $resource = PageResource::class;

    // Le nuove pagine vanno in fondo al menù
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['position'] = (int) Page::max('position') + 1;

        return $data;
    }
}
