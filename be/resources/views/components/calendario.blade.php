@props(['titolo', 'intro', 'regioni', 'fonti', 'nota' => null, 'informazioni'])
<x-layouts.app :title="$titolo">
    <section class="page-intro mb-8">
        <h1>{{ $titolo }}</h1>
        <p>{{ $intro }}</p>
    </section>

    <div data-calendar class="w-full">
        <form role="search" class="calendar-search" onsubmit="return false">
            <label for="cerca-calendario" class="sr-only">{{ __('Cerca per nome, località, regione o tipo') }}</label>
            <input id="cerca-calendario" type="search" data-cal-search autocomplete="off" class="calendar-search-input" placeholder="{{ __('Cerca per nome, località, regione o tipo…') }}">
            <p class="calendar-count" aria-live="polite"><span data-cal-count>{{ collect($regioni)->flatten(1)->count() }}</span> {{ __('risultati') }}</p>
        </form>

        @if ($nota)
            <p class="content-panel calendar-note">{{ $nota }}</p>
        @endif

        <p data-cal-empty hidden class="content-panel text-center">{{ __('Nessun risultato: prova con un altro nome, una località o una regione.') }}</p>

        @foreach ($regioni as $regione => $voci)
            <section data-cal-region class="calendar-region" aria-labelledby="regione-{{ \Illuminate\Support\Str::slug($regione) }}">
                <h2 id="regione-{{ \Illuminate\Support\Str::slug($regione) }}" class="calendar-region-title">{{ $regione }}</h2>
                <ul class="calendar-list">
                    @foreach ($voci as $voce)
                        @php
                            $data = $voce['al']
                                ? $voce['dal']->translatedFormat('j F').' – '.$voce['al']->translatedFormat('j F Y')
                                : $voce['dal']->translatedFormat('l j F Y');
                            $luogo = $voce['luogo'].($voce['provincia'] ? ' ('.$voce['provincia'].')' : '');
                        @endphp
                        <li data-cal-item data-search="{{ \Illuminate\Support\Str::of($voce['nome'].' '.$luogo.' '.$voce['regione'].' '.$voce['tipo'].' '.$data)->ascii()->lower() }}" class="content-panel calendar-item">
                            <div class="calendar-date">
                                <span class="calendar-day">{{ $voce['dal']->format('d') }}</span>
                                <span class="calendar-month">{{ $voce['dal']->translatedFormat('M') }}</span>
                            </div>
                            <div class="calendar-body">
                                <h3 class="calendar-name">{{ $voce['nome'] }}</h3>
                                <p class="calendar-meta">{{ $data }} · {{ $luogo }}</p>
                                <p class="calendar-tags">
                                    <span class="calendar-tag">{{ $voce['tipo'] }}</span>
                                    @unless ($voce['confermata'])
                                        <span class="calendar-tag calendar-tag-warn">{{ __('Data da confermare') }}</span>
                                    @endunless
                                </p>
                                <p class="calendar-info">{{ $voce['info'] ?: $informazioni }}</p>
                                @if ($voce['link'])
                                    <a href="{{ $voce['link'] }}" target="_blank" rel="noopener noreferrer" class="calendar-link">{{ __('Sito ufficiale / dettagli') }}</a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach

        <section class="calendar-sources">
            <h2 class="text-base font-semibold">{{ __('Fonti') }}</h2>
            <p class="text-sm">{{ __('Dati raccolti da fonti pubbliche; le date possono variare. Verifica sempre sul sito dell\'organizzatore prima di iscriverti.') }}</p>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                @foreach ($fonti as $nome => $url)
                    <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="underline">{{ $nome }}</a></li>
                @endforeach
            </ul>
        </section>
    </div>
</x-layouts.app>
