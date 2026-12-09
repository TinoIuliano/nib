<?php

namespace App\Filament\Resources\MailTemplates\Schemas;

use App\Models\MailTemplate;
use App\Support\MailTemplates;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class MailTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Text::make(fn (MailTemplate $record) => new HtmlString('<strong>'.e(MailTemplates::definition($record->key)['label']).'</strong>'))->columnSpanFull(),
                Text::make(fn (MailTemplate $record) => new HtmlString(
                    'Segnaposto utilizzabili (sostituiti all\'invio): '.collect(MailTemplates::definition($record->key)['placeholders'])
                        ->map(fn (string $name) => '<code>{'.$name.'}</code> '.e(MailTemplates::PLACEHOLDERS[$name][0]))
                        ->implode(' · ')
                ))->columnSpanFull(),
                Toggle::make('active')->label('Attivo')
                    ->helperText('Se disattivato, questa mail non viene più inviata.')
                    ->columnSpanFull(),
                TextInput::make('subject')->label('Oggetto')->required()->maxLength(255)->columnSpanFull(),
                RichEditor::make('body')->label('Testo')->required()
                    ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList', 'undo', 'redo'])
                    ->columnSpanFull(),
                TextInput::make('action_label')->label('Testo del pulsante')->maxLength(100)
                    ->helperText('Il pulsante porta al link previsto per questo messaggio. Lascia vuoto per non mostrarlo.')
                    ->visible(fn (MailTemplate $record) => MailTemplates::defaults($record->key)['action_label'] !== null),
            ]);
    }
}
