<x-calendario
    :titolo="__('Eventi')"
    :intro="__('Granfondo, cicloturistiche, gravel e randonnée del 2027 in tutta Italia: scegli se vederli per regione o per mese.')"
    :calendario="\App\Support\Calendario\EventiAmatoriali::class"
    :nota="__('Le randonnée (brevetti ARI) del 2027 vengono pubblicate man mano dagli organizzatori: il calendario completo è su audaxitalia.it. Qui sono elencate quelle già disponibili.')"
    :informazioni="__('Controlla sul sito dell\'organizzatore apertura iscrizioni, quota, percorso e regolamento. Per le prove con tesseramento o certificato medico serve il documento in regola.')" />
