@php
    // Stesse voci del menù hamburger (le pagine riservate compaiono solo dopo il login)
    $voci = array_merge(config('menu.main'), \App\Models\Page::menuItems());
    $card = config('menu.cards', []);
@endphp
@if (count($voci) > 0)
    <section class="pagine-box mt-7 sm:mt-11" aria-labelledby="titolo-pagine">
        <h2 id="titolo-pagine" class="mb-4 text-2xl font-semibold">{{ __('Scopri il sito') }}</h2>
        <ul class="pagine-grid">
            @foreach ($voci as $voce)
                @php($dati = $card[$voce['slug'] ?? ''] ?? [])
                <li>
                    <a href="{{ route($voce['route'], $voce['params'] ?? []) }}" class="pagina-card">
                        <span class="pagina-card-icona"><x-icona :nome="$dati['icona'] ?? 'info'" /></span>
                        <span class="pagina-card-testo">
                            <span class="pagina-card-titolo">{{ __($voce['label']) }}</span>
                            @isset($dati['descrizione'])
                                <span class="pagina-card-descrizione">{{ __($dati['descrizione']) }}</span>
                            @endisset
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endif
