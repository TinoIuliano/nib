<?php

namespace App\Filament\Pages;

use App\Models\AuditLog;
use App\Support\Manutenzione as StatoManutenzione;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class Manutenzione extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static ?string $navigationLabel = 'Manutenzione';

    protected static ?string $title = 'Modalità manutenzione';

    protected static ?string $slug = 'manutenzione';

    protected string $view = 'filament.pages.manutenzione';

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function attiva(): bool
    {
        return StatoManutenzione::attiva();
    }

    public function messaggio(): ?string
    {
        return StatoManutenzione::messaggio();
    }

    public function ritorno(): ?string
    {
        return StatoManutenzione::ritorno();
    }

    protected function getHeaderActions(): array
    {
        if ($this->attiva()) {
            return [
                Action::make('disattiva')
                    ->label('Disattiva manutenzione')
                    ->color('success')
                    ->modalDescription('Il sito torna online per tutti.')
                    ->schema([
                        Toggle::make('svuota_cache')
                            ->label('Aggiorna la cache di tutto il sito')
                            ->helperText('Svuota la cache dell’applicazione (impostazioni, notizie, calendario) e le viste compilate: si rigenerano alla prima visita. Non tocca le sessioni.')
                            ->default(true),
                    ])
                    ->action(function (array $data): void {
                        StatoManutenzione::disattiva();

                        if ($data['svuota_cache'] ?? false) {
                            StatoManutenzione::svuotaCache();
                        }

                        AuditLog::record('maintenance.disabled', details: ['cache aggiornata' => ($data['svuota_cache'] ?? false) ? 'sì' : 'no']);

                        Notification::make()
                            ->title('Manutenzione disattivata: il sito è di nuovo online'.(($data['svuota_cache'] ?? false) ? ' e la cache è stata aggiornata' : ''))
                            ->success()
                            ->send();
                    }),
            ];
        }

        return [
            Action::make('attiva')
                ->label('Attiva manutenzione')
                ->color('danger')
                ->modalDescription('I visitatori e i soci vedranno la pagina di manutenzione. Gli amministratori continueranno a navigare il sito normalmente.')
                ->schema([
                    Textarea::make('messaggio')
                        ->label('Messaggio per i visitatori (facoltativo)')
                        ->maxLength(500),
                    TextInput::make('ritorno')
                        ->label('Ritorno previsto (facoltativo)')
                        ->placeholder('es. oggi alle 14:00')
                        ->helperText('Testo libero mostrato ai visitatori sotto il messaggio.')
                        ->maxLength(100),
                ])
                ->action(function (array $data): void {
                    StatoManutenzione::attivaCon($data['messaggio'] ?? null, $data['ritorno'] ?? null);
                    AuditLog::record('maintenance.enabled');
                    Notification::make()->title('Manutenzione attivata')->warning()->send();
                }),
        ];
    }
}
