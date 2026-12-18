<div>
    <h2 class="text-lg font-semibold">{{ __('Commenti') }} ({{ $total }})</h2>

    @if ($roots->isEmpty())
        <p class="text-sm text-stone-600">{{ __('Ancora nessun commento.') }}</p>
    @else
        <ul class="ride-comments">
            @foreach ($roots as $comment)
                @include('livewire.rides.partials.comment')
            @endforeach
        </ul>
    @endif

    <form wire:submit="addComment" class="mt-4 space-y-2">
        <label for="comment-body" class="mb-1 block text-sm font-medium">{{ __('Scrivi un commento') }}</label>
        <textarea id="comment-body" wire:model="body" rows="3" class="w-full rounded border border-stone-300 px-3 py-2"></textarea>
        <x-emoji-picker target="comment-body" />
        @error('body') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        <button type="submit" class="button-primary button-success"><x-icona nome="messaggio" />{{ __('Commenta') }}</button>
        <p class="text-xs text-stone-600">{{ __('Puoi modificare o eliminare il tuo commento entro 5 minuti, se non ha ricevuto risposte.') }}</p>
    </form>
</div>
