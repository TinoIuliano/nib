@props(['for', 'label', 'info'])

{{-- Etichetta del campo con icona «i» che apre un popup con le indicazioni di compilazione --}}
<div x-data="{ open: false }" x-on:keydown.escape.window="open = false" x-on:click.outside="open = false" class="relative mb-1 flex items-center gap-2">
    <label for="{{ $for }}" class="block text-sm font-medium">{{ $label }}</label>
    <button type="button" x-on:click="open = ! open" x-bind:aria-expanded="open" aria-label="{{ __('Informazioni su :campo', ['campo' => $label]) }}" class="info-icon">i</button>
    <div x-show="open" x-transition.opacity style="display: none" role="note" class="info-popup absolute inset-x-0 top-full z-20 mt-2 flex items-start gap-3 p-4 text-left text-sm font-normal">
        <p class="min-w-0 flex-1 text-left! leading-relaxed">{{ $info }}</p>
        <button type="button" x-on:click="open = false" class="shrink-0 text-lg leading-none" aria-label="{{ __('Chiudi') }}">×</button>
    </div>
</div>
