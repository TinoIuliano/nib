<x-layouts.app :title="__('Storico giri')">
    <section class="page-intro mb-8">
        <h1>{{ __('Storico giri') }}</h1>
        <p>{{ __('I giri già conclusi, con chi ha partecipato. Non possono più essere modificati o eliminati.') }}</p>
    </section>

    <livewire:rides.ride-list :history="true" />

    <div class="mt-6"><a href="{{ route('home') }}" data-indietro class="button-primary"><x-icona nome="indietro" />{{ __('Indietro') }}</a></div>
</x-layouts.app>
