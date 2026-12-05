<?php

namespace App\Filament\Resources\NewsFeeds\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NewsFeedsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('position')
            ->defaultSort('position')
            ->columns([
                TextColumn::make('name')->label('Fonte'),
                TextColumn::make('url')->label('Feed')->limit(60),
                IconColumn::make('is_active')->label('Attivo')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->emptyStateHeading('Nessun feed: la sezione notizie non viene mostrata');
    }
}
