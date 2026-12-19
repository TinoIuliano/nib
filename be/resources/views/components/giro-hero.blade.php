@props(['slug', 'titolo', 'sottotitolo' => null])
<section {{ $attributes->class(['giro-banner', 'giro-hero', 'giro-'.$slug]) }}>
    <span class="giro-logo" aria-hidden="true">
        <svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
            <circle cx="32" cy="32" r="26"/>
            <circle cx="32" cy="32" r="5" fill="currentColor"/>
            <path d="M32 6v21M32 37v21M6 32h21M37 32h21M14 14l14 14M36 36l14 14M50 14L36 28M28 36L14 50"/>
        </svg>
        <span class="giro-sigla">{{ $slug === 'giro-d-italia' ? 'GIRO' : ($slug === 'tour-de-france' ? 'TOUR' : 'VUELTA') }}</span>
    </span>
    <div class="giro-testo">
        <h1 class="giro-nome">{{ $titolo }}</h1>
        @if ($sottotitolo)
            <p class="giro-desc">{{ $sottotitolo }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
