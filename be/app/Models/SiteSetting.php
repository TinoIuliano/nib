<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value'])]
class SiteSetting extends Model
{
    public const GTM_ID = 'gtm_id';

    public const GTM_ENABLED = 'gtm_enabled';

    public const GTM_PATTERN = '/^GTM-[A-Z0-9]{4,12}$/';

    public $incrementing = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    const CREATED_AT = null;

    public static function get(string $key): ?string
    {
        return Cache::rememberForever('site_setting.'.$key, fn () => static::query()->whereKey($key)->value('value'));
    }

    public static function set(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget('site_setting.'.$key);
    }

    /** ID del contenitore GTM da caricare, solo se il tracciamento è attivo e l'ID è valido. */
    public static function gtmAttivo(): ?string
    {
        // Senza database (es. pagina d'errore 500) il tracciamento resta spento
        try {
            if (static::get(self::GTM_ENABLED) !== '1') {
                return null;
            }

            $id = static::get(self::GTM_ID);
        } catch (\Throwable) {
            return null;
        }

        return $id !== null && preg_match(self::GTM_PATTERN, $id) ? $id : null;
    }
}