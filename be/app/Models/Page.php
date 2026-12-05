<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'route_name', 'content', 'position', 'is_visible', 'login_required'])]
class Page extends Model
{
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
                ->when(! auth()->check(), fn ($query) => $query->where('login_required', false))
                ->orderBy('position')
                ->orderBy('id')
                ->get(['title', 'slug', 'route_name'])
                ->map(fn (self $page) => $page->route_name
                    ? ['label' => $page->title, 'route' => $page->route_name]
                    : ['label' => $page->title, 'route' => 'pages.show', 'params' => [$page->slug]])
                ->all();
        } catch (\Throwable) {
            return [];
        }
    }
}
