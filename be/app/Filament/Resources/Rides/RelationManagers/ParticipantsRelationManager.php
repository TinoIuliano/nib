<?php

namespace App\Filament\Resources\Rides\RelationManagers;

use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ParticipantsRelationManager extends RelationManager
{
    protected static string $relationship = 'participants';

    protected static ?string $title = 'Partecipanti';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->label('Nome')->searchable(),
                TextColumn::make('email')->label('Email'),
                TextColumn::make('pivot.created_at')->label('Iscritto il')->dateTime('d/m/Y H:i'),
            ])
            ->headerActions([AttachAction::make()->preloadRecordSelect()->label('Aggiungi partecipante')])
            ->recordActions([DetachAction::make()->label('Rimuovi')])
            ->toolbarActions([DetachBulkAction::make()->label('Rimuovi selezionati')])
            ->emptyStateHeading('Nessun partecipante');
    }
}