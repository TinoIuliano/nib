<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="description">Trascina le voci per cambiarne l'ordine nel menù laterale.</x-slot>

        <ul x-sortable x-on:end.stop="$wire.riordina($event.target.sortable.toArray())"
            data-sortable-animation-duration="200" class="space-y-2">
            @foreach ($this->voci() as $chiave => $etichetta)
                <li x-sortable-item="{{ $chiave }}" wire:key="voce-{{ $loop->index }}"
                    class="flex cursor-grab items-center gap-3 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm dark:border-white/10 dark:bg-white/5">
                    <span x-sortable-handle class="cursor-grab">
                        <x-filament::icon icon="heroicon-m-bars-3" class="h-5 w-5 text-gray-400" />
                    </span>
                    {{ $etichetta }}
                </li>
            @endforeach
        </ul>
    </x-filament::section>
</x-filament-panels::page>
