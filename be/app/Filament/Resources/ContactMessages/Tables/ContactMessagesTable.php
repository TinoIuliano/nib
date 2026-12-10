<?php

namespace App\Filament\Resources\ContactMessages\Tables;

use App\Models\ContactMessage;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactMessagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                IconColumn::make('read_at')->label('Letto')->boolean()
                    ->state(fn (ContactMessage $record) => $record->read_at !== null),
                TextColumn::make('created_at')->label('Ricevuto il')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('name')->label('Nome')->searchable(),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('subject')->label('Oggetto')->badge()
                    ->formatStateUsing(fn (string $state) => ContactMessage::SUBJECTS[$state] ?? $state),
                TextColumn::make('message')->label('Messaggio')->limit(60),
            ])
            ->filters([
                SelectFilter::make('subject')->label('Oggetto')->options(ContactMessage::SUBJECTS),
            ])
            ->recordActions([
                // Aprire il messaggio lo segna come letto
                Action::make('leggi')
                    ->label('Leggi')
                    ->icon('heroicon-o-eye')
                    ->modalHeading(fn (ContactMessage $record) => $record->subjectLabel())
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Chiudi')
                    ->mountUsing(fn (ContactMessage $record) => $record->read_at ?? $record->update(['read_at' => now()]))
                    ->schema(fn (ContactMessage $record) => [
                        TextEntry::make('name')->label('Nome')->state($record->name),
                        TextEntry::make('email')->label('Email')->state($record->email)->copyable(),
                        TextEntry::make('created_at')->label('Ricevuto il')->state($record->created_at->format('d/m/Y H:i')),
                        TextEntry::make('message')->label('Messaggio')->state($record->message)->extraAttributes(['style' => 'white-space: pre-line']),
                    ]),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('segnaLetti')
                        ->label('Segna come letti')
                        ->icon('heroicon-o-check')
                        ->action(fn ($records) => $records->each->update(['read_at' => now()]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Nessun messaggio ricevuto');
    }
}
