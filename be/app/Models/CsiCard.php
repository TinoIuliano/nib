<?php

namespace App\Models;

use App\Services\ImageProcessor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CsiCard extends Model
{
    /** Le tessere contengono dati personali: stanno sul disco privato, mai in public/. */
    public const DISK = 'local';

    protected $fillable = ['user_id', 'year', 'image_path', 'uploaded_by'];

    /** Primo anno di tesseramento gestito dal sito. */
    public const FIRST_YEAR = 2026;

    /** Anni selezionabili: dal primo anno fino all'anno corrente (o all'ultimo con tessere caricate). */
    public static function years(): array
    {
        $last = max((int) now()->year, (int) static::max('year'), self::FIRST_YEAR);

        return range($last, self::FIRST_YEAR);
    }

    protected static function booted(): void
    {
        static::deleting(function (self $card) {
            app(ImageProcessor::class)->delete($card->image_path, self::DISK);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
