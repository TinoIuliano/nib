<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\ImageProcessor;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Account')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nome mostrato nel sito')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('password')
                            ->label('Nuova password')
                            ->password()
                            ->revealable()
                            ->minLength(8)
                            ->maxLength(255)
                            ->autocomplete('new-password')
                            ->dehydrated(fn (?string $state) => filled($state))
                            ->helperText('Lascia vuoto per non cambiarla.'),
                        Select::make('roles')
                            ->label('Ruoli')
                            ->options(UserRole::options())
                            ->multiple()
                            ->required()
                            ->dehydrated(false)
                            ->afterStateHydrated(fn (Select $component, ?User $record) => $component->state($record?->getRoleNames()->all() ?: [UserRole::Socio->value]))
                            ->helperText('Un utente può avere più ruoli (anche l\'admin, ad esempio Admin e Consigliere insieme per comparire nell\'organigramma). Admin: può fare tutto. Moderatore: modifica i giri e i loro partecipanti. Presidente e Consigliere: cariche mostrate nella pagina Società, per il resto come un socio. Socio: utilizzatore semplice del sito. Sul proprio account il ruolo Admin non si può togliere.'),                        DateTimePicker::make('approved_at')
                            ->label('Approvato il')
                            ->seconds(false)
                            ->helperText('Vuoto = in attesa. Per avvisare l\'utente via email usa l\'azione «Approva» dall\'elenco.'),
                        DateTimePicker::make('email_verified_at')
                            ->label('Email verificata il')
                            ->seconds(false)
                            ->helperText('Vuoto = email non verificata.'),
                    ]),
                Section::make('Profilo')
                    ->columns(2)
                    ->schema([
                        TextInput::make('first_name')->label('Nome')->maxLength(100),
                        TextInput::make('last_name')->label('Cognome')->maxLength(100),
                        DatePicker::make('birth_date')->label('Data di nascita')->native(false)->maxDate(now()->subYears(10))->minDate(now()->subYears(110)),
                        TextInput::make('weight')->label('Peso (kg)')->numeric()->minValue(20)->maxValue(300)->step(0.1),
                        TextInput::make('strava_url')
                            ->label('Link Strava')
                            ->url()
                            ->maxLength(255)
                            ->regex('~^https://((www\.)?strava\.com|strava\.app\.link)/~i')
                            ->validationMessages(['regex' => 'Inserisci un link Strava (https://www.strava.com/… o https://strava.app.link/…).']),
                        TextInput::make('phone')
                            ->label('Telefono')
                            ->maxLength(30)
                            ->regex('~^\+?[0-9 ./-]{6,30}$~')
                            ->validationMessages(['regex' => 'Inserisci un numero di telefono valido.']),
                        FileUpload::make('avatar_path')
                            ->label('Foto profilo')
                            ->image()
                            ->disk('public')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(ImageProcessor::MAX_SIZE_KB)
                            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file, ?User $record) => app(ImageProcessor::class)->store($file, 'avatars/'.$record->id))
                            ->deleteUploadedFileUsing(fn () => null)
                            ->helperText('La nuova foto sostituisce la precedente (viene ottimizzata come dal sito). Con la X la foto viene rimossa.'),                    ]),
            ]);
    }
}
