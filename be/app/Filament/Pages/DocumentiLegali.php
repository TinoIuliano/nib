<?php

namespace App\Filament\Pages;

use App\Models\Page as SitePage;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;

class DocumentiLegali extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPrinter;

    protected static ?string $navigationLabel = 'Documenti legali';

    protected static ?string $title = 'Documenti legali (menù «i»)';

    protected static ?string $slug = 'documenti-legali';

    protected string $view = 'filament.pages.documenti-legali';

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function documenti(): Collection
    {
        return SitePage::whereIn('slug', SitePage::LEGAL_SLUGS)->orderBy('title')->get();
    }
}
