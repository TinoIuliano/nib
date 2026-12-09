<?php

namespace App\Support;

use App\Models\SiteSetting;

/** Ordine personalizzato delle voci del menù del pannello admin (elenco di chiavi delle voci). */
class MenuAdmin
{
    public const CHIAVE = 'admin_menu_order';

    /** @return list<string> */
    public static function ordine(): array
    {
        $salvato = json_decode((string) SiteSetting::get(self::CHIAVE), true);

        return is_array($salvato) ? array_values(array_filter($salvato, 'is_string')) : [];
    }

    /** Salva l'ordine delle voci visibili; quelle nascoste a questo utente restano in coda. */
    public static function salva(array $chiavi): void
    {
        $chiavi = array_values(array_unique($chiavi));

        SiteSetting::set(self::CHIAVE, json_encode([...$chiavi, ...array_diff(self::ordine(), $chiavi)]));
    }

    public static function ripristina(): void
    {
        SiteSetting::set(self::CHIAVE, null);
    }
}
