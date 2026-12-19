@php
    $dal = \Carbon\CarbonImmutable::parse($edizione['dal']);
    $al = \Carbon\CarbonImmutable::parse($edizione['al']);
    $nTappe = collect($edizione['tappe'])->whereNotNull(0)->count();
    $evidenza = $edizione['evidenza'] ?? null;
@endphp
<x-layouts.app :title="$giro['nome'].' '.$anno">
    <div class="giro-{{ $slug }} giro-pagina">
    <x-giro-hero :slug="$slug" :titolo="$giro['nome'].' '.$anno" class="mb-6">
        <span class="giro-desc">{{ $edizione['numero'] }}ª {{ __('edizione') }} · {{ $dal->translatedFormat('j F') }} – {{ $al->translatedFormat('j F Y') }}</span>
    </x-giro-hero>

    <p class="mb-6"><a href="{{ route('grandi-giri.giro', $slug) }}" class="calendar-link">{{ __('← Tutte le edizioni del :giro', ['giro' => $giro['nome']]) }}</a></p>

    <dl class="giro-dati">
        <div><dt>{{ __('Partenza') }}</dt><dd>{{ $edizione['partenza'] }}</dd></div>
        <div><dt>{{ __('Arrivo') }}</dt><dd>{{ $edizione['arrivo'] }}</dd></div>
        <div><dt>{{ __('Tappe') }}</dt><dd>{{ $nTappe }}</dd></div>
        <div><dt>{{ __('Distanza totale') }}</dt><dd>{{ $edizione['km'] }} km</dd></div>
        <div><dt>{{ __('Dislivello totale') }}</dt><dd>{{ $edizione['dislivello'] }} m</dd></div>
    </dl>
    <div class="content-panel mt-6">
        <p>{{ $edizione['sintesi'] }}</p>
    </div>

    @if ($evidenza)
        <div class="content-panel giro-evidenza mt-6">
            <h2 class="text-xl font-semibold">{{ __($evidenza['titolo']) }}</h2>
            <p>{{ $evidenza['testo'] }}</p>
        </div>
    @endif

    <h2 class="mb-4 mt-8 text-2xl font-semibold">{{ __('Le tappe') }}</h2>
    <ul class="calendar-list">
        @foreach ($edizione['tappe'] as [$numero, $data, $partenza, $arrivo, $km, $tipo, $difficolta, $nota])
            @php($giorno = \Carbon\CarbonImmutable::parse($data))
            <li class="content-panel calendar-item @if ($numero === null) giro-riposo @endif @if ($evidenza && $numero === $evidenza['tappa']) giro-tappa-evidenza @endif">
                <div class="calendar-date">
                    <span class="calendar-day">{{ $giorno->format('d') }}</span>
                    <span class="calendar-month">{{ $giorno->translatedFormat('M') }}</span>
                </div>
                <div class="calendar-body">
                    @if ($numero === null)
                        <h3 class="calendar-name">{{ __('Giorno di riposo') }}</h3>
                        <p class="calendar-meta">{{ $giorno->translatedFormat('l j F Y') }}</p>
                    @else
                        <h3 class="calendar-name">{{ $numero }}ª {{ __('tappa') }}: {{ $partenza }} – {{ $arrivo }}</h3>
                        <p class="calendar-meta">{{ $giorno->translatedFormat('l j F Y') }} · {{ number_format($km, $km == (int) $km ? 0 : 1, ',', '.') }} km</p>
                        <p class="calendar-tags">
                            <span class="calendar-tag">{{ __($tipo) }}</span>
                            @if (isset($edizione['dislivelli'][$numero]))
                                <span class="calendar-tag" title="{{ __('Dislivello positivo') }}">{{ __('Dislivello') }} {{ number_format($edizione['dislivelli'][$numero], 0, ',', '.') }} m</span>
                            @endif
                            @if ($difficolta)
                                <span class="calendar-tag" title="{{ __('Difficoltà') }}">{{ __('Difficoltà') }} {{ $difficolta }}/5</span>
                            @endif
                            @if ($evidenza && $numero === $evidenza['tappa'])
                                <span class="calendar-tag calendar-tag-near">{{ __('Arriva a Napoli') }}</span>
                            @endif
                        </p>
                        @if ($nota)
                            <p class="calendar-info">{{ $nota }}</p>
                        @endif
                    @endif
                </div>
            </li>
        @endforeach
    </ul>

    <section class="calendar-sources">
        <h2 class="text-base font-semibold">{{ __('Fonti') }}</h2>
        <p class="text-sm">{{ __('Dati raccolti da fonti pubbliche; il percorso può subire variazioni. Per le informazioni definitive consulta il sito ufficiale.') }}</p>
        <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
            <li><a href="{{ $edizione['link'] }}" target="_blank" rel="noopener noreferrer" class="underline">{{ __('Sito ufficiale, il percorso') }}</a></li>
            @foreach ($edizione['fonti'] as $nome => $url)
                <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="underline">{{ $nome }}</a></li>
            @endforeach
        </ul>
    </section>
    </div>
</x-layouts.app>
