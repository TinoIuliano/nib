<x-filament-panels::page>
    @if ($this->attiva())
        <x-filament::section icon="heroicon-o-exclamation-triangle" icon-color="danger">
            <x-slot name="heading">Manutenzione ATTIVA</x-slot>
            Il sito è visibile solo agli amministratori. Visitatori e soci vedono la pagina di manutenzione.
            @if ($this->messaggio())
                <p class="mt-2"><strong>Messaggio mostrato:</strong> {{ $this->messaggio() }}</p>
            @endif
            @if ($this->ritorno())
                <p class="mt-2"><strong>Ritorno previsto mostrato:</strong> {{ $this->ritorno() }}</p>
            @endif
        </x-filament::section>
    @else
        <x-filament::section icon="heroicon-o-check-circle" icon-color="success">
            <x-slot name="heading">Sito online</x-slot>
            La modalità manutenzione non è attiva. Attivala prima di iniziare le operazioni di rilascio.
        </x-filament::section>
    @endif
</x-filament-panels::page>
