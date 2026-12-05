<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Services\ImageProcessor;
use Illuminate\Support\Facades\Storage;

#[Fillable(['ride_id', 'user_id', 'path'])]
class RidePhoto extends Model
{
    protected static function booted(): void
    {
        static::deleting(fn (self $photo) => app(ImageProcessor::class)->delete($photo->path));
    }

    public function ride(): BelongsTo
    {
        return $this->belongsTo(Ride::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function thumbUrl(): string
    {
        return ImageProcessor::variantUrl($this->path, 480);
    }

    public function srcset(): ?string
    {
        return ImageProcessor::srcset($this->path);
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}
