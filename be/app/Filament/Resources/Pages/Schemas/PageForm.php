<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Models\Page;
use App\Services\ImageProcessor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Titolo (voce del menù)')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, $set, $get, ?Page $record) {
                        if (! $record && blank($get('slug'))) {
                            $set('slug', Str::slug((string) $state));
                        }
                    }),
                TextInput::make('slug')
                    ->label('Indirizzo')
                    ->helperText('Parte finale dell\'URL: /pagine/indirizzo. Cambiarlo rompe i link già condivisi.')
                    ->required()
                    ->maxLength(255)
                    ->alphaDash()
                    ->unique(ignoreRecord: true),
                Toggle::make('is_visible')
                    ->label('Visibile nel menù e sul sito')
                    ->default(true),
                Toggle::make('login_required')
                    ->label('Solo per utenti loggati')
                    ->helperText('Se attivo, la pagina e la voce di menù compaiono solo dopo il login.')
                    ->default(false),
                Repeater::make('images')
                    ->label('Immagini')
                    ->relationship()
                    ->orderColumn('position')
                    ->reorderable()
                    ->collapsible()
                    ->addActionLabel('Aggiungi immagine')
                    ->itemLabel(fn (array $state): ?string => $state['caption'] ?? null)
                    ->helperText('Mostrate in cima alla pagina, nell\'ordine scelto, ciascuna con la sua intestazione. Un PNG con sfondo trasparente resta trasparente.')
                    ->hidden(fn (?Page $record) => filled($record?->route_name))
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('caption')
                            ->label('Intestazione')
                            ->placeholder('Es. Completino 2026')
                            ->required()
                            ->maxLength(150),
                        FileUpload::make('path')
                            ->label('Immagine')
                            ->image()
                            ->disk('public')
                            ->directory('pages')
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                            ->maxSize(ImageProcessor::MAX_SIZE_KB)
                            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file) => app(ImageProcessor::class)->store($file, 'pages'))
                            ->required(),
                    ]),                RichEditor::make('content')
                    ->label('Contenuto')
                    ->helperText('Se vuoto, la pagina mostra «Resta connesso, arriverà a breve».')
                    ->hidden(fn (?Page $record) => filled($record?->route_name))
                    ->columnSpanFull(),
            ]);
    }
}
