<?php

return [
    // Da aggiornare a ogni modifica sostanziale di privacy e termini: serve a registrare cosa ha accettato il socio.
    'terms_version' => '2026-12-09',

    // Anni di conservazione della prova dopo la cancellazione dell'account:
    // 10 per l'accettazione di termini e privacy (prescrizione ordinaria, art. 2946 c.c.), 5 per gli altri consensi.
    'consent_retention_years' => [
        'default' => 5,
        'terms_acceptance' => 10,
    ],
];
