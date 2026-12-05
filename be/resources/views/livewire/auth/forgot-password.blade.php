<div class="form-panel">
    <h1 class="mb-6">{{ __('Password dimenticata') }}</h1>

    @if ($status)
        <p class="mb-4 rounded bg-green-100 px-3 py-2 text-sm text-green-900">{{ $status }}</p>
    @endif

    <form wire:submit="sendLink" class="space-y-4">
        <div>
            <label for="email" class="mb-1 block text-sm font-medium">{{ __('Email') }}</label>
            <input id="email" type="email" wire:model="email" autocomplete="email" required class="w-full rounded border border-stone-300 px-3 py-2">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="button-primary w-full"><x-icona nome="busta" />{{ __('Invia il link') }}</button>
    </form>

    <p class="mt-6 text-sm"><a href="{{ route('login') }}" class="underline">{{ __("Torna all'accesso") }}</a></p>
</div>
