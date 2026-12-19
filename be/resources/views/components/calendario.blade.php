@props(['titolo', 'intro', 'calendario', 'nota' => null, 'informazioni'])
@php
    $vista = request('vista') === 'mesi' ? 'mesi' : 'regioni';
    $gruppi = $vista === 'mesi' ? $calendario::perMese() : $calendario::perRegione();
    $daDefinire = $calendario::daDefinire();
    $tipi = $calendario::tipi();
    $totale = collect($gruppi)->flatten(1)->count() + count($daDefinire);
@endphp
<x-layouts.app :title="$titolo">
    <section class="page-intro mb-8">
        <h1>{{ $titolo }}</h1>
        <p>{{ $intro }}</p>
    </section>

    <div data-calendar class="w-full">
        <form role="search" class="calendar-search" onsubmit="return false">
            <label for="cerca-calendario" class="sr-only">{{ __('Cerca per nome, località, regione o tipo') }}</label>
            <input id="cerca-calendario" type="search" data-cal-search autocomplete="off" class="calendar-search-input" placeholder="{{ __('Cerca per nome, località, regione o tipo…') }}">
            <p class="calendar-count" aria-live="polite"><span data-cal-count>{{ $totale }}</span> {{ __('risultati') }}</p>
        </form>

        <div class="calendar-tools">
            <nav class="calendar-view" aria-label="{{ __('Modalità di visualizzazione') }}">
                <a href="{{ url()->current() }}" class="calendar-chip" @if ($vista === 'regioni') aria-current="page" @endif>{{ __('Per regione') }}</a>
                <a href="{{ url()->current() }}?vista=mesi" class="calendar-chip" @if ($vista === 'mesi') aria-current="page" @endif>{{ __('Per mese') }}</a>
            </nav>

            @if (count($tipi) > 1)
                <div class="calendar-filters" role="group" aria-label="{{ __('Filtra per tipo') }}">
                    <button type="button" class="calendar-chip" data-cal-tipo="" aria-pressed="true">{{ __('Tutti') }}</button>
                    @foreach ($tipi as $tipo)
                        <button type="button" class="calendar-chip" data-cal-tipo="{{ $tipo }}" aria-pressed="false">{{ $tipo }}</button>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($nota)
            <p class="content-panel calendar-note">{{ $nota }}</p>
        @endif

        <p data-cal-empty hidden class="content-panel text-center">{{ __('Nessun risultato: prova con un altro nome, una località o una regione.') }}</p>

        @foreach ($gruppi as $titoloGruppo => $voci)
            <section data-cal-region class="calendar-region" aria-labelledby="gruppo-{{ \Illuminate\Support\Str::slug($titoloGruppo) }}">
                <h2 id="gruppo-{{ \Illuminate\Support\Str::slug($titoloGruppo) }}" class="calendar-region-title">
                    {{ $titoloGruppo }}
                    @if ($vista === 'regioni' && in_array($titoloGruppo, $calendario::REGIONI_VICINE, true))
                        <span class="calendar-tag calendar-tag-near">{{ __('Vicino a noi') }}</span>
                    @endif
                </h2>
                <ul class="calendar-list">
                    @foreach ($voci as $voce)
                        <x-calendario-voce :voce="$voce" :informazioni="$informazioni" />
                    @endforeach
                </ul>
            </section>
        @endforeach

        @if (count($daDefinire) > 0)
            <section data-cal-region class="calendar-region" aria-labelledby="gruppo-da-definire">
                <h2 id="gruppo-da-definire" class="calendar-region-title">{{ __('Date da definire') }}</h2>
                <ul class="calendar-list">
                    @foreach ($daDefinire as $voce)
                        <x-calendario-voce :voce="$voce" :informazioni="$informazioni" />
                    @endforeach
                </ul>
            </section>
        @endif

        <section class="calendar-sources">
            <h2 class="text-base font-semibold">{{ __('Fonti') }}</h2>
            <p class="text-sm">{{ __('Dati raccolti da fonti pubbliche; le date possono variare. Verifica sempre sul sito dell\'organizzatore prima di iscriverti.') }}</p>
            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                @foreach ($calendario::fonti() as $nome => $url)
                    <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="underline">{{ $nome }}</a></li>
                @endforeach
            </ul>
        </section>
    </div>
</x-layouts.app>
