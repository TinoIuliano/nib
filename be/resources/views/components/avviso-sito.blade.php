@php($avviso = \App\Support\SiteNotice::current())
@if ($avviso)
    <div class="mx-auto w-full max-w-6xl px-4 pt-3 sm:px-6">
        <div class="special-notice special-notice-{{ $avviso['type'] }} {{ $avviso['blink'] ? 'is-blink' : '' }}" role="{{ $avviso['type'] === 'urgent' ? 'alert' : 'status' }}">
            <svg class="special-notice-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                @if ($avviso['type'] === 'info')
                    <circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/>
                @else
                    <path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/>
                @endif
            </svg>
            <div class="min-w-0">
                @if ($avviso['title'])
                    <strong class="block">{{ $avviso['title'] }}</strong>
                @endif
                {!! nl2br(e($avviso['text'])) !!}
            </div>
        </div>
    </div>
@endif
