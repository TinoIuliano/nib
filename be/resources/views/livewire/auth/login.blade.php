<div>
    <section class="page-intro mb-8">
        <h1>{{ __('Accedi') }}</h1>
        <p>{{ __('Bentornato in :app. Inserisci le tue credenziali per entrare nella tua area personale.', ['app' => config('app.name')]) }}</p>
    </section>

    <div class="form-panel">

    @if (session('status'))
        <p class="mb-4 rounded bg-amber-100 px-3 py-2 text-sm text-amber-900">{{ session('status') }}</p>
    @endif

    <form wire:submit="login" class="space-y-4">
        <div>
            <label for="email" class="mb-1 block text-sm font-medium">{{ __('Email') }}</label>
            <input id="email" type="email" wire:model="email" autocomplete="email" required class="w-full rounded border border-stone-300 px-3 py-2">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-medium">{{ __('Password') }}</label>
            <x-password-input id="password" model="password" autocomplete="current-password" />
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" wire:model="remember"> {{ __('Ricordami') }}
        </label>
        <button type="submit" class="button-primary w-full"><x-icona nome="accedi" />{{ __('Accedi') }}</button>
    </form>

    <p class="mt-6 text-sm">
        <a href="{{ route('password.request') }}" class="underline">{{ __('Password dimenticata?') }}</a>
        · <a href="{{ route('register') }}" class="underline">{{ __('Registrati') }}</a>
    </p>
</div>
</div>
