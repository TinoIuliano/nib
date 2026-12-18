<?php

namespace App\Filament\Resources\Users\Tables;

use App\Enums\UserRole;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nome')->searchable(['name', 'first_name', 'last_name'])->sortable(),
                TextColumn::make('email')->label('Email')->searchable()->sortable(),
                TextColumn::make('phone')->label('Telefono')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('birth_date')->label('Età')->state(fn (User $record) => $record->age)->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('weight')->label('Peso (kg)')->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('roles.name')->label('Ruoli')->badge()
                    ->formatStateUsing(fn (?string $state) => UserRole::tryFrom((string) $state)?->label() ?? $state),
                IconColumn::make('approved_at')
                    ->label('Approvato')
                    ->boolean()
                    ->state(fn (User $record) => $record->isApproved()),
                IconColumn::make('suspended_at')
                    ->label('Sospeso')
                    ->boolean()
                    ->trueIcon('heroicon-o-pause-circle')
                    ->falseIcon('')
                    ->trueColor('danger')
                    ->state(fn (User $record) => $record->isSuspended()),
                IconColumn::make('email_verified_at')
                    ->label('Email verificata')
                    ->boolean()
                    ->state(fn (User $record) => $record->hasVerifiedEmail()),
                TextColumn::make('created_at')->label('Registrato il')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                TernaryFilter::make('approved_at')
                    ->label('Stato')
                    ->nullable()
                    ->placeholder('Tutti')
                    ->trueLabel('Approvati')
                    ->falseLabel('In attesa di approvazione')
                    ->default(false),
            ])
            ->recordActions([
                Action::make('approva')
                    ->label('Approva')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (User $record) => ! $record->isApproved())
                    ->requiresConfirmation()
                    ->action(function (User $record) {
                        $record->approve();
                        Notification::make()->title('Utente approvato')->success()->send();
                    }),
                Action::make('revoca')
                    ->label('Revoca')
                    ->icon('heroicon-o-no-symbol')
                    ->color('warning')
                    ->visible(fn (User $record) => $record->isApproved() && ! $record->hasRole('admin'))
                    ->requiresConfirmation()
                    ->action(function (User $record) {
                        $record->revokeApproval();
                        Notification::make()->title('Approvazione revocata')->warning()->send();
                    }),
                Action::make('sospendi')
                    ->label('Sospendi')
                    ->icon('heroicon-o-pause-circle')
                    ->color('danger')
                    ->visible(fn (User $record) => ! $record->isSuspended() && $record->id !== auth()->id() && ! $record->hasRole('admin'))
                    ->requiresConfirmation()
                    ->modalDescription('L\'utente viene disconnesso subito e non potrà più accedere finché non lo riattivi. I suoi dati restano.')
                    ->action(function (User $record) {
                        $record->suspend();
                        Notification::make()->title('Utente sospeso')->warning()->send();
                    }),
                Action::make('riattiva')
                    ->label('Riattiva')
                    ->icon('heroicon-o-play-circle')
                    ->color('success')
                    ->visible(fn (User $record) => $record->isSuspended())
                    ->requiresConfirmation()
                    ->action(function (User $record) {
                        $record->reinstate();
                        Notification::make()->title('Utente riattivato')->success()->send();
                    }),
                Action::make('reinviaVerifica')
                    ->label('Reinvia verifica email')
                    ->icon('heroicon-o-envelope')
                    ->color('info')
                    ->visible(fn (User $record) => ! $record->hasVerifiedEmail())
                    ->requiresConfirmation()
                    ->modalDescription(fn (User $record) => 'La mail con il link di verifica verrà inviata a '.$record->email.'.')
                    ->action(function (User $record) {
                        // L'indirizzo viene riletto dal database: se l'admin l'ha corretto, la mail va a quello aggiornato
                        $record->refresh()->sendEmailVerificationNotification();
                        Notification::make()->title('Mail di verifica inviata a '.$record->email)->success()->send();
                    }),
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
                    ->visible(fn (User $record) => $record->id !== auth()->id() && ! $record->hasRole('admin')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('approva')
                        ->label('Approva selezionati')
                        ->icon('heroicon-o-check-circle')
                        ->requiresConfirmation()
                        ->deselectRecordsAfterCompletion()
                        ->action(function (Collection $records) {
                            $records->each->approve();
                            Notification::make()->title('Utenti approvati')->success()->send();
                        }),
                ]),
            ]);
    }
}
