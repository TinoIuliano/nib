<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use App\Models\NewsFeed;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/**
 * Ultime notizie dai feed RSS del ciclismo, unite e ordinate per data. Il risultato resta in cache:
 * le date sono salvate come timestamp (la cache non deve contenere oggetti); se un feed non risponde viene semplicemente ignorato e la pagina non ne risente.
 */
class CyclingNews
{
    public const MAX_ITEMS = 10;

    private const CACHE_KEY = 'cycling-news';

    private const CACHE_SECONDS = 1800;

    private const EMPTY_CACHE_SECONDS = 300;

    private const PER_FEED = 10;

    /** @return array<string, string> nome della fonte => indirizzo del feed, dai feed attivi configurati in amministrazione */
    public static function feeds(): array
    {
        try {
            return NewsFeed::where('is_active', true)->orderBy('position')->orderBy('id')->pluck('url', 'name')->all();
        } catch (Throwable) {
            return [];
        }
    }

    /** @return list<array{title: string, url: string, source: string, date: int|null}> */
    public static function latest(): array
    {
        $cached = Cache::get(self::CACHE_KEY);

        if (is_array($cached)) {
            return $cached;
        }

        $items = self::fetch();
        Cache::put(self::CACHE_KEY, $items, $items === [] ? self::EMPTY_CACHE_SECONDS : self::CACHE_SECONDS);

        return $items;
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** @return list<array{title: string, url: string, source: string, date: int|null}> */
    private static function fetch(): array
    {
        $items = [];
        $feeds = self::feeds();

        if ($feeds === []) {
            return [];
        }

        try {
            $responses = Http::pool(fn ($pool) => collect($feeds)->map(
                fn (string $url, string $source) => $pool->as($source)->timeout(6)->withUserAgent('NapoliInBike/1.0')->get($url)
            )->values()->all());
        } catch (Throwable $e) {
            report($e);

            return [];
        }

        foreach ($responses as $source => $response) {
            if (! $response instanceof Response || ! $response->successful()) {
                continue;
            }

            $items = [...$items, ...self::parse((string) $source, $response->body())];
        }

        usort($items, fn (array $a, array $b) => ($b['date'] ?? 0) <=> ($a['date'] ?? 0));

        return array_slice($items, 0, self::MAX_ITEMS);
    }

    /** @return list<array{title: string, url: string, source: string, date: int|null}> */
    public static function parse(string $source, string $xml): array
    {
        $previous = libxml_use_internal_errors(true);
        $feed = simplexml_load_string($xml, \SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);
        libxml_use_internal_errors($previous);

        if ($feed === false) {
            return [];
        }

        // RSS 2.0 (channel/item) oppure Atom (entry)
        $entries = isset($feed->channel->item) ? $feed->channel->item : ($feed->entry ?? []);
        $items = [];

        foreach ($entries as $item) {
            if (count($items) >= self::PER_FEED) {
                break;
            }

            $title = trim(html_entity_decode(strip_tags((string) $item->title), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $url = trim((string) ($item->link['href'] ?? $item->link));

            if ($title === '' || ! Str::startsWith($url, ['https://', 'http://'])) {
                continue;
            }

            try {
                $date = ($raw = trim((string) ($item->pubDate ?? $item->published ?? $item->updated))) !== '' ? CarbonImmutable::parse($raw)->getTimestamp() : null;
            } catch (Throwable) {
                $date = null;
            }

            $items[] = ['title' => Str::limit($title, 160), 'url' => $url, 'source' => $source, 'date' => $date];
        }

        return $items;
    }
}
