@props(['voce', 'informazioni'])
@php
    $luogo = $voce['luogo'].($voce['provincia'] ? ' ('.$voce['provincia'].')' : '');

    if (! $voce['dal']) {
        $data = __('Data da definire');
    } elseif ($voce['al']) {
        $data = $voce['dal']->translatedFormat('j F').' – '.$voce['al']->translatedFormat('j F Y');
    } else {
        $data = $voce['dal']->translatedFormat('l j F Y');
    }
@endphp
<li data-cal-item data-tipo="{{ $voce['tipo'] }}" data-search="{{ \Illuminate\Support\Str::of($voce['nome'].' '.$luogo.' '.$voce['regione'].' '.$voce['tipo'].' '.$data)->ascii()->lower() }}" class="content-panel calendar-item">
    <div class="calendar-date">
        @if ($voce['dal'])
            <span class="calendar-day">{{ $voce['dal']->format('d') }}</span>
            <span class="calendar-month">{{ $voce['dal']->translatedFormat('M') }}</span>
        @else
            <span class="calendar-day" aria-hidden="true">?</span>
        @endif
    </div>
    <div class="calendar-body">
        <h3 class="calendar-name">{{ $voce['nome'] }}</h3>
        <p class="calendar-meta">{{ $data }} · {{ $luogo }}</p>
        <p class="calendar-tags">
            <span class="calendar-tag">{{ $voce['tipo'] }}</span>
            @if ($voce['dal'] && ! $voce['confermata'])
                <span class="calendar-tag calendar-tag-warn">{{ __('Data da confermare') }}</span>
            @endif
        </p>
        <p class="calendar-info">{{ $voce['info'] ?: $informazioni }}</p>
        @if ($voce['link'])
            <a href="{{ $voce['link'] }}" target="_blank" rel="noopener noreferrer" class="calendar-link">{{ __('Sito ufficiale / dettagli') }}</a>
        @endif
    </div>
</li>
