@props(['url', 'title', 'label' => null])

@php($label ??= __('Condividi'))

<button type="button" data-share data-share-url="{{ $url }}" data-share-title="{{ $title }}"
        aria-label="{{ $label }}: {{ $title }}" title="{{ $label }}"
        {{ $attributes->merge(['class' => 'share-button']) }}>
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="h-5 w-5">
        <circle cx="18" cy="5" r="3"/>
        <circle cx="6" cy="12" r="3"/>
        <circle cx="18" cy="19" r="3"/>
        <path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/>
    </svg>
</button>