@props(['user', 'card' => null])
{{-- Tessera a due facce: fronte = sfondo con logo del sito + tessera caricata (se presente) + logo CSI in alto a destra + foto del socio; retro = sfondo con logo del sito + logo della società. Senza tessera caricata si vede il modello vuoto. --}}
<div class="csi-card" data-csi-card>
    <div class="csi-card-inner">
        <div class="csi-face csi-front" data-csi-face="fronte" aria-hidden="false">
            <img src="{{ asset('images/logo.png') }}" alt="" class="csi-bg" aria-hidden="true">
            @if ($card)
                <img src="{{ route('account.csi-card.image', $card) }}" alt="{{ __('Tessera CSI :anno di :nome', ['anno' => $card->year, 'nome' => $user->name]) }}" class="csi-front-img">
            @endif
            <img src="{{ asset('images/csi-logo.webp') }}" alt="" class="csi-corner-logo" aria-hidden="true">
            @if ($user->avatarUrl())
                <img src="{{ $user->avatarUrl(240) }}" alt="{{ __('Foto di :nome', ['nome' => $user->name]) }}" class="csi-member-photo">
            @endif
        </div>
        <div class="csi-face csi-back" data-csi-face="retro" aria-hidden="true">
            <img src="{{ asset('images/logo.png') }}" alt="" class="csi-back-logo">
            <p class="csi-back-url"><span>napoliinbike.it</span></p>
        </div>
    </div>
</div>
<div class="mt-4 text-center">
    <button type="button" data-csi-flip aria-pressed="false" class="button-primary"><x-icona nome="ritira" />{{ __('Gira la tessera') }}</button>
</div>
