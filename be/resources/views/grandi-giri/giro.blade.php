<x-layouts.app :title="$giro['nome']">
    <div class="giro-{{ $slug }} giro-pagina">
    <x-giro-hero :slug="$slug" :titolo="$giro['nome']" :sottotitolo="__($giro['descrizione'])" class="mb-6" />

    <p class="mb-6"><a href="{{ route('grandi-giri.index') }}" class="calendar-link">{{ __('← Tutti i Grandi Giri') }}</a></p>

    @if (count($giro['edizioni']) === 0)
        <div class="content-panel">
            <p class="text-center text-lg">{{ __('Le edizioni di questo Grande Giro arriveranno a breve.') }}</p>
        </div>
    @else
        <h2 class="mb-4 text-2xl font-semibold">{{ __('Edizioni') }}</h2>
        <div class="giri-lista">
            @foreach (collect($giro['edizioni'])->sortKeysDesc() as $anno => $edizione)
                <a href="{{ route('grandi-giri.edizione', [$slug, $anno]) }}" class="giro-banner giro-{{ $slug }}">
                    <span class="giro-anno">{{ $anno }}</span>
                    <span class="giro-testo">
                        <span class="giro-nome">{{ $edizione['numero'] }}ª {{ __('edizione') }}</span>
                        <span class="giro-desc">{{ \Carbon\CarbonImmutable::parse($edizione['dal'])->translatedFormat('j F') }} – {{ \Carbon\CarbonImmutable::parse($edizione['al'])->translatedFormat('j F Y') }}</span>
                        <span class="giro-desc">{{ $edizione['partenza'] }} → {{ $edizione['arrivo'] }}</span>
                    </span>
                    <span class="giro-freccia" aria-hidden="true"><x-icona nome="avanti" /></span>
                </a>
            @endforeach
        </div>
    @endif

    <p class="calendar-sources"><a href="{{ $giro['sito'] }}" target="_blank" rel="noopener noreferrer" class="underline">{{ __('Sito ufficiale') }}</a></p>
    </div>
</x-layouts.app>
