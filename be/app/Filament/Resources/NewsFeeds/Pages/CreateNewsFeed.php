<?php

namespace App\Filament\Resources\NewsFeeds\Pages;

use App\Filament\Resources\NewsFeeds\NewsFeedResource;
use App\Models\NewsFeed;
use Filament\Resources\Pages\CreateRecord;

class CreateNewsFeed extends CreateRecord
{
    protected static string $resource = NewsFeedResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['position'] = (int) NewsFeed::max('position') + 1;

        return $data;
    }
}
