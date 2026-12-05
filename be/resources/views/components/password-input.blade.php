@props(['id', 'model', 'autocomplete' => 'current-password'])

<div class="relative" x-data="{ visible: false }">
    <input id="{{ $id }}" :type="visible ? 'text' : 'password'" type="password" wire:model="{{ $model }}" autocomplete="{{ $autocomplete }}" required class="w-full rounded border border-stone-300 py-2 pl-3 pr-11">
    <button type="button" x-on:click="visible = ! visible" :aria-pressed="visible.toString()" :aria-label="visible ? '{{ __('Nascondi password') }}' : '{{ __('Mostra password') }}'" aria-label="{{ __('Mostra password') }}" class="absolute inset-y-0 right-0 flex w-10 items-center justify-center text-stone-500 hover:text-stone-800">
        <svg x-show="! visible" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.04 12.32a1 1 0 0 1 0-.64C3.42 7.51 7.36 4.5 12 4.5s8.58 3.01 9.96 7.18a1 1 0 0 1 0 .64C20.58 16.49 16.64 19.5 12 19.5s-8.58-3.01-9.96-7.18Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
        <svg x-show="visible" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.22A10.48 10.48 0 0 0 2.04 12c1.38 4.17 5.32 7.18 9.96 7.18 1.99 0 3.84-.55 5.42-1.51M6.23 6.23A10.45 10.45 0 0 1 12 4.82c4.64 0 8.58 3.01 9.96 7.18a10.5 10.5 0 0 1-4.29 5.36M6.23 6.23 3 3m3.23 3.23 3.65 3.65m7.89 7.89L21 21m-3.23-3.23-3.65-3.65m0 0a3 3 0 1 0-4.24-4.24m4.24 4.24L9.88 9.88"/></svg>
    </button>
</div>
