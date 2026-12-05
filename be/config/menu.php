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
];
