<?php

namespace App\Support\Calendario;

use Carbon\CarbonImmutable;

/**
 * Base dei calendari 2027: ogni riga è [dal, al|null, nome, località, provincia, regione, tipo, confermata, info, link].
 * «confermata» = data pubblicata dall'organizzatore o dall'ente; false = data stimata/da confermare.
 */
abstract class Calendario
{
    public const ANNO = 2027;

    public const PIU_REGIONI = 'Più regioni';

    /** @return list<array<int, mixed>> */
    abstract protected static function righe(): array;

    /** Fonti da cui sono stati raccolti i dati, mostrate in pagina. */
    abstract public static function fonti(): array;

    /** @return array<string, list<array<string, mixed>>> regione => manifestazioni in ordine di data (regioni in ordine alfabetico, «Più regioni» in testa) */
    public static function perRegione(): array
    {
        $gruppi = [];

        foreach (static::righe() as [$dal, $al, $nome, $luogo, $provincia, $regione, $tipo, $confermata, $info, $link]) {
            $gruppi[$regione][] = [
                'dal' => CarbonImmutable::parse($dal),
                'al' => $al ? CarbonImmutable::parse($al) : null,
                'nome' => $nome,
                'luogo' => $luogo,
                'provincia' => $provincia,
                'regione' => $regione,
                'tipo' => $tipo,
                'confermata' => $confermata,
                'info' => $info,
                'link' => $link,
            ];
        }

        foreach ($gruppi as &$righe) {
            usort($righe, fn (array $a, array $b) => $a['dal']->timestamp <=> $b['dal']->timestamp);
        }
        unset($righe);

        uksort($gruppi, function (string $a, string $b) {
            if ($a === self::PIU_REGIONI || $b === self::PIU_REGIONI) {
                return $a === self::PIU_REGIONI ? -1 : 1;
            }

            return strcmp($a, $b);
        });

        return $gruppi;
    }

    public static function totale(): int
    {
        return count(static::righe());
    }
}
