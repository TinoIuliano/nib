<x-layouts.app :title="__('Sponsor')">
    <section class="page-intro mb-8">
        <h1>{{ __('Sponsor') }}</h1>
        <p>{{ __('Grazie a chi sostiene Napoli in Bike: clicca su un logo per visitare il sito dello sponsor.') }}</p>
    </section>

    @php($sponsors = \App\Models\Sponsor::visible()->get())
    @if ($sponsors->isNotEmpty())
        <div class="content-panel sponsor-panel">
            <x-sponsor-logos :sponsors="$sponsors" />
        </div>
    @else
        <p class="content-panel text-center">{{ __('Nessuno sponsor al momento.') }}</p>
    @endif

    <p class="content-panel mt-6 text-center">
        {{ __('Vuoi sostenere Napoli in Bike e far comparire qui il tuo logo?') }}
        <a href="{{ route('contact.show', ['oggetto' => 'sponsor']) }}" class="underline font-semibold">{{ __('Contattaci') }}</a>
    </p>
</x-layouts.app>
