<x-filament-panels::page>
    <x-filament::section icon="heroicon-o-information-circle">
        <x-slot name="heading">Come funziona</x-slot>
        Le icone di Facebook, Instagram e TikTok compaiono sempre nel footer del sito e nelle mail.
        Se un link è vuoto l'icona resta visibile ma non è cliccabile; con il link impostato apre il profilo in una nuova scheda.
    </x-filament::section>

    <form wire:submit="salva" class="space-y-6">
        {{ $this->form }}

        <div style="margin-top: 1.5rem">
            <x-filament::actions :actions="$this->getFormActions()" />
        </div>
    </form>
</x-filament-panels::page>
