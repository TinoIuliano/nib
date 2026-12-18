<x-layouts.app :title="__('Tessera Socio')">
    <section class="page-intro">
        <h1>{{ __('Tessera Socio') }}</h1>
        @php($user = auth()->user())
        @php($card = $user->currentCsiCard())
        @if ($card)
            <p>{{ __('Ecco la tua tessera CSI :anno. Usa il pulsante per vederne il retro.', ['anno' => $card->year]) }}</p>
        @else
            <p>{{ __('Questo è il modello della tua tessera :anno: la tessera CSI arriverà a breve! 🚴', ['anno' => now()->year]) }}</p>
            <p>{{ __('Appena sarà pronta la vedrai qui, al posto del modello. Grazie per la pazienza e buone pedalate!') }}</p>
        @endif
        <x-tessera-csi :user="$user" :card="$card" />
        <div class="button-grid mt-4">
            <a href="{{ route('account.home') }}" data-indietro class="button-primary"><x-icona nome="indietro" />{{ __('Indietro') }}</a>
        </div>
    </section>
</x-layouts.app>
