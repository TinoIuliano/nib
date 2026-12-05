<?php

namespace App\Filament\Resources\Rides\RelationManagers;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PhotosRelationManager extends RelationManager
{
    protected static string $relationship = 'photos';

    protected static ?string $title = 'Foto';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('path')
            ->columns([
                ImageColumn::make('path')->label('Foto')->disk('public')->getStateUsing(fn ($record) => $record->thumbUrl())->imageHeight(64),
                TextColumn::make('author.name')->label('Caricata da'),
                TextColumn::make('created_at')->label('Caricata il')->dateTime('d/m/Y H:i'),
            ])
            ->recordActions([DeleteAction::make()])
            ->toolbarActions([DeleteBulkAction::make()])
            ->emptyStateHeading('Nessuna foto');
    }
}