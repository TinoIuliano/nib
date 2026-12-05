<?php

namespace App\Filament\Resources\NewsFeeds\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class NewsFeedForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome della fonte')
                    ->helperText('Mostrato sotto ogni notizia.')
                    ->required()
                    ->maxLength(100),
                TextInput::make('url')
                    ->label('Indirizzo del feed RSS')
                    ->helperText('Indirizzo completo (https://...) di un feed RSS 2.0 o Atom.')
                    ->required()
                    ->url()
                    ->regex('/^https?:\/\//')
                    ->maxLength(500),
                Toggle::make('is_active')
                    ->label('Attivo')
                    ->default(true),
            ]);
    }
}
