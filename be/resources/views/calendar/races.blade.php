<x-calendario
    :titolo="__('Gare')"
    :intro="__('Le gare di livello agonistico del 2027 in Italia (professionisti, donne, under 23, juniores e campionati nazionali), divise per regione.')"
    :regioni="\App\Support\Calendario\GareAgonistiche::perRegione()"
    :fonti="\App\Support\Calendario\GareAgonistiche::fonti()"
    :nota="__('Elenco delle principali gare internazionali (calendario UCI) e dei campionati nazionali UISP: non include le gare regionali e provinciali.')"
    :informazioni="__('Per percorso, orari e iscrizioni (riservate a tesserati tramite la società) consulta il sito dell\'organizzatore o della federazione.')" />
