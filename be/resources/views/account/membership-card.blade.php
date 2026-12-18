<x-layouts.app :title="__('Tessera Socio')">
    <section class="page-intro">
        <h1>{{ __('Tessera Socio') }}</h1>
        <p>{{ __('Stiamo preparando la tua tessera: arriverà a breve! 🚴') }}</p>
        <p>{{ __('Appena sarà pronta la troverai qui, nella tua area personale. Grazie per la pazienza e buone pedalate!') }}</p>
        <div class="button-grid mt-4">
            <a href="{{ route('account.home') }}" data-indietro class="button-primary"><x-icona nome="indietro" />{{ __('Indietro') }}</a>
        </div>
    </section>
</x-layouts.app>
