# Copilot Instructions - Napoli in Bike

## Regola fondamentale: approvazione obbligatoria
Prima di eseguire **qualsiasi azione** (creazione/modifica/eliminazione di file, esecuzione di comandi da terminale, installazione di dipendenze, generazione di codice, refactoring, modifiche a configurazioni, migrazioni database, ecc.), Copilot deve:
1. Descrivere chiaramente cosa intende fare e perché.
2. Attendere l'approvazione esplicita dell'utente.
3. Procedere solo dopo aver ricevuto la conferma a procedere.
4. Non eseguire mai azioni multiple o a catena senza una nuova approvazione per ogni passo significativo.

Questa regola non ha eccezioni, nemmeno per modifiche ritenute "banali" o "di sola lettura/documentazione".

## Lingua
Tutte le risposte, spiegazioni, commenti nel codice generato, la documentazione e commit message devono essere in **italiano**.

## Convenzioni di codice
- Codice pulito, leggibile, con nomi di variabili/metodi/classi significativi.
- Commentare solo le parti di codice non immediatamente comprensibili.

## Struttura del progetto
- `be/` → backend e frontend (applicazione Laravel)
- `docker/` → configurazione dei container
- `doc/` → documentazione (tutti i file di documentazione devono avere un indice navigabile. Utilizzare diagrammi mermaid per descrivere flussi)
	- `af/` → analisi funzionale
	- `at/` → analisi tecnica
	- `db/` → script database
	- `logo/` → logo del sito
	- `mt/` → manuale tecnico (unico punto di riferimento per l'architetto, documentazione generale del progetto)
	- `mu/` → manuale utente (per utilizzatori del sito web)
	- `sr/` → storico richieste utente

## Architettura e stack tecnologico
- Applicazione monolitica server-side, minimale e ottimizzata (nessuna complessità superflua).
- **Backend (`be/`)**: PHP 8.4 con framework Laravel (ultima versione stabile), pannello di amministrazione con Filament, ruoli e permessi con Spatie Laravel Permission.
- **Frontend**: template Blade, Livewire e Tailwind CSS (ultime versioni stabili), senza JavaScript superfluo.
- **Database**: MariaDB 10.11 (gestione con phpMyAdmin 5.2). Schema minimale e normalizzato, creato con migrazioni Laravel.
- **Ambiente locale**: Docker Compose (app, node, db, phpmyadmin, mailpit).

## Versioni e sicurezza delle dipendenze
- Utilizzare sempre le ultime versioni stabili disponibili di framework e librerie, verificandole su fonti ufficiali (Packagist, GitHub) prima di adottarle.
- Massima attenzione alla sicurezza: aggiornare le dipendenze, controllare le vulnerabilità note (es. `composer audit`), non usare pacchetti abbandonati.

## Sicurezza e buone pratiche
- Non inserire mai credenziali, segreti o stringhe di connessione in chiaro nel codice: usa file di configurazione esclusi dal versionamento.
- Validare sempre gli input lato backend, anche se già validati lato frontend.
- **Immagini**: in qualsiasi punto del sito (frontend e pannello admin) le immagini caricate devono passare sempre da `App\Services\ImageProcessor` (validazione del contenuto, ridimensionamento, WebP senza EXIF, varianti) e usare il limite `ImageProcessor::MAX_SIZE_KB` (10 MB, applicato solo all'upload perché l'originale non viene conservato). Eliminando il record va eliminata anche l'immagine con `ImageProcessor::delete()`.

## Conformità legale
- Per ogni implementazione prestare la massima attenzione agli aspetti legali (GDPR, Codice Privacy, ePrivacy e cookie, D.Lgs. 70/2003, Digital Services Act, Codice del Consumo, diritto d'autore) e mantenere sempre il sito in regola con le leggi italiane ed europee vigenti.
- Se una richiesta dell'utente comporta (o può comportare) un'uscita dal perimetro legale, **avvisare prima di procedere**, spiegare il rischio e le alternative conformi, e lasciare all'utente la decisione su come gestire la cosa. Non implementare finché non ha scelto.
- Prima di chiudere ogni intervento verificare se introduce cookie, `localStorage`/`sessionStorage`, script, font, mappe, video o altre risorse di terze parti che impostano cookie o identificatori, e se cambia i dati personali raccolti; in tal caso avvisare l'utente prima di procedere.
- I testi legali sono bozze di supporto e non sostituiscono la revisione di un professionista.

## Storico delle richieste utente
- Ogni richiesta dell'utente deve essere registrata in ordine cronologico nel file `doc/sr/SR_NapoliInBike.md`.
- L'aggiunta allo storico segue la cronologia reale delle sessioni.
- **Aggiornamento a fine sessione**: lo storico si aggiorna sempre alla fine della sessione di lavoro, una sola volta, registrando in ordine cronologico tutte le richieste della sessione (non dopo ogni singola richiesta). Non dimenticarlo mai prima di chiudere.
- Organizzare lo storico in modo tabellare, tracciando id_richiesta (incrementale), data_richiesta, descrizione_richiesta e prompt_utente (il testo esatto digitato dall'utente, senza riassunti; eventuali `|` vanno scritti `\|`).

## Modalità di lavoro
- Mantenere sempre aggiornato il manuale tecnico (`doc/mt/MT_NapoliInBike.md`): sezione "Comandi di avvio" con i comandi per avviare l'app in tutte le sue componenti, e sezione "Piano di sviluppo e stato delle attività" per riprendere il lavoro nelle sessioni successive.
- **Documentazione perfetta e impeccabile**: nessun carattere di controllo, refusi o testo corrotto in `doc/`. Il caso tipico su Windows è PowerShell con stringhe tra doppi apici: il backtick è un carattere di escape e trasforma il codice tra backtick in caratteri invisibili. Per scrivere codice tra backtick nei file usare **sempre** lo strumento di modifica dei file o stringhe tra apici singoli, mai doppi apici. Dopo ogni modifica ai documenti verificare che non ci siano caratteri di controllo e rileggere il passaggio modificato.
- Procedere per piccoli step incrementali, ciascuno sottoposto ad approvazione.
- Prima di implementare una funzionalità corposa, proporre un breve piano e attendere conferma.
- In caso di ambiguità sui requisiti, fare domande di chiarimento invece di assumere.
- **Rilasci**: la procedura (hosting Netsons senza SSH, pacchetti ZIP, SQL incrementali, backup, verifiche) è in `doc/mt/PROMEMORIA_RILASCI.md` e nella sezione «Deploy su public_html» del manuale tecnico: leggerli sempre prima di preparare un pacchetto. La cartella `rilascio/` è esclusa da Git; commit e push li fa l'utente.
