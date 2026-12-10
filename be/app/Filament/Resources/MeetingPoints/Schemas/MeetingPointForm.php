<?php

namespace App\Filament\Resources\MeetingPoints\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class MeetingPointForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome del punto')
                    ->helperText('Il nome che gli utenti conoscono (es. «Rotonda Diaz»).')
                    ->required()
                    ->maxLength(100),
                TextInput::make('description')
                    ->label('Descrizione breve (facoltativa)')
                    ->helperText('Es. «davanti al bar». Compare accanto al nome nel menù.')
                    ->maxLength(255),
                Section::make('Posizione')
                    ->description('Cerca un indirizzo e clicca sulla mappa sul punto esatto di incontro: latitudine e longitudine si compilano da sole (si possono anche modificare a mano).')
                    ->schema([
                        View::make('filament.forms.meeting-point-map')->columnSpanFull(),
                        TextInput::make('lat')->label('Latitudine')->required()->numeric()->minValue(-90)->maxValue(90)->placeholder('40.835000'),
                        TextInput::make('lng')->label('Longitudine')->required()->numeric()->minValue(-180)->maxValue(180)->placeholder('14.250000'),
                    ])
                    ->columns(2),
                Toggle::make('is_active')
                    ->label('Proposto agli utenti')
                    ->default(true),
            ]);
    }
}
