<?php

namespace App\Filament\Pages;

use App\Models\AuditLog;
use App\Models\NoticePreset;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AvvisiEDati extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMegaphone;

    protected static ?string $navigationLabel = 'Avvisi e dati';

    protected static ?string $title = 'Avvisi agli utenti e download dei dati';

    protected static ?string $slug = 'avvisi-e-dati';

    protected string $view = 'filament.pages.avvisi-e-dati';

    private const TIPI = ['info' => 'Informativo (blu)', 'warning' => 'Avviso (giallo)', 'urgent' => 'Urgente (rosso)'];

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function mount(): void
    {
        $this->form->fill($this->valoriAttuali());
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Avviso del sito')
                ->description('Riquadro in alto in tutte le pagine, senza cookie. Compare solo nel periodo, nei giorni e negli orari scelti.')
                ->schema([
                    Toggle::make('avviso_attivo')->label('Mostra l\'avviso')->live(),
                    Select::make('preset_id')
                        ->label('Usa un messaggio predefinito')
                        ->helperText('Compila tipo, titolo e testo qui sotto, che puoi poi modificare. I messaggi si gestiscono nella tabella in fondo alla pagina.')
                        ->options(fn (): array => NoticePreset::query()->orderBy('title')->pluck('title', 'id')->all())
                        ->placeholder('— scegli —')
                        ->live()
                        ->dehydrated(false)
                        ->afterStateUpdated(function ($state, $set): void {
                            $preset = $state ? NoticePreset::find($state) : null;

                            if ($preset) {
                                $set('avviso_tipo', $preset->type);
                                $set('avviso_titolo', $preset->title);
                                $set('avviso_testo', $preset->text);
                            }
                        }),
                    Select::make('avviso_tipo')->label('Tipo')->options(self::TIPI)->default('info')->required()->native(false),
                    Toggle::make('avviso_lampeggia')
                        ->label('Fai lampeggiare l\'avviso')
                        ->helperText('Pulsazione lenta come quella del menù hamburger; disattivata per chi ha ridotto le animazioni nel dispositivo.'),
                    TextInput::make('avviso_titolo')->label('Titolo (facoltativo)')->maxLength(120),
                    Textarea::make('avviso_testo')
                        ->label('Testo')
                        ->rows(3)
                        ->maxLength(1000)
                        ->required(fn ($get): bool => (bool) $get('avviso_attivo')),
                ]),
            Section::make('Quando compare')
                ->description('Senza giorni fissi l\'avviso resta visibile per tutto il periodo. Con giorni fissi compare solo in quei giorni, dentro il periodo.')
                ->schema([
                    DateTimePicker::make('avviso_dal')->label('Visibile dal (facoltativo)')->helperText('Se vuoto, compare subito.')->seconds(false),
                    DateTimePicker::make('avviso_al')->label('Visibile fino al (facoltativo)')->helperText('Se vuoto, resta visibile finché non lo disattivi.')->seconds(false),
                    CheckboxList::make('avviso_giorni')
                        ->label('Solo nei giorni della settimana')
                        ->columns(['default' => 2, 'sm' => 4])
                        ->options([1 => 'Lunedì', 2 => 'Martedì', 3 => 'Mercoledì', 4 => 'Giovedì', 5 => 'Venerdì', 6 => 'Sabato', 7 => 'Domenica'])
                        ->columnSpanFull(),
                    TimePicker::make('avviso_ora_da')->label('Dalle ore (facoltativo)')->seconds(false),
                    TimePicker::make('avviso_ora_a')->label('Alle ore (facoltativo)')->seconds(false),
                ]),
            Section::make('Download dei dati da parte dei soci')
                ->schema([
                    Toggle::make('export_attivo')
                        ->label('Consenti ai soci di scaricare i propri dati')
                        ->helperText('Se attivo, nell\'area personale compare «Scarica i miei dati»: uno ZIP con profilo, giri organizzati, partecipazioni, commenti e foto caricate. Da attivare, ad esempio, nel periodo di preavviso di chiusura.'),
                ]),
        ])->statePath('data');
    }

    public function salva(): void
    {
        $dati = $this->form->getState();
        $precedente = $this->valoriAttuali();

        SiteSetting::set(SiteSetting::NOTICE_ENABLED, ($dati['avviso_attivo'] ?? false) ? '1' : '0');
        SiteSetting::set(SiteSetting::NOTICE_BLINK, ($dati['avviso_lampeggia'] ?? false) ? '1' : '0');
        SiteSetting::set(SiteSetting::NOTICE_TYPE, $dati['avviso_tipo'] ?? 'info');
        foreach ([
            SiteSetting::NOTICE_TITLE => 'avviso_titolo',
            SiteSetting::NOTICE_TEXT => 'avviso_testo',
            SiteSetting::NOTICE_FROM => 'avviso_dal',
            SiteSetting::NOTICE_UNTIL => 'avviso_al',
            SiteSetting::NOTICE_START_TIME => 'avviso_ora_da',
            SiteSetting::NOTICE_END_TIME => 'avviso_ora_a',
        ] as $chiave => $campo) {
            SiteSetting::set($chiave, filled($dati[$campo] ?? null) ? trim($dati[$campo]) : null);
        }
        $giorni = collect($dati['avviso_giorni'] ?? [])->map(fn ($g) => (int) $g)->unique()->sort()->values()->all();
        SiteSetting::set(SiteSetting::NOTICE_WEEKDAYS, $giorni ? json_encode($giorni) : null);
        SiteSetting::set(SiteSetting::DATA_EXPORT_ENABLED, ($dati['export_attivo'] ?? false) ? '1' : '0');

        AuditLog::record('notice.updated', null, null, ['prima' => $precedente, 'dopo' => $dati]);

        Notification::make()->title('Impostazioni salvate')->success()->send();
    }

    protected function getFormActions(): array
    {
        return [Action::make('salva')->label('Salva')->submit('salva')];
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Messaggi predefiniti')
            ->description('Si scelgono dal menù «Usa un messaggio predefinito» dell\'avviso; impostano anche il tipo.')
            ->query(fn (): Builder => NoticePreset::query())
            ->columns([
                TextColumn::make('type')->label('Tipo')->badge()
                    ->formatStateUsing(fn (string $state) => self::TIPI[$state] ?? $state)
                    ->color(fn (string $state) => ['info' => 'info', 'warning' => 'warning', 'urgent' => 'danger'][$state] ?? 'gray'),
                TextColumn::make('title')->label('Titolo')->searchable()->sortable(),
                TextColumn::make('text')->label('Testo')->limit(90),
            ])
            ->defaultSort('title')
            ->headerActions([
                CreateAction::make()
                    ->label('Aggiungi messaggio')
                    ->modalHeading('Nuovo messaggio predefinito')
                    ->schema($this->campiPredefinito())
                    ->using(fn (array $data): NoticePreset => $this->registra(new NoticePreset, $data, 'notice_preset.created')),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Modifica')
                    ->schema($this->campiPredefinito())
                    ->using(fn (NoticePreset $record, array $data): NoticePreset => $this->registra($record, $data, 'notice_preset.updated')),
                DeleteAction::make()
                    ->label('Elimina')
                    ->modalDescription('L\'avviso già pubblicato non viene toccato.')
                    ->after(fn (NoticePreset $record) => AuditLog::record('notice_preset.deleted', $record, $record->title)),
            ])
            ->paginated(false)
            ->emptyStateHeading('Nessun messaggio predefinito');
    }

    private function campiPredefinito(): array
    {
        return [
            Select::make('type')->label('Tipo')->options(self::TIPI)->default('info')->required()->native(false),
            TextInput::make('title')->label('Titolo')->required()->maxLength(120),
            Textarea::make('text')->label('Testo')->required()->rows(3)->maxLength(1000),
        ];
    }

    private function registra(NoticePreset $preset, array $data, string $azione): NoticePreset
    {
        $preset->fill(array_map(fn ($v) => trim((string) $v), $data))->save();
        AuditLog::record($azione, $preset, $preset->title);

        return $preset;
    }

    private function valoriAttuali(): array
    {
        return [
            'avviso_attivo' => SiteSetting::get(SiteSetting::NOTICE_ENABLED) === '1',
            'avviso_lampeggia' => SiteSetting::get(SiteSetting::NOTICE_BLINK) === '1',
            'avviso_tipo' => SiteSetting::get(SiteSetting::NOTICE_TYPE) ?: 'info',
            'avviso_titolo' => SiteSetting::get(SiteSetting::NOTICE_TITLE),
            'avviso_testo' => SiteSetting::get(SiteSetting::NOTICE_TEXT),
            'avviso_dal' => SiteSetting::get(SiteSetting::NOTICE_FROM),
            'avviso_al' => SiteSetting::get(SiteSetting::NOTICE_UNTIL),
            'avviso_giorni' => collect(json_decode((string) SiteSetting::get(SiteSetting::NOTICE_WEEKDAYS), true) ?: [])->map(fn ($g) => (string) $g)->all(),
            'avviso_ora_da' => SiteSetting::get(SiteSetting::NOTICE_START_TIME),
            'avviso_ora_a' => SiteSetting::get(SiteSetting::NOTICE_END_TIME),
            'export_attivo' => SiteSetting::dataExportEnabled(),
        ];
    }
}
