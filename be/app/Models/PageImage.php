<?php

namespace App\Models;

use App\Services\ImageProcessor;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['page_id', 'path', 'caption', 'position'])]
class PageImage extends Model
{
    protected static function booted(): void
    {
        static::deleting(fn (self $image) => app(ImageProcessor::class)->delete($image->path));
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function url(): string
    {
        return Storage::disk('public')->url($this->path);
    }
}