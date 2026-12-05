<x-errore-pagina :titolo="__('Accedi per continuare')" :testo="__('Questa pagina è riservata agli utenti registrati. Accedi per proseguire.')" :descrizione="__('Questa pagina è riservata agli utenti registrati.')">
    <a href="{{ route('login') }}" class="button-primary"><x-icona nome="accedi" />{{ __('Accedi') }}</a>
</x-errore-pagina>
