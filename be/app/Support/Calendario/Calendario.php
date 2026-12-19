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

    /** Regioni vicine alla nostra sede: in pagina vengono subito dopo «Più regioni» e sono evidenziate. */
    public const REGIONI_VICINE = ['Campania', 'Lazio', 'Puglia'];

    /** @return list<array<int, mixed>> */
    abstract protected static function righe(): array;

    /** Fonti da cui sono stati raccolti i dati, mostrate in pagina. */
    abstract public static function fonti(): array;

    /** @return list<array<string, mixed>> tutte le manifestazioni; «dal» è null se la data non è ancora definita */
    protected static function voci(): array
    {
        return array_map(
            fn (array $riga) => [
                'dal' => $riga[0] ? CarbonImmutable::parse($riga[0]) : null,
                'al' => $riga[1] ? CarbonImmutable::parse($riga[1]) : null,
                'nome' => $riga[2],
                'luogo' => $riga[3],
                'provincia' => $riga[4],
                'regione' => $riga[5],
                'tipo' => $riga[6],
                'confermata' => $riga[7],
                'info' => $riga[8],
                'link' => $riga[9],
            ],
            static::righe(),
        );
    }

    /** @return list<array<string, mixed>> manifestazioni con data, in ordine di data */
    protected static function conData(): array
    {
        $voci = array_values(array_filter(static::voci(), fn (array $voce) => $voce['dal'] !== null));
        usort($voci, fn (array $a, array $b) => $a['dal']->timestamp <=> $b['dal']->timestamp);

        return $voci;
    }

    /** @return list<array<string, mixed>> manifestazioni con data ancora da definire, in ordine alfabetico */
    public static function daDefinire(): array
    {
        $voci = array_values(array_filter(static::voci(), fn (array $voce) => $voce['dal'] === null));
        usort($voci, fn (array $a, array $b) => strcmp($a['nome'], $b['nome']));

        return $voci;
    }

    /** Tipi presenti nel calendario, per i filtri rapidi. @return list<string> */
    public static function tipi(): array
    {
        return array_values(array_unique(array_column(static::voci(), 'tipo')));
    }

    /** @return array<string, list<array<string, mixed>>> regione => manifestazioni in ordine di data («Più regioni» in testa, poi le regioni vicine, poi le altre in ordine alfabetico) */
    public static function perRegione(): array
    {
        $gruppi = [];

        foreach (static::conData() as $voce) {
            $gruppi[$voce['regione']][] = $voce;
        }

        $priorita = fn (string $regione) => match (true) {
            $regione === self::PIU_REGIONI => 0,
            in_array($regione, self::REGIONI_VICINE, true) => 1,
            default => 2,
        };

        uksort($gruppi, fn (string $a, string $b) => [$priorita($a), $a] <=> [$priorita($b), $b]);

        return $gruppi;
    }

    /** @return array<string, list<array<string, mixed>>> «mese anno» => manifestazioni in ordine di data (un evento su più mesi compare nel mese di inizio) */
    public static function perMese(): array
    {
        $gruppi = [];

        foreach (static::conData() as $voce) {
            $gruppi[mb_convert_case($voce['dal']->translatedFormat('F Y'), MB_CASE_TITLE)][] = $voce;
        }

        return $gruppi;
    }

    public static function totale(): int
    {
        return count(static::righe());
    }
}
