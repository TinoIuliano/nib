<x-filament-panels::page>
    <x-filament::section icon="heroicon-o-information-circle">
        <x-slot name="heading">Come funziona</x-slot>
        Il contenitore Google Tag Manager viene caricato su tutte le pagine pubbliche <strong>solo dopo che il visitatore ha accettato</strong>
        i cookie di misurazione dal banner. Chi rifiuta, o non ha ancora scelto, non invia nessun dato a Google.
        Il testo della cookie policy è già predisposto: se attivi il tracciamento per la prima volta, consegna l'aggiornamento al prossimo rilascio.
    </x-filament::section>

    <form wire:submit="salva" class="space-y-6">
        {{ $this->form }}

        <div style="margin-top: 1.5rem">
            <x-filament::actions :actions="$this->getFormActions()" />
        </div>
    </form>
</x-filament-panels::page>
