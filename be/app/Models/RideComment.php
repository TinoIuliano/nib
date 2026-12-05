<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['ride_id', 'user_id', 'parent_id', 'body'])]
class RideComment extends Model
{
    public const EDIT_WINDOW_MINUTES = 5;

    public function ride(): BelongsTo
    {
        return $this->belongsTo(Ride::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->oldest();
    }

    // Entro 5 minuti e senza risposte l'autore può intervenire; poi il commento si congela
    public function isFrozen(): bool
    {
        return $this->created_at->lt(now()->subMinutes(self::EDIT_WINDOW_MINUTES)) || $this->replies()->exists();
    }
}
