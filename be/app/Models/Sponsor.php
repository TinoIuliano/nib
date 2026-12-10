<?php

namespace App\Models;

use App\Models\Concerns\RecordsAdminActions;
use App\Services\ImageProcessor;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'url', 'logo_path', 'position', 'is_active'])]
class Sponsor extends Model
{
    use RecordsAdminActions;

    public function auditLabel(): string
    {
        return $this->name;
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'position' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Sostituendo o eliminando lo sponsor, il vecchio logo e le sue varianti vengono rimossi
        static::updated(function (self $sponsor) {
            if ($sponsor->wasChanged('logo_path')) {
                app(ImageProcessor::class)->delete($sponsor->getOriginal('logo_path'));
            }
        });
        static::deleted(fn (self $sponsor) => app(ImageProcessor::class)->delete($sponsor->logo_path));
    }

    /** Sponsor visibili sul sito, nell'ordine scelto dall'admin. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('position')->orderBy('id');
    }

    public function logoUrl(): string
    {
        return Storage::disk('public')->url($this->logo_path);
    }

    public function logoSrcset(): ?string
    {
        return ImageProcessor::srcset($this->logo_path);
    }
}
