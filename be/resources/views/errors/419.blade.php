<x-errore-pagina :titolo="__('Sessione scaduta')" :testo="__('Sei rimasto inattivo troppo a lungo e la pagina non è più valida. Torna indietro, ricarica la pagina e riprova.')" :descrizione="__('La sessione è scaduta: ricarica la pagina e riprova.')">
    <a href="{{ url()->previous() }}" class="button-primary"><x-icona nome="indietro" />{{ __('Torna indietro') }}</a>
</x-errore-pagina>
