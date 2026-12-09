<?php

namespace App\Filament\Resources\MailTemplates\Tables;

use App\Filament\Resources\MailTemplates\MailTemplateActions;
use App\Support\MailTemplates;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class MailTemplatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('key')->label('Messaggio')
                    ->formatStateUsing(fn (string $state) => MailTemplates::catalog()[$state]['label'] ?? $state),
                TextColumn::make('subject')->label('Oggetto')->limit(60)->searchable(),
                ToggleColumn::make('active')->label('Attivo'),
                TextColumn::make('updated_at')->label('Aggiornato il')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->defaultSort('key')
            ->recordActions([
                MailTemplateActions::preview(),
                EditAction::make()->label('Modifica'),
            ]);
    }
}
