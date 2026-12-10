<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ImageProcessor
{
    public const MAX_SIZE_KB = 10240;

    private const MAX_SIDE = 2000;

    public const MAX_PIXELS = 40_000_000;

    private const QUALITY = 80;

    private const VARIANT_QUALITY = 78;

    /** Larghezze delle varianti usate da srcset nelle card e nelle miniature (240: avatar, marker e miniature). */
    public const VARIANT_WIDTHS = [240, 480, 960];

    private const TYPES = [
        IMAGETYPE_JPEG => 'imagecreatefromjpeg',
        IMAGETYPE_PNG => 'imagecreatefrompng',
        IMAGETYPE_WEBP => 'imagecreatefromwebp',
    ];

    /**
     * Valida il contenuto reale del file, lo ridimensiona e lo salva in WebP:
     * la ricodifica elimina i metadati EXIF e qualunque contenuto non immagine.
     * Restituisce il percorso relativo sul disco pubblico.
     */
    public function store(UploadedFile $file, string $directory, string $disk = 'public'): string
    {
        $path = $file->getRealPath();
        $info = $path ? @getimagesize($path) : false;

        if ($info === false || ! isset(self::TYPES[$info[2]])) {
            throw new InvalidArgumentException('Formato immagine non supportato.');
        }

        if ($info[0] * $info[1] > self::MAX_PIXELS) {
            throw new InvalidArgumentException('Immagine troppo grande.');
        }

        $image = $this->readImage(self::TYPES[$info[2]], $path);

        if (! $image instanceof GdImage) {
            throw new InvalidArgumentException('Immagine non leggibile.');
        }

        if ($info[2] === IMAGETYPE_JPEG) {
            $image = $this->applyOrientation($image, $path);
        }

        $image = $this->resize($image);
        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        $relativePath = trim($directory, '/').'/'.Str::random(40).'.webp';
        Storage::disk($disk)->put($relativePath, $this->encode($image));
        $this->makeVariants($image, $relativePath, $disk);

        return $relativePath;
    }

    /**
     * Legge l'immagine ignorando gli avvisi non bloccanti di libpng (es. profilo iCCP errato),
     * che Laravel altrimenti converte in eccezione; un file davvero corrotto restituisce false.
     */
    private function readImage(string $function, string $path): GdImage|false
    {
        set_error_handler(fn (int $errno, string $errstr): bool => true);

        try {
            return $function($path);
        } finally {
            restore_error_handler();
        }
    }

    /** Elimina l'immagine e le sue varianti ridimensionate. */
    public function delete(string $relativePath, string $disk = 'public'): void
    {
        Storage::disk($disk)->delete([$relativePath, ...array_map(
            fn (int $width) => self::variantPath($relativePath, $width),
            self::VARIANT_WIDTHS,
        )]);
    }

    /**
     * Crea le varianti mancanti di un'immagine già salvata (usato dal comando images:variants);
     * con $force rigenera anche quelle esistenti. Restituisce il numero di varianti create.
     */
    public function generateVariants(string $relativePath, string $disk = 'public', bool $force = false): int
    {
        $image = @imagecreatefromstring(Storage::disk($disk)->get($relativePath));

        if (! $image instanceof GdImage) {
            return 0;
        }

        return $this->makeVariants($image, $relativePath, $disk, $force);
    }

    /** Larghezze delle varianti ancora da creare (solo quelle più strette dell'originale). */
    public static function missingVariantWidths(string $relativePath, string $disk = 'public'): array
    {
        $storage = Storage::disk($disk);
        $width = @getimagesize($storage->path($relativePath))[0] ?? 0;

        return array_values(array_filter(
            self::VARIANT_WIDTHS,
            fn (int $variantWidth) => $width > $variantWidth && ! $storage->exists(self::variantPath($relativePath, $variantWidth)),
        ));
    }

    /** URL della variante della larghezza indicata se esiste, altrimenti dell'originale. */
    public static function variantUrl(string $relativePath, int $width, string $disk = 'public'): string
    {
        $storage = Storage::disk($disk);
        $variant = self::variantPath($relativePath, $width);

        return $storage->url($storage->exists($variant) ? $variant : $relativePath);
    }

    public static function variantPath(string $relativePath, int $width): string
    {
        return preg_replace('/\.webp$/', "-{$width}.webp", $relativePath);
    }

    /** True se il percorso è una variante (es. foto-480.webp) e non un originale. */
    public static function isVariant(string $relativePath): bool
    {
        return (bool) preg_match('/-\d+\.webp$/', $relativePath);
    }

    /**
     * Valore dell'attributo srcset con le varianti esistenti e l'originale.
     * Restituisce null se non ci sono varianti (immagini non ancora elaborate).
     */
    public static function srcset(?string $relativePath, string $disk = 'public'): ?string
    {
        if (! $relativePath || self::isVariant($relativePath) || ! str_ends_with($relativePath, '.webp')) {
            return null;
        }

        $storage = Storage::disk($disk);
        $candidates = [];

        foreach (self::VARIANT_WIDTHS as $width) {
            $variant = self::variantPath($relativePath, $width);

            if ($storage->exists($variant)) {
                $candidates[] = $storage->url($variant).' '.$width.'w';
            }
        }

        $originalWidth = $candidates === [] ? false : @getimagesize($storage->path($relativePath))[0] ?? false;

        if (! $originalWidth) {
            return null;
        }

        $candidates[] = $storage->url($relativePath).' '.$originalWidth.'w';

        return implode(', ', $candidates);
    }

    /** Salva le varianti più strette dell'immagine; quelle che non la rimpiccioliscono si saltano. */
    private function makeVariants(GdImage $image, string $relativePath, string $disk, bool $force = false): int
    {
        $created = 0;

        foreach (self::VARIANT_WIDTHS as $width) {
            $variantPath = self::variantPath($relativePath, $width);

            if (imagesx($image) <= $width || (! $force && Storage::disk($disk)->exists($variantPath))) {
                continue;
            }

            $scaled = imagescale($image, $width);

            if ($scaled instanceof GdImage) {
                imagealphablending($scaled, false);
                imagesavealpha($scaled, true);
                Storage::disk($disk)->put($variantPath, $this->encode($scaled, self::VARIANT_QUALITY));
                $created++;
            }
        }

        return $created;
    }

    private function encode(GdImage $image, int $quality = self::QUALITY): string
    {
        ob_start();
        imagewebp($image, null, $quality);

        return ob_get_clean();
    }

    private function resize(GdImage $image): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $longest = max($width, $height);

        if ($longest <= self::MAX_SIDE) {
            return $image;
        }

        $ratio = self::MAX_SIDE / $longest;

        return imagescale($image, (int) round($width * $ratio), (int) round($height * $ratio));
    }

    // Prima di scartare l'EXIF, applica l'orientamento che conteneva.
    private function applyOrientation(GdImage $image, string $path): GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $orientation = @exif_read_data($path)['Orientation'] ?? 1;

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        return $rotated ?: $image;
    }
}
