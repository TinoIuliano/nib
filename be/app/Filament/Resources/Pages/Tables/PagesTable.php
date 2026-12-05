<?php

namespace App\Filament\Resources\Pages\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('position')
            ->defaultSort('position')
            ->columns([
                TextColumn::make('title')->label('Titolo'),
                TextColumn::make('slug')->label('Indirizzo')->prefix('/pagine/'),
                IconColumn::make('is_visible')->label('Visibile')->boolean(),
                IconColumn::make('login_required')->label('Solo loggati')->boolean(),
                TextColumn::make('updated_at')->label('Ultima modifica')->dateTime('d/m/Y H:i'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->emptyStateHeading('Nessuna pagina');
    }
}
