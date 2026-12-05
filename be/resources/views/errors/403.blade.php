<x-errore-pagina :titolo="__('Accesso non consentito')" :testo="__('Non hai i permessi per vedere questa pagina. Se pensi sia un errore, accedi con l\'account corretto.')" :descrizione="__('Non hai i permessi per vedere questa pagina.')">
    @guest
        <a href="{{ route('login') }}" class="button-primary"><x-icona nome="accedi" />{{ __('Accedi') }}</a>
    @endguest
</x-errore-pagina>
