@props(['chip' => false])

{{-- Icone dei social (footer e riquadro della home): senza link impostato restano visibili ma non cliccabili --}}
<div {{ $attributes->merge(['class' => 'flex items-center justify-center gap-2']) }}>
    @foreach (\App\Models\SiteSetting::socialLinks() as $network => $url)
        @php
            $label = \App\Models\SiteSetting::SOCIAL[$network][1];
            $classeVoce = $chip ? 'social-chip' : 'rounded-full border border-stone-300 p-2 text-stone-600 hover:text-ink';
            $classeVuoto = $chip ? 'social-chip' : 'rounded-full border border-stone-300 p-2 text-stone-400';
            $classeIcona = $chip ? 'social-chip-icon' : 'h-5 w-5';
        @endphp
        @if ($url)
            <a href="{{ $url }}" rel="noopener noreferrer" target="_blank" aria-label="{{ $label }} - {{ config('app.name') }}" title="{{ $label }}" class="{{ $classeVoce }}">
                <x-social-icon :network="$network" :class="$classeIcona" />
            </a>
        @else
            <span class="{{ $classeVuoto }} opacity-60" title="{{ $label }}" data-social-vuoto>
                <x-social-icon :network="$network" :class="$classeIcona" />
                <span class="sr-only">{{ $label }}</span>
            </span>
        @endif
    @endforeach
</div>
