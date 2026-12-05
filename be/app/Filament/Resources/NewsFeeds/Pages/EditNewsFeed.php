<?php

namespace App\Filament\Resources\NewsFeeds\Pages;

use App\Filament\Resources\NewsFeeds\NewsFeedResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNewsFeed extends EditRecord
{
    protected static string $resource = NewsFeedResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
