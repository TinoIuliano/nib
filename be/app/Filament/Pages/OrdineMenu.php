<?php

namespace App\Filament\Pages;

use App\Models\AuditLog;
use App\Support\MenuAdmin;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationItem;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class OrdineMenu extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBars3;

    protected static ?string $navigationLabel = 'Ordine del menù';

    protected static ?string $title = 'Ordine delle voci del menù';

    protected static ?string $slug = 'ordine-menu';

    protected string $view = 'filament.pages.ordine-menu';

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    /** @return array<string, string> chiave => etichetta, nell'ordine attuale del menù */
    public function voci(): array
    {
        return collect(Filament::getCurrentPanel()->getNavigation())
            ->flatMap(fn ($gruppo) => collect($gruppo->getItems()))
            ->mapWithKeys(fn (NavigationItem $voce) => [$voce->getKey() => (string) $voce->getLabel()])
            ->all();
    }

    /** @param list<string> $chiavi nuovo ordine completo delle voci visibili */
    public function riordina(array $chiavi): void
    {
        abort_unless(static::canAccess(), 403);

        $visibili = array_keys($this->voci());
        abort_unless(count($chiavi) === count($visibili) && ! array_diff($chiavi, $visibili), 422);

        MenuAdmin::salva($chiavi);
        AuditLog::record('menu.reordered');

        // Ricarica la pagina per aggiornare anche il menù laterale
        $this->redirect(static::getUrl());
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('ripristina')
                ->label('Ripristina ordine predefinito')
                ->color('gray')
                ->requiresConfirmation()
                ->action(function (): void {
                    abort_unless(static::canAccess(), 403);
                    MenuAdmin::ripristina();
                    AuditLog::record('menu.reset');
                    Notification::make()->title('Ordine del menù ripristinato')->success()->send();
                    $this->redirect(static::getUrl());
                }),
        ];
    }
}
