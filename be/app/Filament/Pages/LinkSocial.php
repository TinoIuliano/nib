<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class LinkSocial extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static ?string $navigationLabel = 'Link social';

    protected static ?string $title = 'Link social';

    protected static ?string $slug = 'link-social';

    protected string $view = 'filament.pages.link-social';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(array_map(fn (array $rete) => SiteSetting::get($rete[0]), SiteSetting::SOCIAL));
    }

    public function form(Schema $schema): Schema
    {
        $campi = [];
        foreach (SiteSetting::SOCIAL as $rete => [$chiave, $etichetta, $domini]) {
            $campi[] = TextInput::make($rete)
                ->label($etichetta)
                ->url()
                ->maxLength(255)
                ->placeholder('https://www.'.$domini[0].'/...')
                ->rule(fn () => function (string $attribute, mixed $value, \Closure $fail) use ($domini, $etichetta): void {
                    $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));
                    $valido = collect($domini)->contains(fn (string $d) => $host === $d || str_ends_with($host, '.'.$d));
                    if (! str_starts_with((string) $value, 'https://') || ! $valido) {
                        $fail("Inserisci un indirizzo https:// di {$etichetta}.");
                    }
                });
        }

        return $schema->components($campi)->statePath('data');
    }

    public function salva(): void
    {
        $dati = $this->form->getState();

        foreach (SiteSetting::SOCIAL as $rete => [$chiave]) {
            SiteSetting::set($chiave, filled($dati[$rete] ?? null) ? trim($dati[$rete]) : null);
        }
        Notification::make()->title('Link social salvati')->success()->send();
    }

    protected function getFormActions(): array
    {
        return [Action::make('salva')->label('Salva')->submit('salva')];
    }
}
