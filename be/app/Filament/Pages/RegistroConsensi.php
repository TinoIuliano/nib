<?php

namespace App\Filament\Pages;

use App\Models\AuditLog;
use App\Models\ConsentLog;
use App\Support\ConsentLogger;
use App\Support\ConsentReport;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistroConsensi extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShieldCheck;

    protected static ?string $navigationLabel = 'Registro consensi';

    protected static ?string $title = 'Registro dei consensi';

    protected static ?string $slug = 'registro-consensi';

    protected string $view = 'filament.pages.registro-consensi';

    public string $email = '';

    public string $searched = '';

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function cerca(): void
    {
        $this->validate(['email' => ['required', 'email', 'max:255']]);
        $this->searched = mb_strtolower(trim($this->email));

        $this->traccia('consent.searched');
    }

    public function records(): Collection
    {
        return $this->searched === '' ? collect() : ConsentReport::rows($this->searched);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('csv')
                ->label('Scarica CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->visible(fn () => $this->searched !== '')
                ->action(fn () => $this->scarica('csv')),
            Action::make('report')
                ->label('Scarica report stampabile')
                ->icon(Heroicon::OutlinedPrinter)
                ->visible(fn () => $this->searched !== '')
                ->action(fn () => $this->scarica('html')),
            Action::make('purge')
                ->label('Elimina prove scadute')
                ->icon(Heroicon::OutlinedTrash)
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Elimina le prove di consenso scadute')
                ->modalDescription(fn () => 'Verranno eliminate definitivamente '.ConsentLogger::expiredQuery()->count().' prove con scadenza di conservazione superata, insieme alle copie dei testi legali non più referenziate. L\'operazione non è reversibile.')
                ->modalSubmitActionLabel('Elimina')
                ->action(fn () => $this->eliminaScadute()),
        ];
    }

    private function eliminaScadute(): void
    {
        abort_unless(static::canAccess(), 403);

        [$logs, $snapshots] = ConsentLogger::purgeExpired();
        AuditLog::record('consent.purged', null, null, ['prove' => $logs, 'copie_testi' => $snapshots]);

        Notification::make()->title("Prove eliminate: {$logs}; copie dei testi eliminate: {$snapshots}.")->success()->send();
    }

    private function scarica(string $format): StreamedResponse
    {
        abort_unless(static::canAccess() && $this->searched !== '', 403);

        $rows = ConsentReport::rows($this->searched);
        $this->traccia('consent.exported', ['formato' => $format, 'righe' => $rows->count(), 'impronta' => ConsentReport::integrityHash($rows)]);

        $content = $format === 'csv'
            ? ConsentReport::csv($rows)
            : ConsentReport::html($rows, $this->searched, auth()->user()->name);

        return response()->streamDownload(
            fn () => print ($content),
            'consensi-'.substr(ConsentLog::hashEmail($this->searched), 0, 10).'-'.now()->format('Ymd-His').'.'.$format,
        );
    }

    /** Ogni consultazione ed esportazione è registrata; nel registro azioni si usa solo l'impronta dell'email. */
    private function traccia(string $action, array $details = []): void
    {
        AuditLog::record($action, null, substr(ConsentLog::hashEmail($this->searched), 0, 12), $details ?: null);
    }
}
