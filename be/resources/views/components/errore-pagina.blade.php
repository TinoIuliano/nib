@props(['titolo', 'testo', 'descrizione'])

<x-layouts.app :title="$titolo" :description="$descrizione" :noindex="true">
    <section class="page-intro mx-auto mb-8 max-w-2xl text-center">
        <h1>{{ $titolo }}</h1>
        <p>{{ $testo }}</p>
    </section>

    <p class="flex flex-wrap items-center justify-center gap-x-6 gap-3">
        {{ $slot }}
        <a href="{{ route('home') }}" class="underline">{{ __('Torna alla home') }}</a>
    </p>
</x-layouts.app>
