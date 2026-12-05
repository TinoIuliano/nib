<?php

namespace App\Models;

use App\Support\CyclingNews;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'url', 'is_active', 'position'])]
class NewsFeed extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'position' => 'integer',
        ];
    }

    // Ogni modifica ai feed svuota la cache delle notizie, così il cambiamento si vede subito
    protected static function booted(): void
    {
        static::saved(fn () => CyclingNews::forget());
        static::deleted(fn () => CyclingNews::forget());
    }
}
