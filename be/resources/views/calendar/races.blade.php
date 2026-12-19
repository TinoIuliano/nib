<x-calendario
    :titolo="__('Gare')"
    :intro="__('Le gare di livello agonistico del 2027 in Italia (professionisti, donne, under 23, juniores e campionati nazionali UISP e CSI): scegli se vederle per regione o per mese.')"
    :calendario="\App\Support\Calendario\GareAgonistiche::class"
    :nota="__('Elenco delle principali gare internazionali (calendario UCI) e dei campionati nazionali UISP e CSI: non include le gare regionali e provinciali.')"
    :informazioni="__('Per percorso, orari e iscrizioni (riservate a tesserati tramite la società) consulta il sito dell\'organizzatore o della federazione.')" />
