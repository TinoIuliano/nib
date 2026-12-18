<?php

namespace App\Services;

use App\Models\Ride;
use GdImage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

/**
 * Genera l'immagine di anteprima (1200x630) del punto di incontro di un giro,
 * usata nelle condivisioni social. Le tile OpenStreetMap vengono scaricate dal server
 * una sola volta e l'immagine finale resta in cache finché le coordinate non cambiano.
 */
class RideMapPreview
{
    private const WIDTH = 1200;

    private const HEIGHT = 630;

    private const ZOOM = 16;

    private const TILE = 256;

    private const DISK = 'local';

    private const DIRECTORY = 'ride-previews';

    public function path(Ride $ride): ?string
    {
        if ($ride->meeting_lat === null) {
            return null;
        }

        $disk = Storage::disk(self::DISK);
        $path = $this->relativePath($ride);

        if ($disk->exists($path)) {
            return $disk->path($path);
        }

        $jpeg = $this->render($ride->meeting_lat, $ride->meeting_lng);

        if ($jpeg === null) {
            return null;
        }

        $this->delete($ride);
        $disk->put($path, $jpeg);

        return $disk->path($path);
    }

    // Identificativo per invalidare la cache dei social quando cambia il punto di incontro
    public function version(Ride $ride): string
    {
        return $this->hash($ride);
    }

    public function delete(Ride $ride): void
    {
        $disk = Storage::disk(self::DISK);

        foreach ($disk->files(self::DIRECTORY) as $file) {
            if (str_starts_with(basename($file), $ride->id.'-')) {
                $disk->delete($file);
            }
        }
    }

    private function relativePath(Ride $ride): string
    {
        return self::DIRECTORY.'/'.$ride->id.'-'.$this->hash($ride).'.jpg';
    }

    private function hash(Ride $ride): string
    {
        return substr(sha1(sprintf('%.6f,%.6f', $ride->meeting_lat, $ride->meeting_lng)), 0, 10);
    }

    private function render(float $lat, float $lng): ?string
    {
        $n = 2 ** self::ZOOM;
        $centerX = ($lng + 180) / 360 * $n * self::TILE;
        $latRad = deg2rad($lat);
        $centerY = (1 - log(tan($latRad) + 1 / cos($latRad)) / M_PI) / 2 * $n * self::TILE;

        $originX = $centerX - self::WIDTH / 2;
        $originY = $centerY - self::HEIGHT / 2;

        $canvas = imagecreatetruecolor(self::WIDTH, self::HEIGHT);

        for ($tileX = (int) floor($originX / self::TILE); $tileX <= (int) floor(($originX + self::WIDTH) / self::TILE); $tileX++) {
            for ($tileY = (int) floor($originY / self::TILE); $tileY <= (int) floor(($originY + self::HEIGHT) / self::TILE); $tileY++) {
                $tile = $this->fetchTile($tileX % $n, $tileY);

                if ($tile === null) {
                    return null;
                }

                imagecopy($canvas, $tile, (int) round($tileX * self::TILE - $originX), (int) round($tileY * self::TILE - $originY), 0, 0, self::TILE, self::TILE);
            }
        }

        $this->drawPin($canvas, self::WIDTH / 2, self::HEIGHT / 2);
        $this->drawAttribution($canvas);

        ob_start();
        imagejpeg($canvas, null, 82);

        return ob_get_clean() ?: null;
    }

    private function fetchTile(int $x, int $y): ?GdImage
    {
        $response = Http::withUserAgent(config('app.name').' ('.config('app.url').')')
            ->timeout(5)
            ->get(sprintf('https://tile.openstreetmap.org/%d/%d/%d.png', self::ZOOM, $x, $y));

        if (! $response->successful()) {
            return null;
        }

        $tile = @imagecreatefromstring($response->body());

        return $tile instanceof GdImage ? $tile : null;
    }

    // Segnaposto: punta in basso sulle coordinate esatte
    private function drawPin(GdImage $canvas, float $x, float $y): void
    {
        $red = imagecolorallocate($canvas, 220, 38, 38);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        $headY = (int) $y - 52;

        imagefilledpolygon($canvas, [(int) $x - 22, $headY + 10, (int) $x + 22, $headY + 10, (int) $x, (int) $y], $white);
        imagefilledellipse($canvas, (int) $x, $headY, 64, 64, $white);
        imagefilledpolygon($canvas, [(int) $x - 17, $headY + 12, (int) $x + 17, $headY + 12, (int) $x, (int) $y - 6], $red);
        imagefilledellipse($canvas, (int) $x, $headY, 52, 52, $red);
        imagefilledellipse($canvas, (int) $x, $headY, 20, 20, $white);
    }

    private function drawAttribution(GdImage $canvas): void
    {
        $text = '(c) OpenStreetMap contributors';
        $width = imagefontwidth(3) * strlen($text) + 16;
        $background = imagecolorallocatealpha($canvas, 255, 255, 255, 30);

        imagefilledrectangle($canvas, self::WIDTH - $width, self::HEIGHT - 24, self::WIDTH, self::HEIGHT, $background);
        imagestring($canvas, 3, self::WIDTH - $width + 8, self::HEIGHT - 20, $text, imagecolorallocate($canvas, 40, 40, 40));
    }
}
