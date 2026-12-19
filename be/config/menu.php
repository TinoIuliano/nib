<?php

// Voci dei menù dell'header e del footer: qui si aggiungono le nuove pagine del sito.
// Ogni voce: 'label' (testo), 'route' (nome della rotta) e 'active' (pattern delle rotte per evidenziare la voce).
return [
    // Navigazione principale dell'header (prima dei pulsanti Accedi / Registrati / Area Personale)
    'main' => [
        // ['label' => 'Esempio', 'route' => 'example.index', 'active' => 'example.*'],
    ],

    // Menù «i» dell'header e riga del footer (pagine informative e legali)
    'legal' => [
        // ['label' => 'Privacy', 'route' => 'pages.show', 'params' => ['privacy'], 'active' => 'pages.show'],
    ],

    // Card della home «Scopri il sito», per slug della pagina: icona (componente x-icona) e breve descrizione.
    // Le pagine non elencate qui usano l'icona «info» e nessuna descrizione.
    'cards' => [
        'societa' => ['icona' => 'casa', 'descrizione' => 'Chi siamo, la nostra storia e i nostri valori.'],
        'eventi' => ['icona' => 'calendario', 'descrizione' => 'Granfondo, cicloturistiche e randonnée in tutta Italia.'],
        'gare' => ['icona' => 'megafono', 'descrizione' => 'Le gare agonistiche in Italia da seguire.'],
        'grandi-giri' => ['icona' => 'strati', 'descrizione' => 'Giro, Tour e Vuelta: tappe, date e percorsi anno per anno.'],
        'sponsor' => ['icona' => 'cuore', 'descrizione' => 'Le realtà che sostengono Napoli in Bike.'],
        'contattaci' => ['icona' => 'busta', 'descrizione' => 'Scrivici per informazioni, idee o collaborazioni.'],
        'squadra' => [
            'icona' => 'persone',
            'descrizione' => 'I membri della squadra.',
            'intro' => 'Ogni maglia ha un volto: ecco chi pedala con noi, tra salite, risate e caffè post-giro. Facce, storie e passione per Napoli in Bike!',
        ],
        'completini' => [
            'icona' => 'immagine',
            'descrizione' => 'La nostra maglia da indossare in sella.',
            'intro' => 'Il completino è la divisa ufficiale di Napoli in Bike: la maglia che indossiamo nei giri e negli eventi per riconoscerci e pedalare uniti, sotto gli stessi colori. Questa pagina raccoglie tutti i completini, anno dopo anno: la nostra storia, maglia dopo maglia.',
        ],
    ],
];
