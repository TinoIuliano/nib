<?php

namespace App\Filament\Resources\MeetingPoints\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MeetingPointsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('position')
            ->defaultSort('position')
            ->columns([
                TextColumn::make('name')->label('Punto di incontro'),
                TextColumn::make('description')->label('Descrizione')->limit(50),
                TextColumn::make('lat')
                    ->label('Posizione')
                    ->state(fn ($record) => number_format($record->lat, 6).', '.number_format($record->lng, 6))
                    ->url(fn ($record) => $record->mapUrl())
                    ->openUrlInNewTab(),
                IconColumn::make('is_active')->label('Proposto')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->emptyStateHeading('Nessun punto predefinito: gli utenti scelgono il punto sulla mappa');
    }
}
