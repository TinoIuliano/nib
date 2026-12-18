@props(['auto' => false, 'info' => false])
@php
    // Ogni passo evidenzia un elemento della pagina; «menu» indica se il menu principale deve essere aperto.
    // I passi il cui elemento manca o non è visibile vengono saltati dallo script.
    $passo = fn (string $sel, string $titolo, string $testo) => ['selector' => '[data-tour="'.$sel.'"]', 'menu' => 'closed', 'title' => $titolo, 'text' => $testo];
    $zona = request()->routeIs('account.home') ? 'area' : (request()->routeIs('home') ? 'home' : 'sito');
    $paginaSteps = match ($zona) {
        'area' => [
            $passo('btn-profilo', __('Modifica profilo'), __('Aggiungi nome, cognome, nickname, foto profilo, età, peso, profilo Strava e telefono: sono tutti dati facoltativi. Il nickname, se c\'è, viene mostrato al posto del nome.')),
            $passo('btn-tessera', __('Tessera Socio'), __('Qui trovi la tua tessera CSI, con fronte e retro: usa il pulsante per girarla. Se non è ancora arrivata, vedi il modello e poi la tua tessera appena caricata.')),
            $passo('btn-tracce-gpx', __('Le tue tracce GPX'), __('Carica i percorsi che usi più spesso (nome e file GPX): quando crei un giro potrai sceglierne uno e vederlo sulla mappa.')),
            $passo('btn-scarica-dati', __('Scarica i miei dati'), __('Scarica una copia dei dati del tuo account: profilo, giri, partecipazioni, commenti e foto.')),
            $passo('btn-indietro', __('Indietro'), __('Ti riporta alla pagina da cui sei arrivato.')),
            $passo('news', __('Notizie dal ciclismo'), __('Le ultime dal mondo delle due ruote, dai migliori siti di settore.')),
        ],
        'home' => auth()->check() ? [
            $passo('home-box', __('I tuoi accessi rapidi'), __('Crea Giro, Prossimi Giri, Storico Giri e Area Personale sono sempre a portata di mano.')),
            $passo('btn-crea-giro', __('Crea Giro'), __('Organizza un nuovo giro, reale o virtuale. Reale: nome, data e orario, difficoltà, punto di incontro (tra quelli predefiniti o sulla mappa) ed eventuale traccia GPX. Virtuale: nome, piattaforma (MyWhoosh, Zwift, Rouvy…), data e orario ed eventuale link. Tutti i soci riceveranno una mail.')),
            $passo('btn-vedi-giri', __('Prossimi Giri'), __('Vai all\'elenco dei giri in programma, dove puoi partecipare.')),
            $passo('btn-storico', __('Storico Giri'), __('Rivedi i giri già conclusi.')),
            $passo('btn-area-personale', __('Area Personale'), __('Il tuo spazio riservato: modifica il profilo, scopri la tessera socio e scarica i tuoi dati.')),
            $passo('btn-tessere-csi', __('Tessere CSI'), __('Solo per admin e presidente: l\'elenco dei soci, con il pulsante per caricare la tessera CSI di ciascuno.')),
            $passo('giri', __('Giri in programma'), __('Tutti i giri a cui puoi partecipare, in ordine di data. Condividili con l\'icona, apri i dettagli per vedere la mappa, partecipare, commentare e aggiungere foto.')),
            $passo('news', __('Notizie dal ciclismo'), __('Le ultime dal mondo delle due ruote, dai migliori siti di settore.')),
        ] : [
            $passo('home-box', __('Accedi o registrati'), __('Entra con il tuo account o creane uno: bastano email e password.')),
        ],
        default => [],
    };
    $steps = array_values(array_filter([
        ...$paginaSteps,
        ['selector' => '[data-menu-toggle]', 'menu' => 'closed', 'title' => __('Il menu'), 'text' => __('Questo pulsante apre il menu: da qui raggiungi tutte le sezioni del sito.')],
        ['selector' => '[data-navigation]', 'menu' => 'open', 'title' => __('Le sezioni del sito'), 'text' => auth()->check() ? __('Qui trovi tutte le pagine del sito, comprese quelle riservate ai soci, e i tuoi pulsanti.') : __('Qui trovi Società, Eventi e Gare. Dopo l\'accesso compaiono anche le sezioni riservate ai soci.')],
        auth()->check()
            ? ['selector' => '[data-tour="area-personale"]', 'menu' => 'open', 'title' => __('Area personale'), 'text' => __('Il tuo spazio riservato: modifica il tuo profilo, scarica i tuoi dati e scopri la tessera socio.')]
            : ['selector' => '[data-tour="registrati"]', 'menu' => 'open', 'title' => __('Registrati'), 'text' => __('Sei un ciclista? Registrati gratis per partecipare ai giri e organizzarne di nuovi.')],
        ['selector' => '[data-theme-toggle]', 'menu' => 'closed', 'title' => __('Tema'), 'text' => __('Scegli lo sfondo chiaro o scuro, come preferisci.')],
        $info ? ['selector' => '[data-info-toggle]', 'menu' => 'closed', 'title' => __('Informazioni'), 'text' => __('Le pagine informative del sito sono raccolte in questo pulsante.')] : null,
        ['selector' => 'footer', 'menu' => 'closed', 'title' => __('In fondo alla pagina'), 'text' => __('Nel footer trovi i contatti e il link per rivedere questa guida.')],
    ]));
@endphp
<div data-guide hidden
    data-zone="{{ $zona }}"
    data-auto="{{ $auto ? '1' : '0' }}"
    data-steps='@json($steps)'
    data-label-next="{{ __('Avanti') }}"
    data-label-prev="{{ __('Indietro') }}"
    data-label-done="{{ __('Fine') }}"
    data-label-step="{{ __('Passo :current di :total') }}">
    <div class="guide-invite" role="dialog" aria-labelledby="guide-invite-title" aria-describedby="guide-invite-text" data-guide-invite hidden>
        <h2 id="guide-invite-title" class="guide-title">{{ __('Ti serve una mano?') }}</h2>
        <p id="guide-invite-text" class="guide-text">{{ __('Ti accompagniamo in un breve giro del sito: ci vuole meno di un minuto.') }}</p>
        <div class="guide-actions">
            <button type="button" class="button-primary" data-guide-decline><x-icona nome="annulla" />{{ __('No, grazie') }}</button>
            <button type="button" class="button-primary guide-go" data-guide-start><x-icona nome="avanti" />{{ __('Inizia il giro') }}</button>
        </div>
    </div>
    <div class="guide-spot" data-guide-spot hidden aria-hidden="true"></div>
    <div class="guide-card" role="dialog" aria-labelledby="guide-step-title" aria-describedby="guide-step-text" data-guide-card hidden>
        <p class="guide-counter" data-guide-counter></p>
        <h2 id="guide-step-title" class="guide-title" data-guide-title></h2>
        <p id="guide-step-text" class="guide-text" data-guide-text></p>
        <div class="guide-actions">
            <button type="button" class="guide-skip" data-guide-skip>{{ __('Salta') }}</button>
            <button type="button" class="button-primary" data-guide-prev><x-icona nome="indietro" />{{ __('Indietro') }}</button>
            <button type="button" class="button-primary guide-go" data-guide-next></button>
        </div>
    </div>
</div>
