<?php

namespace App\Support;

use App\Models\SiteSetting;
use Carbon\CarbonInterface;

/** Avviso mostrato in alto nel sito, nel periodo, nei giorni e negli orari scelti dall'admin. */
class SiteNotice
{
    /** @return array{type: string, title: ?string, text: string, blink: bool}|null */
    public static function current(?CarbonInterface $now = null): ?array
    {
        // Senza database (es. pagina d'errore 500) nessun avviso
        try {
            if (SiteSetting::get(SiteSetting::NOTICE_ENABLED) !== '1') {
                return null;
            }

            $text = trim((string) SiteSetting::get(SiteSetting::NOTICE_TEXT));
            if ($text === '' || ! self::isInWindow($now ?? now())) {
                return null;
            }

            return [
                'type' => SiteSetting::get(SiteSetting::NOTICE_TYPE) ?: 'info',
                'title' => SiteSetting::get(SiteSetting::NOTICE_TITLE) ?: null,
                'text' => $text,
                'blink' => SiteSetting::get(SiteSetting::NOTICE_BLINK) === '1',
            ];
        } catch (\Throwable) {
            return null;
        }
    }

    private static function isInWindow(CarbonInterface $now): bool
    {
        $from = SiteSetting::get(SiteSetting::NOTICE_FROM);
        $until = SiteSetting::get(SiteSetting::NOTICE_UNTIL);
        if (filled($from) && $now->lt(now()->parse($from))) {
            return false;
        }
        if (filled($until) && $now->gt(now()->parse($until))) {
            return false;
        }

        $weekdays = json_decode((string) SiteSetting::get(SiteSetting::NOTICE_WEEKDAYS), true) ?: [];
        if ($weekdays && ! in_array($now->dayOfWeekIso, $weekdays, true)) {
            return false;
        }

        $start = SiteSetting::get(SiteSetting::NOTICE_START_TIME);
        $end = SiteSetting::get(SiteSetting::NOTICE_END_TIME);
        if (blank($start) && blank($end)) {
            return true;
        }

        $time = $now->format('H:i');
        $start = filled($start) ? substr($start, 0, 5) : '00:00';
        $end = filled($end) ? substr($end, 0, 5) : '23:59';

        // Fascia a cavallo della mezzanotte (es. 22:00-06:00)
        return $start <= $end ? ($time >= $start && $time <= $end) : ($time >= $start || $time <= $end);
    }
}
