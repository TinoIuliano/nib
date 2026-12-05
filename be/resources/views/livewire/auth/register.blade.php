<div>
    <section class="page-intro mb-8">
        <h1>{{ __('Registrati') }}</h1>
        <p>{{ __('Crea il tuo account su :app inserendo email e password. Dopo la registrazione ti invieremo un\'email per verificare il tuo indirizzo; l\'accesso sarà attivo dopo l\'approvazione di un amministratore.', ['app' => config('app.name')]) }}</p>
    </section>

    <div class="form-panel">
    <form wire:submit="register" class="space-y-4">
        <div>
            <label for="email" class="mb-1 block text-sm font-medium">{{ __('Email') }}</label>
            <input id="email" type="email" wire:model="email" autocomplete="email" required class="w-full rounded border border-stone-300 px-3 py-2">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <x-label-info for="password" :label="__('Password')" :info="__('Almeno 10 caratteri, con lettere, numeri e un carattere speciale.')" />
            <x-password-input id="password" model="password" autocomplete="new-password" />
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium">{{ __('Conferma password') }}</label>
            <x-password-input id="password_confirmation" model="password_confirmation" autocomplete="new-password" />
        </div>
        <div>
            <label class="flex items-start gap-2 text-sm">
                <input type="checkbox" wire:model="accept_privacy" class="mt-1" required>
                <span>{!! __('Ho letto l\':privacy e i :termini e acconsento al trattamento dei miei dati personali.', [
                    'privacy' => '<a href="'.route('pages.show', 'privacy').'" target="_blank" rel="noopener" class="underline">'.e(__('informativa sulla privacy')).'</a>',
                    'termini' => '<a href="'.route('pages.show', 'termini-e-condizioni').'" target="_blank" rel="noopener" class="underline">'.e(__('termini e condizioni')).'</a>',
                ]) !!}</span>
            </label>
            @error('accept_privacy') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="button-primary w-full"><x-icona nome="registrati" />{{ __('Registrati') }}</button>
    </form>

    <p class="mt-6 text-sm">{{ __('Hai già un account?') }} <a href="{{ route('login') }}" class="underline">{{ __('Accedi') }}</a></p>
</div>
</div>
