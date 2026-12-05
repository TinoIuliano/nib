<x-layouts.app :title="__('Verifica email')">
    <div class="form-panel space-y-4">
        <h1>{{ __('Verifica il tuo indirizzo email') }}</h1>
        <p>{{ __('Ti abbiamo inviato un link di verifica. Dopo la verifica potrai accedere alla tua area personale.') }}</p>

        @if (session('status') === 'verification-link-sent')
            <p class="rounded bg-green-100 px-3 py-2 text-sm text-green-900">{{ __('Nuovo link di verifica inviato.') }}</p>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="button-primary"><x-icona nome="busta" />{{ __('Reinvia il link') }}</button>
        </form>
    </div>
</x-layouts.app>
