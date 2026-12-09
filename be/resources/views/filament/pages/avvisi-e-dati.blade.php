<x-filament-panels::page>
    <form wire:submit="salva" class="space-y-6">
        {{ $this->form }}

        <div style="margin-top: 1.5rem">
            <x-filament::actions :actions="$this->getFormActions()" />
        </div>
    </form>

    <div style="margin-top: 2rem">
        {{ $this->table }}
    </div>
</x-filament-panels::page>
