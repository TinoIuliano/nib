<x-layouts.app :title="__('Area Personale')">
    <section class="page-intro">
        <h1>{{ __('Area Personale') }}</h1>
        <p>{{ __('Benvenuto, :nome! Da qui potrai gestire il tuo account.', ['nome' => auth()->user()->name]) }}</p>
        <div class="button-grid mt-4">
            <a href="{{ route('rides.create') }}" data-tour="btn-crea-giro" class="button-primary button-success"><x-icona nome="registrati" />{{ __('Crea Giro') }}</a>
            <a href="{{ route('profile.edit') }}" data-tour="btn-profilo" class="button-primary"><x-icona nome="persona" />{{ __('Modifica profilo') }}</a>
            <a href="{{ route('home') }}#titolo-giri" data-tour="btn-vedi-giri" class="button-primary">{{ __('Vedi Giri') }}</a>
            @if (\App\Models\SiteSetting::dataExportEnabled())
                <a href="{{ route('account.data-export') }}" class="button-primary">{{ __('Scarica i miei dati') }}</a>
            @endif
        </div>
    </section>

    <x-news-ciclismo />
</x-layouts.app>
