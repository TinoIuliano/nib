<?php

namespace App\Filament\Resources\Rides\RelationManagers;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';

    protected static ?string $title = 'Commenti';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Textarea::make('body')->label('Testo')->required()->rows(4)->maxLength(2000)->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('body')
            ->defaultSort('created_at')
            ->columns([
                TextColumn::make('author.name')->label('Autore'),
                TextColumn::make('body')->label('Testo')->limit(80),
                TextColumn::make('parent_id')->label('Risposta a #')->placeholder('-'),
                TextColumn::make('created_at')->label('Scritto il')->dateTime('d/m/Y H:i'),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([DeleteBulkAction::make()])
            ->emptyStateHeading('Nessun commento');
    }
}