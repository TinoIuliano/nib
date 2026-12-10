<?php

namespace App\Filament\Resources\Sponsors\Schemas;

use App\Services\ImageProcessor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class SponsorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome dello sponsor')
                    ->helperText('Usato come testo alternativo del logo.')
                    ->required()
                    ->maxLength(100),
                TextInput::make('url')
                    ->label('Link al sito dello sponsor')
                    ->helperText('Indirizzo completo (https://...).')
                    ->required()
                    ->url()
                    ->regex('/^https?:\/\//')
                    ->maxLength(500),
                FileUpload::make('logo_path')
                    ->label('Logo')
                    ->image()
                    ->disk('public')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(ImageProcessor::MAX_SIZE_KB)
                    ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file) => app(ImageProcessor::class)->store($file, 'sponsors'))
                    ->deleteUploadedFileUsing(fn () => null)
                    ->helperText('Il logo viene ottimizzato come ogni immagine del sito. Meglio se con sfondo trasparente.')
                    ->required(),
                Toggle::make('is_active')
                    ->label('Visibile sul sito')
                    ->default(true),
            ]);
    }
}
