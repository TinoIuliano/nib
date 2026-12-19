<x-layouts.app :title="__('Grandi Giri')">
    <section class="page-intro mb-8">
        <h1>{{ __('Grandi Giri') }}</h1>
        <p>{{ __('Giro d\'Italia, Tour de France e Vuelta a España: scegli la corsa e, per ogni anno, trovi date, tappe e curiosità del percorso.') }}</p>
    </section>

    <div class="giri-lista">
        @foreach ($giri as $slug => $giro)
            @php($n = count($giro['edizioni']))
            <a href="{{ route('grandi-giri.giro', $slug) }}" class="giro-banner giro-{{ $slug }}">
                <span class="giro-logo" aria-hidden="true">
                    <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                        <circle cx="32" cy="32" r="26"/>
                        <circle cx="32" cy="32" r="5" fill="currentColor"/>
                        <path d="M32 6v21M32 37v21M6 32h21M37 32h21M14 14l14 14M36 36l14 14M50 14L36 28M28 36L14 50"/>
                    </svg>
                    <span class="giro-sigla">{{ $slug === 'giro-d-italia' ? 'GIRO' : ($slug === 'tour-de-france' ? 'TOUR' : 'VUELTA') }}</span>
                </span>
                <span class="giro-testo">
                    <span class="giro-nome">{{ $giro['nome'] }}</span>
                    <span class="giro-desc">{{ __($giro['descrizione']) }}</span>
                    <span class="giro-stato">{{ $n > 0 ? trans_choice(':count edizione disponibile|:count edizioni disponibili', $n) : __('Prossimamente') }}</span>
                </span>
                <span class="giro-freccia" aria-hidden="true"><x-icona nome="avanti" /></span>
            </a>
        @endforeach
    </div>
</x-layouts.app>
