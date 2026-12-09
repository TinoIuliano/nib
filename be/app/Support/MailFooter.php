<?php

namespace App\Support;

use App\Models\Page;
use App\Models\SiteSetting;

/** Footer delle mail: stessi link legali, social e copyright del footer del sito. */
class MailFooter
{
    /** Versione HTML (markdown): i social senza link restano come semplice testo. */
    public static function markdown(): string
    {
        $legali = collect(self::legali())->map(fn (array $voce) => '['.$voce['label'].']('.$voce['url'].')')->implode(' · ');
        $social = collect(SiteSetting::socialLinks())->map(function (?string $url, string $rete) {
            $etichetta = SiteSetting::SOCIAL[$rete][1];

            return $url ? '['.$etichetta.']('.$url.')' : $etichetta;
        })->implode(' · ');

        return collect([$legali, self::copyright().'<br>[info@napoliinbike.it](mailto:info@napoliinbike.it)', $social])
            ->filter()->implode("<br>\n");
    }

    /** Versione testo semplice. */
    public static function testo(): string
    {
        $legali = collect(self::legali())->map(fn (array $voce) => $voce['label'].': '.$voce['url'])->implode("\n");
        $social = collect(SiteSetting::socialLinks())->filter()->map(
            fn (string $url, string $rete) => SiteSetting::SOCIAL[$rete][1].': '.$url
        )->implode("\n");

        return collect([$legali, self::copyright()."\ninfo@napoliinbike.it", $social])->filter()->implode("\n\n");
    }

    private static function copyright(): string
    {
        return 'Copyright © '.date('Y').' '.config('app.name').' | '.__('Tutti i diritti riservati.');
    }

    /** @return list<array{label: string, url: string}> */
    private static function legali(): array
    {
        return collect(array_merge(config('menu.legal'), Page::legalItems()))
            ->map(fn (array $voce) => ['label' => __($voce['label']), 'url' => route($voce['route'], $voce['params'] ?? [])])
            ->all();
    }
}
