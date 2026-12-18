<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'path', 'route', 'distance_m', 'ascent_m'])]
class GpxTrack extends Model
{
    public const DISK = 'local';

    protected static function booted(): void
    {
        static::deleting(fn (self $track) => Storage::disk(self::DISK)->delete($track->path));
    }

    protected function casts(): array
    {
        return ['route' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rides(): HasMany
    {
        return $this->hasMany(Ride::class);
    }

    public function distanceKm(): string
    {
        return number_format($this->distance_m / 1000, 1, ',', '.');
    }

    public function summary(): string
    {
        return $this->distanceKm().' km'.($this->ascent_m !== null ? ', '.__('dislivello').' +'.$this->ascent_m.' m' : '');
    }
}
