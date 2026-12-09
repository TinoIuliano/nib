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

    // Avviso in alto nel sito
    public const NOTICE_ENABLED = 'notice_enabled';

    public const NOTICE_BLINK = 'notice_blink';

    public const NOTICE_TYPE = 'notice_type';

    public const NOTICE_TITLE = 'notice_title';

    public const NOTICE_TEXT = 'notice_text';

    public const NOTICE_FROM = 'notice_from';

    public const NOTICE_UNTIL = 'notice_until';

    public const NOTICE_WEEKDAYS = 'notice_weekdays';

    public const NOTICE_START_TIME = 'notice_start_time';

    public const NOTICE_END_TIME = 'notice_end_time';

    public const DATA_EXPORT_ENABLED = 'data_export_enabled';

    // Link ai social nel footer: rete => [chiave in site_settings, etichetta, domini ammessi]
    public const SOCIAL = [
        'facebook' => ['social_facebook', 'Facebook', ['facebook.com', 'fb.com', 'fb.me']],
        'instagram' => ['social_instagram', 'Instagram', ['instagram.com']],
        'tiktok' => ['social_tiktok', 'TikTok', ['tiktok.com']],
    ];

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

    /** @return array<string, ?string> URL dei social (null se non impostato), nell'ordine di SOCIAL. */
    public static function socialLinks(): array
    {
        // Senza database (es. pagina d'errore 500) i link risultano vuoti
        try {
            return array_map(fn (array $rete) => filled($url = static::get($rete[0])) ? $url : null, self::SOCIAL);
        } catch (\Throwable) {
            return array_map(fn () => null, self::SOCIAL);
        }
    }

    /** Se attivo, i soci scaricano i propri dati dall'area personale. */
    public static function dataExportEnabled(): bool
    {
        return static::get(self::DATA_EXPORT_ENABLED) === '1';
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