<?php

namespace App\Filament\Resources\NewsFeeds\Pages;

use App\Filament\Resources\NewsFeeds\NewsFeedResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNewsFeeds extends ListRecords
{
    protected static string $resource = NewsFeedResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
