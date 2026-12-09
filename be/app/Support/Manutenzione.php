<?php

namespace App\Support;

use Illuminate\Support\Facades\Artisan;

/**
 * Stato della modalità manutenzione, salvato in un file flag: funziona anche con il database non raggiungibile.
 */
class Manutenzione
{
    public static function percorso(): string
    {
        return storage_path('framework/manutenzione'.(app()->runningUnitTests() ? '.test' : '').'.json');
    }

    public static function attiva(): bool
    {
        return is_file(self::percorso());
    }

    public static function messaggio(): ?string
    {
        return self::campo('messaggio');
    }

    /** Ritorno previsto indicato dall'admin (testo libero, es. «oggi alle 14:00»). */
    public static function ritorno(): ?string
    {
        return self::campo('ritorno');
    }

    private static function campo(string $chiave): ?string
    {
        if (! self::attiva()) {
            return null;
        }

        $dati = json_decode((string) file_get_contents(self::percorso()), true);

        return is_array($dati) && filled($dati[$chiave] ?? null) ? (string) $dati[$chiave] : null;
    }

    public static function attivaCon(?string $messaggio = null, ?string $ritorno = null): void
    {
        file_put_contents(self::percorso(), json_encode([
            'messaggio' => $messaggio,
            'ritorno' => $ritorno,
            'attivata_il' => now()->toIso8601String(),
        ], JSON_UNESCAPED_UNICODE));
    }

    public static function disattiva(): void
    {
        if (self::attiva()) {
            unlink(self::percorso());
        }
    }

    /** Svuota la cache applicativa e le viste Blade compilate (sessioni e flag di manutenzione restano). */
    public static function svuotaCache(): void
    {
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
    }
}
