<?php

namespace App\Filament\Resources\NewsFeeds;

use App\Filament\Resources\NewsFeeds\Pages\CreateNewsFeed;
use App\Filament\Resources\NewsFeeds\Pages\EditNewsFeed;
use App\Filament\Resources\NewsFeeds\Pages\ListNewsFeeds;
use App\Filament\Resources\NewsFeeds\Schemas\NewsFeedForm;
use App\Filament\Resources\NewsFeeds\Tables\NewsFeedsTable;
use App\Models\NewsFeed;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NewsFeedResource extends Resource
{
    protected static ?string $model = NewsFeed::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRss;

    protected static ?string $modelLabel = 'feed RSS';

    protected static ?string $pluralModelLabel = 'feed RSS';

    protected static ?string $navigationLabel = 'Feed notizie';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return NewsFeedForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NewsFeedsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNewsFeeds::route('/'),
            'create' => CreateNewsFeed::route('/create'),
            'edit' => EditNewsFeed::route('/{record}/edit'),
        ];
    }
}
