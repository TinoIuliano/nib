<x-layouts.app :title="__('Area Personale')">
    <section class="page-intro">
        <h1>{{ __('Area Personale') }}</h1>
        <p>{{ __('Benvenuto, :nome! Da qui potrai gestire il tuo account.', ['nome' => auth()->user()->name]) }}</p>
        <div class="button-grid mt-4">
            <a href="{{ route('profile.edit') }}" data-tour="btn-profilo" class="button-primary"><x-icona nome="persona" />{{ __('Modifica profilo') }}</a>
            <a href="{{ route('account.membership-card') }}" data-tour="btn-tessera" class="button-primary"><x-icona nome="bozza" />{{ __('Tessera Socio') }}</a>
            <a href="{{ route('account.gpx-tracks') }}" data-tour="btn-tracce-gpx" class="button-primary"><x-icona nome="calendario" />{{ __('Le tue tracce GPX') }}</a>
            @if (\App\Models\SiteSetting::dataExportEnabled())
                <a href="{{ route('account.data-export') }}" data-tour="btn-scarica-dati" class="button-primary"><x-icona nome="scarica" />{{ __('Scarica i miei dati') }}</a>
            @endif
            <a href="{{ route('home') }}" data-indietro data-tour="btn-indietro" class="button-primary"><x-icona nome="indietro" />{{ __('Indietro') }}</a>
        </div>
    </section>

    <x-news-ciclismo />
</x-layouts.app>
