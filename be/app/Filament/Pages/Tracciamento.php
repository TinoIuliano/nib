<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class Tracciamento extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Tracciamento (GTM)';

    protected static ?string $title = 'Tracciamento (Google Tag Manager)';

    protected static ?string $slug = 'tracciamento';

    protected string $view = 'filament.pages.tracciamento';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public function mount(): void
    {
        $this->form->fill([
            'attivo' => SiteSetting::get(SiteSetting::GTM_ENABLED) === '1',
            'gtm_id' => SiteSetting::get(SiteSetting::GTM_ID),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Toggle::make('attivo')
                ->label('Tracciamento attivo')
                ->helperText('Se disattivo, Google Tag Manager non viene caricato e il banner dei cookie non compare.')
                ->live(),
            TextInput::make('gtm_id')
                ->label('ID del contenitore GTM')
                ->placeholder('GTM-XXXXXXX')
                ->helperText('Inserisci solo l\'ID (inizia con GTM-): il codice di caricamento lo genera il sito, solo dopo il consenso del visitatore.')
                ->maxLength(20)
                ->regex(SiteSetting::GTM_PATTERN.'i')
                ->required(fn ($get): bool => (bool) $get('attivo'))
                ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? strtoupper(trim($state)) : null),
        ])->statePath('data');
    }

    public function salva(): void
    {
        $dati = $this->form->getState();

        SiteSetting::set(SiteSetting::GTM_ID, $dati['gtm_id'] ?? null);
        SiteSetting::set(SiteSetting::GTM_ENABLED, ($dati['attivo'] ?? false) ? '1' : '0');
        Notification::make()->title('Impostazioni di tracciamento salvate')->success()->send();
    }

    protected function getFormActions(): array
    {
        return [Action::make('salva')->label('Salva')->submit('salva')];
    }
}
