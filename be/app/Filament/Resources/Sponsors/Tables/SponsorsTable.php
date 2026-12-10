<?php

namespace App\Filament\Resources\Sponsors\Tables;

use App\Services\ImageProcessor;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SponsorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('position')
            ->defaultSort('position')
            ->columns([
                ImageColumn::make('logo_path')
                    ->label('Logo')
                    ->state(fn ($record) => ImageProcessor::variantUrl($record->logo_path, 240))
                    ->height(40),
                TextColumn::make('name')->label('Sponsor'),
                TextColumn::make('url')->label('Link')->limit(50),
                IconColumn::make('is_active')->label('Visibile')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->emptyStateHeading('Nessuno sponsor: pagina e riquadro in home non mostrano loghi');
    }
}
