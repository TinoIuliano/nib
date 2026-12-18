<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Legge una traccia GPX e ne ricava i punti (semplificati), la distanza e il dislivello positivo.
 * Il file è fornito dall'utente: si rifiutano DOCTYPE/entità e si ignorano le risorse esterne.
 */
class GpxParser
{
    public const MAX_POINTS = 1500;

    private const MAX_SOURCE_POINTS = 200000;

    /** @return array{points: list<array{0: float, 1: float}>, distance_m: int, ascent_m: ?int} */
    public function parse(string $content): array
    {
        if (preg_match('/<!(DOCTYPE|ENTITY)/i', $content)) {
            throw new InvalidArgumentException(__('Il file GPX non è valido.'));
        }

        $previous = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($content, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if ($xml === false || strtolower($xml->getName()) !== 'gpx') {
            throw new InvalidArgumentException(__('Il file GPX non è valido.'));
        }

        $nodes = $xml->xpath('//*[local-name()="trkpt"]') ?: $xml->xpath('//*[local-name()="rtept"]') ?: [];

        if (count($nodes) < 2) {
            throw new InvalidArgumentException(__('Il file GPX non contiene una traccia con almeno due punti.'));
        }

        if (count($nodes) > self::MAX_SOURCE_POINTS) {
            throw new InvalidArgumentException(__('La traccia GPX è troppo lunga.'));
        }

        $points = [];
        $distance = 0.0;
        $ascent = 0.0;
        $hasElevation = false;
        $reference = null;
        $previousPoint = null;

        foreach ($nodes as $node) {
            $lat = (float) $node['lat'];
            $lng = (float) $node['lon'];

            if (! isset($node['lat'], $node['lon']) || abs($lat) > 90 || abs($lng) > 180) {
                throw new InvalidArgumentException(__('Il file GPX contiene coordinate non valide.'));
            }

            if ($previousPoint) {
                $distance += $this->haversine($previousPoint[0], $previousPoint[1], $lat, $lng);
            }
            $previousPoint = [$lat, $lng];
            $points[] = [$lat, $lng];

            $elevation = $node->xpath('*[local-name()="ele"]');
            if ($elevation && is_numeric((string) $elevation[0])) {
                $hasElevation = true;
                $height = (float) $elevation[0];
                $reference ??= $height;
                // Soglia di 3 m per non contare il rumore del GPS come dislivello
                if ($height - $reference >= 3) {
                    $ascent += $height - $reference;
                    $reference = $height;
                } elseif ($reference - $height >= 3) {
                    $reference = $height;
                }
            }
        }

        return [
            'points' => $this->reduce($points),
            'distance_m' => (int) round($distance),
            'ascent_m' => $hasElevation ? (int) round($ascent) : null,
        ];
    }

    /** Riduce il numero di punti campionando in modo uniforme, mantenendo primo e ultimo. */
    private function reduce(array $points): array
    {
        $total = count($points);
        $step = max(1, (int) ceil($total / self::MAX_POINTS));
        $reduced = [];

        for ($i = 0; $i < $total; $i += $step) {
            $reduced[] = [round($points[$i][0], 5), round($points[$i][1], 5)];
        }

        $last = $points[$total - 1];
        if (($total - 1) % $step !== 0) {
            $reduced[] = [round($last[0], 5), round($last[1], 5)];
        }

        return $reduced;
    }

    private function haversine(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 6371000 * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
