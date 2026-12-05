<div class="form-panel">
    <h1 class="mb-6">{{ __('Reimposta la password') }}</h1>

    @auth
        <div class="space-y-4">
            <p>{{ __('Sei collegato come') }} <strong>{{ auth()->user()->email }}</strong>. {{ __('Per reimpostare la password devi prima uscire da questo account.') }}</p>
            <div class="form-actions">
                <button type="button" wire:click="logoutEContinua" class="button-primary"><x-icona nome="esci" />{{ __('Esci e continua') }}</button>
                <a href="{{ url('/') }}" class="button-primary button-secondary"><x-icona nome="annulla" />{{ __('Annulla') }}</a>
            </div>
        </div>
    @else
    <form wire:submit="resetPassword" class="space-y-4">
        <div>
            <label for="email" class="mb-1 block text-sm font-medium">{{ __('Email') }}</label>
            <input id="email" type="email" wire:model="email" autocomplete="email" required class="w-full rounded border border-stone-300 px-3 py-2">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <x-label-info for="password" :label="__('Nuova password')" :info="__('Almeno 10 caratteri, con lettere, numeri e un carattere speciale.')" />
            <x-password-input id="password" model="password" autocomplete="new-password" />
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium">{{ __('Conferma password') }}</label>
            <x-password-input id="password_confirmation" model="password_confirmation" autocomplete="new-password" />
        </div>
        <button type="submit" class="button-primary w-full"><x-icona nome="lucchetto" />{{ __('Reimposta password') }}</button>
    </form>
    @endauth
</div>
