<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('avatar_path')
                    ->label('Foto profilo')
                    ->disk('public')
                    ->circular()
                    ->placeholder('-'),
                TextEntry::make('name')->label('Nome mostrato nel sito'),
                TextEntry::make('first_name')->label('Nome')->placeholder('-'),
                TextEntry::make('last_name')->label('Cognome')->placeholder('-'),
                TextEntry::make('email')->label('Email'),
                TextEntry::make('phone')->label('Telefono')->placeholder('-'),
                TextEntry::make('age')->label('Età')->placeholder('-'),
                TextEntry::make('weight')->label('Peso (kg)')->placeholder('-'),
                TextEntry::make('strava_url')->label('Link Strava')->url(fn (?string $state) => $state, true)->placeholder('-'),
                TextEntry::make('approved_at')->label('Approvato il')->dateTime('d/m/Y H:i')->placeholder('In attesa'),
                TextEntry::make('suspended_at')->label('Sospeso il')->dateTime('d/m/Y H:i')->placeholder('No'),
                TextEntry::make('email_verified_at')->label('Email verificata il')->dateTime('d/m/Y H:i')->placeholder('No'),
                TextEntry::make('privacy_accepted_at')->label('Consenso privacy e termini')->dateTime('d/m/Y H:i')->placeholder('Non registrato'),
                TextEntry::make('created_at')->label('Registrato il')->dateTime('d/m/Y H:i')->placeholder('-'),
                TextEntry::make('updated_at')->label('Ultima modifica')->dateTime('d/m/Y H:i')->placeholder('-'),
            ]);
    }
}
