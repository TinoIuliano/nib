<x-layouts.app
    :title="$ride->name"
    :description="__('Napoli in Bike: :nome del :data. Accedi per vedere i dettagli del giro.', ['nome' => $ride->name, 'data' => $ride->starts_at->translatedFormat('j F Y')])"
    :ogImage="$imageUrl"
    :noindex="true">
    <x-slot:head>
        <meta http-equiv="refresh" content="0;url={{ route('login') }}">
    </x-slot:head>

    <section class="page-intro mb-8">
        <h1>{{ $ride->name }}</h1>
        <p><a href="{{ route('login') }}">{{ __('Accedi per vedere i dettagli del giro') }}</a></p>
    </section>
</x-layouts.app>
