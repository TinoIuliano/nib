<?php

namespace App\Models;

use App\Models\Concerns\RecordsAdminActions;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'slug', 'route_name', 'content', 'position', 'is_visible', 'login_required'])]
class Page extends Model
{
    use RecordsAdminActions;

    public function auditLabel(): string
    {
        return $this->title;
    }

    // Pagine legali: compaiono nel menù «i» e nel footer, non nel menù principale.
    public const LEGAL_SLUGS = ['privacy', 'cookie-policy', 'termini-e-condizioni'];

    protected static function booted(): void
    {
        // Le righe delle immagini spariscono in cascata dal database: i file vanno eliminati prima
        static::deleting(fn (self $page) => $page->images->each->delete());
    }

    public function images(): HasMany
    {
        return $this->hasMany(PageImage::class)->orderBy('position')->orderBy('id');
    }

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'login_required' => 'boolean',
            'position' => 'integer',
        ];
    }

    // Voci del menù principale generate dalle pagine visibili, nell'ordine scelto in amministrazione.
    // Le pagine con «solo utenti loggati» (es. Squadra, Completino, Storico Giri) compaiono solo dopo il login.
    // Se il database non è raggiungibile (es. pagina d'errore 500) il menù resta senza queste voci.
    public static function menuItems(): array
    {
        try {
            return static::where('is_visible', true)
                ->whereNotIn('slug', self::LEGAL_SLUGS)
                ->when(! auth()->check(), fn ($query) => $query->where('login_required', false))
                ->orderBy('position')
                ->orderBy('id')
                ->get(['title', 'slug', 'route_name'])
                ->map(fn (self $page) => $page->route_name
                    ? ['label' => $page->title, 'slug' => $page->slug, 'route' => $page->route_name]
                    : ['label' => $page->title, 'slug' => $page->slug, 'route' => 'pages.show', 'params' => [$page->slug]])
                ->all();
        } catch (\Throwable) {
            return [];
        }
    }

    // Voci del menù «i» e del footer: le pagine legali visibili, nell'ordine di LEGAL_SLUGS.
    public static function legalItems(): array
    {
        try {
            return static::where('is_visible', true)
                ->whereIn('slug', self::LEGAL_SLUGS)
                ->get(['title', 'slug'])
                ->sortBy(fn (self $page) => array_search($page->slug, self::LEGAL_SLUGS, true))
                ->map(fn (self $page) => ['label' => $page->title, 'route' => 'pages.show', 'params' => [$page->slug]])
                ->values()
                ->all();
        } catch (\Throwable) {
            return [];
        }
    }
}
