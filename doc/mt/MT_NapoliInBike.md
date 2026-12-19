# Manuale tecnico - Napoli in Bike

## Indice
- [Panoramica](#panoramica)
- [Documentazione collegata](#documentazione-collegata)
- [Stack e versioni](#stack-e-versioni)
  - [Legami e vincoli tra i componenti](#legami-e-vincoli-tra-i-componenti)
- [Struttura del repository](#struttura-del-repository)
- [Ambienti](#ambienti)
- [Comandi di avvio](#comandi-di-avvio)
  - [Servizi disponibili in locale](#servizi-disponibili-in-locale)
  - [Prima installazione](#prima-installazione)
  - [File di configurazione `.env`](#file-di-configurazione-env)
  - [Avvio quotidiano](#avvio-quotidiano)
  - [Altri comandi utili](#altri-comandi-utili)
- [Deploy su public_html](#deploy-su-public_html)
- [Pagine di errore HTTP](#pagine-di-errore-http)
- [Ruoli](#ruoli)
- [Giri](#giri)
- [Commenti ai giri](#commenti-ai-giri)
- [Notizie dal ciclismo](#notizie-dal-ciclismo)
- [Sponsor](#sponsor)
- [Contattaci](#contattaci)
- [Punti di incontro](#punti-di-incontro)
- [Guida al sito](#guida-al-sito)
- [Sitemap e robots](#sitemap-e-robots)
- [Menu dell'header](#menu-dellheader)
- [Autenticazione](#autenticazione)
- [Piano di sviluppo e stato delle attività](#piano-di-sviluppo-e-stato-delle-attività)

## Panoramica
Sito di Napoli in Bike (logo in `doc/logo`). Stack e struttura derivati da Fantasie D'Artista; oggi è una base pulita con header, footer, tema chiaro/scuro, registrazione e login (solo nome, email e password), area personale e pannello admin. Il resto va costruito.

## Documentazione collegata
| Documento | Contenuto |
|---|---|
| [SR](../sr/SR_NapoliInBike.md) | Storico delle richieste |
| [PROMEMORIA_RILASCI](PROMEMORIA_RILASCI.md) | Procedura operativa dei rilasci su Netsons |
| AF (`doc/af`) | Ruoli, requisiti funzionali, regole di business (da scrivere) |
| AT (`doc/at`) | Architettura, sicurezza, piano di implementazione (da scrivere) |
| DB (`doc/db`) | Schema e script SQL (da scrivere) |
| MU (`doc/mu`) | Manuale utente (da scrivere a sito pronto) |
| [Regole di lavoro](../../.github/copilot-instructions.md) | Istruzioni per l'assistente |

## Stack e versioni
| Componente | Versione | Vincolo | Cos'è e ruolo nel sito |
|---|---|---|---|
| PHP | 8.4.28 | `^8.3` | Linguaggio del backend; versione imposta dall'hosting |
| Laravel (`laravel/framework`) | 13.45.0 | `^13.17` | Framework di base: routing, database (Eloquent e migrazioni), autenticazione, validazione, email, template Blade |
| Filament (`filament/filament`) | 5.12.4 | `^5.12` | Pannello di amministrazione `/admin` |
| Livewire (`livewire/livewire`) | 4.4.11 | `^4.4` | Componenti dinamici lato server (login, registrazione, recupero password); è anche il motore di Filament |
| Spatie Laravel Permission | 8.5.2 | `^8.5` | Ruoli (`admin`, `user`) e permessi |
| Laravel Tinker | 3.2.0 | `^3.0` | Console interattiva (solo diagnostica) |
| Laravel Boost | 2.11.1 | dev | Strumenti di sviluppo per l'assistente (solo `require-dev`, non va in produzione) |
| Tailwind CSS | 4.3.5 | `^4.0.0` | Stile dell'interfaccia pubblica |
| Leaflet | 1.9.4 | `^1.9.4` | Mappa per il punto di incontro dei giri (tile OpenStreetMap) |
| Vite | 8.4.1 | `^8.0.0` | Compila CSS e JS (in produzione `npm run build`) |
| laravel-vite-plugin | 3.2.1 | `^3.1` | Integra Vite con Laravel |
| Font Inter e Sora (`@fontsource-variable`) | 5.x | `^5.3.0` | Caratteri serviti dal sito (nessun CDN esterno) |
| Blade | incluso in Laravel | | Motore dei template |
| MariaDB | 10.11.19 | | Database; gestione con phpMyAdmin |

### Legami e vincoli tra i componenti
```mermaid
flowchart TD
    PHP[PHP 8.3+] --> LV[Laravel 13]
    LV --> LW[Livewire 4.4.8+]
    LV --> SP[Spatie Permission 8]
    LW --> FI[Filament 5]
    LV --> FI
    SP -.ruoli e accesso al pannello.-> FI
    TW[Tailwind 4] --> VI[Vite 8]
    LVP[laravel-vite-plugin 3] --> VI
```
- **Filament ↔ Livewire**: Filament 5 richiede Livewire `^4.4.8`; i due pacchetti vanno aggiornati insieme.
- **Filament ↔ Laravel**: Filament accetta Laravel 11, 12 e 13; un salto di Laravel è possibile solo se anche le altre librerie lo supportano.
- **Spatie Permission ↔ Laravel**: la versione 8 supporta solo Laravel 12 e 13 e richiede PHP 8.3 o superiore.
- **Livewire ↔ Laravel**: Livewire 4 supporta Laravel da 10 a 13.
- **PHP**: l'hosting deve restare compatibile con tutti i pacchetti prima di ogni aggiornamento (Laravel 13 e Spatie 8 richiedono almeno PHP 8.3).
- **Tailwind ↔ Vite**: `@tailwindcss/vite` 4 funziona con Vite 5-8; `laravel-vite-plugin` 3 richiede Vite `^8`. Un nuovo Vite maggiore richiede prima il plugin aggiornato.
- **Filament usa il proprio CSS**: il pannello `/admin` non dipende da Tailwind del sito, che riguarda solo le pagine pubbliche; ha un proprio tema (`resources/css/filament/admin/theme.css`) compilato da Vite.
- **Accesso al pannello**: `User::canAccessPanel()` ammette solo il ruolo `admin` (Spatie); i ruoli sono creati da `DatabaseSeeder`.
- **Docker ↔ `.env`**: `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` devono essere identici nel `.env` della radice (letto da Docker per creare il DB) e in `be/.env` (letto da Laravel).
- **Regola pratica**: aggiornare un pacchetto alla volta, a partire da quello più in basso nel grafico, e controllare con `composer update --dry-run` quali pacchetti trascina con sé.

Le versioni sono quelle di `be/composer.lock` e di `be/node_modules` (rilevate il 2026-12-05). Regola: usare sempre le ultime versioni stabili, verificate su fonti ufficiali, ed eseguire `composer audit` a ogni rilascio. Aggiornare questa tabella a ogni aggiornamento delle dipendenze.

## Struttura del repository
```
nib/
├── .github/copilot-instructions.md   regole di lavoro
├── be/                               applicazione Laravel
│   ├── app/Livewire/Auth/            login, registrazione, recupero password
│   ├── config/menu.php               voci del menu dell'header
│   ├── resources/views/              layout, home, area personale, errors/
│   └── routes/web.php
├── doc/                              af, at, db, mt, mu, sr, logo
├── docker/php/                       Dockerfile e php.ini
├── docker-compose.yml
├── .env                              solo Docker (non versionato)
└── rilascio/                         pacchetti di rilascio (non versionato)
```

## Ambienti
| Ambiente | Descrizione |
|---|---|
| Locale | Docker Desktop con `docker-compose.yml`: container `app` (PHP 8.4 e Composer), `node`, `db` (MariaDB 10.11), `phpmyadmin` e `mailpit`; nessuna installazione sul PC. Servono **due file `.env`**: quello nella radice (credenziali del database, per Docker) e `be/.env` (configurazione di Laravel) |
| Produzione | Hosting Netsons condiviso (cPanel, senza SSH) con `public_html`; file `.env` creato sul server, mai nel repository |

I segreti (DB, SMTP, chiave applicativa) stanno solo nei file `.env`.

## Comandi di avvio
Sezione da mantenere aggiornata a ogni nuova componente. Tutti i comandi si lanciano da PowerShell nella radice del progetto, con Docker Desktop avviato.

### Servizi disponibili in locale
| Servizio | Indirizzo | Scopo |
|---|---|---|
| Sito (Laravel) | http://localhost:8001 | Applicazione |
| Pannello admin | http://localhost:8001/admin | Filament |
| phpMyAdmin | http://localhost:8081 | Gestione DB |
| Mailpit | http://localhost:8026 | Email di test |
| Vite | http://localhost:5174 | Asset in sviluppo |

Le porte sono diverse da quelle di Fantasie D'Artista (8000, 8080, 8025, 5173) per poter tenere accesi entrambi i progetti.

### Prima installazione
Requisiti: Docker Desktop avviato e Git. Non servono PHP, Composer, Node né MariaDB sul PC.

1. **Scaricare il progetto** e aprire un terminale nella radice (la cartella con `docker-compose.yml`):
   ```powershell
   git clone https://github.com/TinoIuliano/nib.git
   cd nib
   ```
2. **Creare i due file `.env`** (esclusi da Git):
   ```powershell
   Copy-Item .env.example .env
   Copy-Item be/.env.example be/.env
   ```
   Su macOS/Linux: `cp .env.example .env` e `cp be/.env.example be/.env`.
3. **Impostare le password**: sostituire ogni `cambiami`. `DB_DATABASE`, `DB_USERNAME` e `DB_PASSWORD` devono essere **identici** nei due file; `DB_ROOT_PASSWORD` esiste solo nel `.env` della radice; in `be/.env` impostare anche `ADMIN_EMAIL` (in questo progetto `info@tinoiuliano.com`) e `ADMIN_PASSWORD` (credenziali per `/admin`; se la password contiene `#` metterla tra virgolette doppie). Nel `be/.env.example` resta il segnaposto `admin@example.test`.
4. **Costruire e avviare** i container (al primo avvio `app` esegue `composer install` e `node` esegue `npm install`: attendere qualche minuto, `docker compose logs -f app` mostra l'avanzamento):
   ```powershell
   docker compose build
   docker compose up -d
   ```
5. **Preparare l'applicazione** (solo la prima volta):
   ```powershell
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed
   docker compose exec app php artisan storage:link
   ```
6. **Verificare**: aprire http://127.0.0.1:8001 (sito), http://127.0.0.1:8001/admin, http://localhost:8081 e http://localhost:8026. Prova rapida: `docker compose exec app php artisan test`.

Note:
- Il database creato da Docker è **vuoto**: lo riempie `migrate --seed` (ruoli `admin` e `user` e account amministratore, già approvato e con email verificata).
- Il seeder cerca l'admin per `ADMIN_EMAIL` e non ne aggiorna la password: se cambi `ADMIN_EMAIL` o `ADMIN_PASSWORD` dopo la prima installazione, il DB non cambia da solo. Modifica l'utente dal pannello (Utenti) o ripeti l'installazione da zero, altrimenti `db:seed` crea un secondo admin con la nuova email.
- Dopo aver modificato `be/.env` riavviare il sito: `docker compose restart app`.
- Se una porta è occupata, fermare l'altro programma che la usa o cambiare la porta in `docker-compose.yml`.
- Per ripartire da zero (cancella il database): `docker compose down -v` e ripetere dal passo 4.

### File di configurazione `.env`
Sono **due** e non vanno mai versionati né condivisi (contengono password).

**1. `.env` nella radice** (modello `.env.example`): letto solo da Docker Compose, serve a creare il database al primo avvio.

| Variabile | Significato |
|---|---|
| `DB_DATABASE` | Nome del database creato in MariaDB (`napoliinbike`) |
| `DB_USERNAME` | Utente del database usato dall'app |
| `DB_PASSWORD` | Password di quell'utente |
| `DB_ROOT_PASSWORD` | Password di `root` di MariaDB (la usa phpMyAdmin) |

Il database viene creato una sola volta, al primo avvio del container `db`: se si cambiano questi valori dopo, MariaDB li ignora finché non si elimina il volume (`docker compose down -v`).

**2. `be/.env`** (modello `be/.env.example`): letto da Laravel.

| Variabile | Valore in locale | Significato |
|---|---|---|
| `APP_NAME` | `"Napoli in Bike"` | Nome del sito (anche mittente delle email) |
| `APP_ENV` / `APP_DEBUG` | `local` / `true` | Ambiente; con `true` gli errori mostrano i dettagli (mai in produzione) |
| `APP_URL` | `http://localhost:8001` | Indirizzo del sito, usato nei link delle email |
| `APP_KEY` | generata | Chiave di cifratura: `php artisan key:generate`. Se cambia, le sessioni decadono |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | a scelta | Account amministratore creato dal seeder; senza non viene creato |
| `APP_LOCALE`, `APP_FALLBACK_LOCALE`, `APP_FAKER_LOCALE` | `it`, `it`, `it_IT` | Lingua del sito |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT` | `mariadb`, `db`, `3306` | Collegamento al database: `db` è il nome del servizio Docker |
| `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | come nel `.env` della radice | Devono coincidere con quelli del file della radice |
| `SESSION_DRIVER`, `CACHE_STORE` | `file` | Dove si salvano sessioni e cache |
| `QUEUE_CONNECTION` | `sync` | Le email partono subito, senza worker |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT` | `smtp`, `mailpit`, `1025` | Le email vanno in Mailpit (nessuna mail esce davvero) |
| `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` | a scelta | Mittente delle email |
| `LOG_LEVEL` | `warning` | Livello dei log in `storage/logs` |
| `PUBLIC_DISK_ROOT` | assente in locale | Solo produzione: percorso assoluto di `public_html/storage` (vedi [Deploy](#deploy-su-public_html)) |

**Produzione** (file `.env` in `~/napoliinbike/`, permessi 0600, creato a mano sul server): cambiano `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<dominio>`, i dati del database dell'hosting (nome e utente con il prefisso cPanel), `MAIL_*` con le credenziali SMTP reali, `SESSION_DRIVER`/`CACHE_STORE` su `database`, `SESSION_SECURE_COOKIE=true` (cookie di sessione solo su HTTPS) e `PUBLIC_DISK_ROOT`. `QUEUE_CONNECTION` resta `sync`. HTTPS: in produzione `URL::forceHttps()` genera gli URL `https://` e il middleware `SecurityHeaders` invia HSTS; il redirect da HTTP a HTTPS è nel `.htaccess` di `public_html` (non nel codice). Non serve `trustProxies` finché l'hosting non usa un proxy o un load balancer. Password e `APP_KEY` di produzione si conservano solo sul server e nella copia di sicurezza dell'utente: mai nel repository né in chiaro nella documentazione.

### Avvio quotidiano
```powershell
docker compose up -d    # avvia sito (artisan serve), asset (vite), db, phpmyadmin, mailpit
```

### Altri comandi utili
```powershell
docker compose ps                                  # stato dei container
docker compose logs -f app                         # log di un servizio
docker compose exec app php artisan test           # test automatici
docker compose exec app composer audit             # vulnerabilità delle dipendenze PHP
docker compose exec node npm audit                 # vulnerabilità delle dipendenze JS
docker compose exec node npm run build             # build asset per produzione
docker compose exec app php artisan migrate:fresh --seed   # ricrea il DB locale (cancella i dati)
docker compose restart node                        # se una modifica a CSS/JS non compare
docker compose stop                                # ferma i container (i dati restano)
docker compose down                                # rimuove i container (i dati restano nel volume)
docker compose down -v                             # rimuove anche il volume del DB (cancella i dati)
```
Per prestazioni migliori `vendor/`, `node_modules/`, viste compilate, sessioni e cache stanno in volumi Docker e non sul disco Windows: le cartelle viste da Windows in `be/` non sono aggiornate (servono solo all'IDE). Dopo una modifica a `composer.json` o `package.json`: `docker compose exec app composer install` / `docker compose exec node npm install`.

## Deploy su public_html
Il rilascio segue la **stessa procedura di Fantasie D'Artista** e va su un nuovo hosting Netsons con le stesse caratteristiche: cPanel, **senza SSH**, solo FTP, File Manager e phpMyAdmin. Senza SSH non si eseguono `artisan`, `composer` né `npm` sul server: tutto si prepara in locale (Docker) e si carica come ZIP. I dettagli operativi (tipi di rilascio, staging, ZIP, SQL, backup, verifiche, rollback) sono in [PROMEMORIA_RILASCI](PROMEMORIA_RILASCI.md), da leggere sempre prima di preparare un pacchetto.

I pacchetti si generano in `rilascio/nib-v<N>/` (esclusa da Git). La cartella la crea l'utente e vi inserisce `backup/` con i dati della versione precedente estratti dalla produzione; non decidere da soli se usarla.

L'applicazione Laravel si divide in due parti, per non esporre codice e segreti:

```mermaid
flowchart LR
    subgraph Fuori dalla radice web
        APP[napoliinbike/ : app, config, vendor, storage, .env]
    end
    subgraph public_html
        PUB[index.php, build/, .htaccess, images/, theme.js, storage - immagini caricate]
    end
    PUB -->|index.php punta ad APP| APP
```

Particolarità del pacchetto di produzione:
- `public_html/index.php` usa `$basePath = dirname(__DIR__).'/napoliinbike'`, carica `vendor/autoload.php` e `bootstrap/app.php` da quel percorso e chiama `$app->usePublicPath(__DIR__)`. Non si usa quello di `be/public`.
- `public_html/.htaccess` forza HTTPS e `www` (esclusa `/.well-known/`) e mantiene le regole standard di Laravel.
- Senza SSH non si può creare il link `public/storage`: il disco `public` legge `PUBLIC_DISK_ROOT` (percorso assoluto di `public_html/storage`, già previsto in `config/filesystems.php`).
- `.env` creato a mano sul server, con soli segnaposto nel modello consegnato (`INSERIRE_...`).

Procedura sintetica (dettagli nel promemoria):
1. In locale: test verdi, `composer audit`, `composer install --no-dev --optimize-autoloader`, `npm run build`.
2. Creare il DB vuoto dal cPanel e importare con phpMyAdmin gli script SQL (mai `migrate` sul server).
3. Caricare l'app (senza `public`) in `~/napoliinbike/` e il contenuto di `public` in `public_html/`.
4. Creare il `.env` di produzione e rendere scrivibili `storage` e `bootstrap/cache` (755).
5. Svuotare `storage/framework/views` dopo ogni caricamento di codice.
6. Verificare HTTPS, home, `/accedi`, `/registrati`, `/admin`, invio email, pagina 404.

I valori dell'hosting (utente cPanel, prefisso del DB, dominio, versione PHP) sono da definire all'attivazione del nuovo piano e vanno poi riportati nella tabella «Contesto fisso dell'hosting» del promemoria. Prima di toccare un `public_html` già occupato, backup di file e DB.

## Pagine di errore HTTP
Gestite come in Fantasie D'Artista, nella stessa grafica del sito (tema chiaro/scuro, header e footer):
- **404**: ogni indirizzo inesistente mostra `resources/views/errors/404.blade.php`. Il codice HTTP resta **404** (niente soft 404) e la pagina ha `noindex, follow`. Laravel invia da solo alla vista ogni rotta non trovata.
- **401, 403, 419, 429**: vista `errors/<codice>.blade.php` basata sul componente `x-errore-pagina` (titolo, testo, pulsante di azione: «Accedi» per 401 e 403 agli ospiti, «Torna indietro» per 419), sempre `noindex`.
- **500 e 503**: pagine **autonome** (HTML e CSS inline, nessun accesso al database né al layout) per funzionare anche quando l'errore dipende da quelli; `prefers-color-scheme` per il tema scuro.
- Qualsiasi altro codice usa la pagina generica di Laravel; per aggiungerne uno creare `errors/<codice>.blade.php` con `x-errore-pagina`.
- Con `APP_DEBUG=true` in locale Laravel mostra la pagina di debug al posto della 500: per vedere la pagina vera provarla con `APP_DEBUG=false` o con i test.
- Test: `tests/Feature/ErrorPagesTest.php`.
- Quando esisteranno vecchie URL con una pagina equivalente, reindirizzarle con 301 puntuali in `routes/web.php`.

## Ruoli
Spatie Permission, enum `App\Enums\UserRole`, creati dalla migrazione `2026_12_05_160000_create_user_roles` e dal seeder (il vecchio ruolo `user` è diventato `socio`; chi non ha ruolo diventa socio; i nuovi registrati sono soci). Il ruolo si assegna dal pannello admin (Utenti → Modifica → Ruoli; un utente può avere più ruoli, es. socio + consigliere + moderatore, e i poteri si sommano; sul proprio account si possono aggiungere ruoli (es. admin + consigliere per comparire nell'organigramma) ma il ruolo admin non si può togliere).

| Ruolo | Permessi |
|---|---|
| admin | Tutto: pannello admin, modifica ed eliminazione di qualsiasi giro (anche altrui e conclusi), gestione partecipanti, utenti e pagine |
| moderatore | Modifica i giri non conclusi (anche altrui) e aggiunge/toglie partecipanti dal dettaglio giro; non elimina giri; niente pannello admin |
| socio | Utilizzatore semplice: crea giri, partecipa, modifica/elimina solo i propri giri non conclusi |
| presidente | Carica sociale (migrazione `2026_12_05_230000_create_presidente_consigliere_roles`): nessun potere in più, si comporta come un socio; compare in cima al diagramma della pagina Società |
| consigliere | Come il presidente: nessun potere in più, compare sotto il presidente nel diagramma della pagina Società |

I permessi sono centralizzati in `User::canEditRide()` e `User::canDeleteRide()` (usati da `CreateRide` in modifica e da `RideDetail`). Pannello admin: solo ruolo admin (`canAccessPanel`).

## Giri
- **Creazione**: dal pulsante «Crea Giro» della home (`/area-personale/nuovo-giro`, componente `App\Livewire\Rides\CreateRide`; richiede login ed email verificata, e il login richiede l'approvazione). Campi obbligatori: nome, data e ora di inizio (futura), data e ora di fine (dopo l'inizio), difficoltà (`App\Enums\Difficulty`: relax, facile, medio, alto) e punto di incontro; la descrizione è facoltativa.
- **Mappa**: Leaflet con tile OpenStreetMap (`be/resources/js/ride-map.js`, funzione Alpine `rideMap`), aperta su Napoli e provincia (centro 40.86, 14.40, zoom 10). Un tocco posiziona il pin e valorizza `meeting_lat`/`meeting_lng`. Su dispositivi touch la mappa resta ferma finché non la si tocca (il primo tocco la sblocca senza posizionare il pin, i successivi posizionano il pin); un tocco fuori dalla mappa la blocca di nuovo, così il dito può scorrere la pagina (helper `bloccaMappaSuTouch` in `be/resources/js/map-touch.js`, applicato anche alla mappa admin e all'anteprima del dettaglio giro). Servono accesso a `tile.openstreetmap.org` e rispetto della loro [tile usage policy](https://operations.osmfoundation.org/policies/tiles/) (traffico contenuto; per volumi alti usare un provider dedicato).
- **Home**: `App\Livewire\Rides\RideList` (solo per utenti loggati: agli ospiti la home non mostra i giri) elenca tutti i giri per data di inizio decrescente (10 per pagina), con organizzatore, difficoltà e partecipanti, con il pulsante «Dettagli Giro» accanto a «Partecipa».
- **Ricerca indirizzo**: sopra la mappa un campo cerca l'indirizzo con Nominatim (OpenStreetMap, priorità all'area di Napoli) e avvicina la mappa; il punto resta da selezionare con un tocco. X: cambiando provider vanno aggiornati lì.
- **Dettaglio**: /giri/{id} (RideDetail, solo loggati) mostra nome dell'organizzatore in colore distinto (.ride-organizer), descrizione, anteprima della mappa con il punto di incontro (`ridePreview`), partecipanti e pulsante di partecipazione.
- **Partecipazione**: pulsante «Partecipa» / «Togli la partecipazione» per gli utenti loggati; non per l'organizzatore né per i giri conclusi; gli ospiti vedono «Accedi per partecipare».
- **Modifica** (organizzatore, moderatore e admin; pulsante «Modifica giro» nel dettaglio; `/giri/{id}/modifica`, riusa `CreateRide` con il giro precaricato, mappa col punto esistente): stessi campi e validazioni della creazione; la data di inizio può restare invariata anche se già passata. I partecipanti restano iscritti. Altri utenti: 403.
- **Eliminazione** (organizzatore e admin; dal dettaglio; `RideDetail::deleteRide`): pannello di conferma con select facoltativa di un nuovo organizzatore (utenti approvati, partecipanti per primi). Se scelto, il giro resta attivo col nuovo organizzatore (rimosso dai partecipanti); se nessuno, eliminazione fisica del giro (partecipanti in cascata). Altri utenti: 403.
- **Grafica**: titolo giro `.ride-title`, organizzatore in evidenza `.ride-organizer-line`, divisore `.ride-divider` tra descrizione e partecipanti, partecipanti in verde (come relax), pulsante «Cerca» senza a capo.
- **Storico giri**: pagina `/storico-giri` (rotta `rides.history`, solo loggati; riusa `RideList` con `history=true`) con i giri conclusi (`ends_at` passata) per data di inizio decrescente, con organizzatore e partecipanti. La home mostra solo i giri non ancora conclusi. Voce di menu «Storico Giri»: riga della tabella `pages` con `route_name = rides.history` (migrazione `2026_12_05_150000`), visibile solo ai loggati, ordinabile dal pannello admin come le altre. I giri conclusi non sono modificabili né eliminabili dall'organizzatore (403, pulsanti nascosti): solo l'admin, dal pannello «Giri» (`App\Filament\Resources\Rides\RideResource`: modifica ed eliminazione, nessuna creazione).
- **Giro reale o virtuale** (v5): il crea giro ha un selettore a segmenti «Reale / Virtuale» (`.ride-type-switch`). Il giro reale ha i campi descritti sopra, più la scelta facoltativa di una traccia GPX. Il giro virtuale ha nome, piattaforma (`App\Enums\VirtualPlatform`: MyWhoosh, Zwift, Rouvy, TrainerRoad, BKOOL, Kinomap, FulGaz, Wahoo X, Altro), link facoltativo (solo `https`), data e ora di inizio e fine; non ha punto di incontro. Colonne di `rides` (migrazione `2026_12_18_200000_add_virtual_fields_to_rides_table`): `type` (default `reale`), `virtual_platform`, `virtual_link`, `meeting_lat`/`meeting_lng` nullable. Metodi `Ride::isVirtual()` e `Ride::platformLabel()`. In lista e dettaglio la card del giro virtuale è viola (`.ride-virtual`) con la pillola «VIRTUALE · piattaforma» (`.ride-virtual-tag`) e, se c'è il link, il pulsante «Apri il link» (semplice collegamento esterno: nessun cookie né risorsa di terze parti). L'anteprima social (`RideMapPreview`) per i giri senza coordinate usa l'immagine di default.
- **Mappe con traccia** (v5): nel crea giro, se è selezionata una traccia GPX, una sola mappa mostra insieme il punto di incontro e il percorso; la lista dei giri e il dettaglio mostrano la mappa con la traccia e il pin con l'etichetta «Punto di incontro» (`ride-map.js`).
- **Annulla in modifica**: «Annulla» usa `history.back()` se il referrer coincide con l'indirizzo di ritorno, così Indietro non riporta alla pagina di modifica (dopo «Salva» il comportamento resta quello precedente).
- **Dati**: tabelle `rides` e `ride_user` (pivot con chiave primaria composta), modello `App\Models\Ride`. Test: `tests/Feature/RideTest.php`.
- **Punto di incontro**: se esistono punti predefiniti il form propone un menù di scelta, altrimenti la mappa libera (vedi [Punti di incontro](#punti-di-incontro)).
- **Mail**: alla creazione di un giro `CreateRide` invia `App\Notifications\NewRideCreated` (template `new_ride`) a tutti i soci attivi (`User::active()`) tranne l'organizzatore; quando un socio si iscrive da solo `Ride::toggleParticipation()` invia `App\Notifications\RideParticipantJoined` (template `ride_participant_joined`) all'organizzatore (non quando si toglie la partecipazione né se l'organizzatore è lo stesso utente). Gli invii sono in `try/catch` con `report()`: un errore SMTP non blocca la creazione né l'iscrizione. I testi sono in `App\Support\MailTemplates` (segnaposto `{giro}`, `{data_giro}`, `{organizzatore}`, `{partecipante}`), modificabili e disattivabili da Admin → Messaggi email (flag «attivo»). Senza cron né worker l'invio è sincrono: con molti soci la creazione del giro può rallentare.

## Commenti ai giri

- Nel dettaglio del giro (componente Livewire `RideComments`, tabella `ride_comments`) ogni utente approvato e verificato può commentare; i commenti sono di primo livello, salvo le risposte a un commento specifico (`parent_id`, annidabili).
- L'autore può modificare/eliminare il proprio commento entro 5 minuti dalla creazione e solo se non ha ricevuto risposte; dopo si congela (`RideComment::isFrozen()`, `User::canManageComment()`).
- Admin e moderatori possono modificare/eliminare qualsiasi commento in ogni momento. L'eliminazione di un commento elimina anche le sue risposte.
- Il messaggio "Giro concluso." (lista e dettaglio) è in rosso (`.ride-finished`).
- Divieto di link: la regola `App\Rules\NoUrl` (schemi `://`, `www.`, `mailto:`, domini con TLD comuni) è applicata a nome e descrizione del giro, commenti/risposte/modifiche e nome in registrazione. Nuovi input di testo libero devono usarla.
- Emoji: si possono scrivere/incollare direttamente (colonne `utf8mb4`) o scegliere dal selettore `<x-emoji-picker>` (Alpine `emojiPicker` in `resources/js/emoji-picker.js`, elenco `EMOJIS`), presente in nuovo commento, risposta e modifica.

## Profilo utente

- Registrazione: solo email e password. `users.name` è il nome mostrato nel sito: alla registrazione vale la parte locale dell'email, poi diventa «Nome Cognome» quando l'utente li compila.
- Pulsanti e navigazione (v4): nella home il box accessi ha, in ordine, «Crea Giro», «Prossimi Giri», «Storico Giri», «Area Personale», «Tessere CSI» (solo admin e presidente, v5) e, per l'admin, «Pannello Admin»; l'area personale ha «Modifica profilo», «Tessera Socio», «Le tue tracce GPX» (v5), «Scarica i miei dati» (se attivo) e «Indietro». «Tessera Socio» apre `/area-personale/tessera-socio` (route `account.membership-card`, vista `account/membership-card.blade.php`; dalla v5 mostra la tessera, vedi sotto). Tutti i pulsanti `.button-primary` hanno un'icona (`x-icona`) e il testo in maiuscolo via CSS (`app.css`), compresi quelli del menù, «Salta» e «Chiudi»; fa eccezione l'icona di «Avanti» della guida, il cui testo è scritto da `guida-sito.js`. «Indietro» (attributo `data-indietro`, gestito in `resources/js/app.js`) usa `history.back()` se si arriva da una pagina dello stesso sito, altrimenti il link di riserva (la home).
- **Tessera Socio CSI** (v5): `/area-personale/tessera-socio` mostra sempre il modello della tessera dell'anno corrente (fronte: sfondo del sito, logo CSI in alto a destra, foto del socio e immagine della tessera caricata se presente; retro: logo Napoli in Bike con bagliore e scritta napoliinbike.it; nessun nome sulla tessera). Admin e presidente caricano le immagini da «Tessere CSI» (`/area-personale/tessere-csi`, route `account.csi-cards`, `App\Livewire\Account\CsiCards`, elenco soci filtrato per anno). Tabella `csi_cards` (`user_id`, `year`, `image_path`, `uploaded_by`; migrazione `2026_12_18_150000`), modello `CsiCard`, file nel disco privato `local` in `csi-cards/{user}/{anno}/` (passano da `ImageProcessor`), serviti da `CsiCardImageController` (route `account.csi-card.image`). Il file si elimina con il record. Test: `CsiCardTest`. Privacy: l'immagine caricata può contenere dati personali (codice fiscale, data di nascita, scadenza del certificato): l'informativa deve citarla.
- **Tracce GPX** (v5): «Le tue tracce GPX» (`/area-personale/tracce-gpx`, route `account.gpx-tracks`, `App\Livewire\Account\GpxTracks`) è la libreria personale del socio: carica nome e file GPX (letto da `App\Services\GpxParser`, che salva percorso semplificato, distanza e dislivello), mappa con MOSTRA/NASCONDI MAPPA (una sola aperta alla volta, `trackPreview` in `ride-map.js`). Tabella `gpx_tracks` e colonna `rides.gpx_track_id` (migrazione `2026_12_18_190000`); file nel disco privato `local`; download protetto da `GpxTrackDownloadController` (`gpx-tracks.download` con throttle, `rides.gpx`). Le tracce possono rivelare luoghi sensibili (es. casa del socio): citarlo nell'informativa privacy. Test: `GpxTrackTest`.
- Area personale → «Modifica profilo» (`/area-personale/profilo`, route `profile.edit`, componente `App\Livewire\Account\Profile`): nome, cognome (senza link), foto profilo, data di nascita (facoltativa, scelta con tre menu a tendina giorno/mese/anno; età 10–110; agli altri soci e nella scheda/tabella admin si mostra solo l'età, calcolata automaticamente e non memorizzata), peso in kg (20–300), link Strava (solo `https://…strava.com/…` o `https://strava.app.link/…`), telefono. Tutti facoltativi.
- **Nickname**: campo facoltativo e univoco (max 50 caratteri, senza link; colonna `users.nickname`, migrazione `2026_12_10_150000_add_nickname_to_users_table`). `User::publicName()` restituisce il nickname se presente, altrimenti il nome mostrato: va usato ovunque compaia il nome pubblico (giri, partecipanti, commenti, foto, card della Squadra `membro-card`). Il nickname è un dato mostrato pubblicamente: l'informativa privacy lo deve citare.
- Colonne in `users` (migrazione `2026_12_05_210000_add_profile_fields_to_users_table`, da consegnare anche come SQL): `first_name`, `last_name`, `avatar_path`, `weight`, `strava_url`, `phone`; la colonna `age` è sostituita da `birth_date` (date, nullable) dalla migrazione `2026_12_07_094000_replace_age_with_birth_date_in_users_table` (da consegnare anche come SQL; i valori di `age` esistenti non sono convertibili e vanno persi). L'età è un accessor del modello `User` (`$user->age`).
- Foto profilo: `ImageProcessor` come le foto dei giri, in `avatars/{id}` sul disco `public`; la sostituzione o la rimozione elimina il file precedente.
- Pagina Squadra (slug `squadra`, vista `pages/team.blade.php`, gestita nella route `pages.show`): card dei soci attivi (approvati e con email verificata) in ordine alfabetico per nome (poi cognome), con foto, nome, ruolo, email (sotto il ruolo, centrata e con a capo sicuro, senza etichetta), telefono, età, peso e link Strava. Solo soci loggati.
- La guida al sito (`<x-guida-sito>`) va aggiornata a ogni nuova funzione visibile (ultimo aggiornamento: profilo, condivisione, foto, Eventi e Gare).
- Pannello admin: `Utenti` modifica tutti i campi (nome mostrato, email, nuova password opzionale, ruolo, date di approvazione e verifica email, nome, cognome, data di nascita, peso, Strava, telefono, foto profilo: campo `avatar_path` con `saveUploadedFileUsing` → `ImageProcessor`; il file vecchio si elimina in `EditUser::handleRecordUpdate`, la X lo rimuove); `Giri` ha i gestori relazione Partecipanti (aggiungi/rimuovi), Commenti (modifica/elimina) e Foto (elimina). Eliminando un utente si eliminano anche i file delle sue foto e del suo avatar (`User::booted`). Per notificare l'approvazione via email usare l'azione «Approva» dall'elenco (la data nel form non invia email). Ogni nuova colonna o funzione va esposta anche nel pannello admin.

- Pagina Società (slug `societa`, vista `pages/society.blade.php`, pubblica): testo della pagina e diagramma «Direttivo» con le card `<x-membro-card>` (le stesse della Squadra): presidente in alto (se manca, card «Da nominare») e consiglieri sotto in ordine alfabetico. Agli ospiti le card mostrano solo foto, nome e carica; email, telefono, età, peso e Strava solo ai loggati. Il presidente si assegna dal pannello admin (ruolo `presidente`); ne viene mostrato uno solo. Il ruolo e le card sono visibili solo per utenti attivi (approvati e con email verificata, `User::scopeActive`).

- Immagini delle pagine: tabella `page_images` (`page_id`, `path`, `caption`, `position`; migrazione `2026_12_05_240000_create_page_images_table`), modello `PageImage`, relazione `Page::images()`. Nel pannello (Pagine e menù → Modifica) il Repeater «Immagini» permette di aggiungere, riordinare ed eliminare più immagini, ognuna con la sua intestazione (disco `public`, cartella `pages/`, PNG/JPG/WebP max 10 MB, ottimizzate da `ImageProcessor` come ogni immagine del sito: ricodificate in WebP, la trasparenza resta). Componente `<x-pagina-immagini>` (figure con intestazione sopra l'immagine) in `pages/show`, `society` e `team`; eliminando immagine o pagina i file vengono rimossi. Pagina «Completini» (slug `completino`, solo loggati): per aggiungere il completino 2027 basta aggiungere un'immagine con intestazione «Completino 2027». Immagine iniziale «Completino 2026» = `pages/completino-2026.png` (copia in `doc/logo/completino2026/completino-2026.png`). Regola: ogni contenuto mostrato in una pagina deve essere modificabile dal pannello admin, non scritto nelle viste.

- Regola immagini: ogni immagine caricata, ovunque (sito e pannello admin), passa da `ImageProcessor` (WebP, niente EXIF, varianti). Limite di upload unico `ImageProcessor::MAX_SIZE_KB` = 10 MB: vale solo in caricamento, l'originale non viene conservato.

## Condivisione e foto dei giri

- Nel dettaglio giro: icona di condivisione `<x-condividi>` (come fantasiedartista) accanto alla difficoltà; apre il dialog nel layout (`resources/js/condividi.js`: Facebook, Instagram, TikTok, WhatsApp, Telegram, X, Pinterest, copia link; sul touch usa la condivisione nativa). Il link punta a `rides.show`.
- Anteprima di condivisione: agli ospiti e ai crawler `rides.show` risponde (middleware `RideSharePreview`, eseguito prima di `auth`) con una pagina minimale `rides/share-preview.blade.php`, non indicizzabile (`noindex` + `X-Robots-Tag`), con `og:title` = nome del giro e `og:image` = mappa del punto di incontro, poi reindirizza al login (`url.intended` riporta al giro dopo l'accesso). Non espone organizzatore né partecipanti.
- Immagine `rides.preview` (`/giri/{ride}/anteprima.jpg`): `App\Services\RideMapPreview` compone con GD 1200x630 le tile di `tile.openstreetmap.org` (zoom 16, segnaposto, attribuzione © OpenStreetMap), la mette in cache in `storage/app/private/ride-previews/{id}-{hash coordinate}.jpg` e la elimina con il giro; se le tile non sono raggiungibili ripiega su `images/og-default.png`. Le tile sono scaricate dal server, il visitatore non contatta terzi.
- Immagine predefinita di condivisione: `public/images/og-default.png` (1200x630, sfondo `#0f141b` del tema scuro, logo con alone chiaro come nel tema scuro), usata da tutte le pagine senza immagine propria con `twitter:card=summary_large_image`.
- Foto: tabella `ride_photos` (`ride_id`, `user_id`, `path`), modello `RidePhoto`, componente Livewire `RidePhotos`. File su disco `public` in `ride-photos/` (in produzione `PUBLIC_DISK_ROOT`, vedi Deploy). JPG/PNG/WebP, max 10 MB ciascuna, max 20 per giro (`RidePhotos::MAX_PER_RIDE`). Elaborazione con `App\Services\ImageProcessor` (copiato da fantasiedartista): validazione del contenuto, ridimensionamento a 2000 px, ricodifica in WebP senza EXIF, varianti 240/480/960 px (le miniature usano la 480).
- Chi aggiunge (anche a giro concluso): organizzatore, partecipanti, moderatori, admin (`User::canAddRidePhotos`). Chi elimina: autore, moderatori, admin (`canManagePhoto`). Eliminando il giro o la foto i file vengono rimossi.
- Galleria: griglia di miniature con lightbox Alpine (frecce, Esc, scorrimento con tastiera).
- Rilascio: la migrazione `2026_12_05_200000_create_ride_photos_table` va consegnata anche come SQL; `upload_max_filesize` e `post_max_size` del server devono essere ≥ 10 MB; serve l'estensione PHP GD con WebP.
## Notizie dal ciclismo

- Componente `<x-news-ciclismo>` (`resources/views/components/news-ciclismo.blade.php`), mostrato in home subito sotto «Giri in programma» (e agli ospiti sotto il box di accesso) e nell'area personale sotto la pulsantiera.
- Dati: `App\Support\CyclingNews::latest()` legge in parallelo i feed RSS attivi della tabella `news_feeds` (RSS 2.0 e Atom; di default Cicloweb, Bikeitalia, Cyclinside, tutti italiani), li unisce per data decrescente e tiene al massimo 10 notizie (`MAX_ITEMS`). Cache 30 minuti (5 se nessun feed risponde); un feed non raggiungibile viene ignorato e la sezione sparisce se non c'è nulla. Solo titolo, fonte e data, link al sito originale (`noopener`). Le fonti si gestiscono dal pannello admin, voce «Feed notizie» (`NewsFeedResource`: aggiungi, modifica, attiva/disattiva, elimina, riordina); ogni salvataggio svuota la cache (`NewsFeed::booted`). La migration `2026_12_05_180000_create_news_feeds_table` inserisce i tre feed iniziali: al rilascio va consegnata anche come SQL (tabella + INSERT). Nei test le richieste reali sono bloccate (`Http::preventStrayRequests()` in `tests/TestCase.php`).

## Sponsor

- Tabella `sponsors` (`name`, `url`, `logo_path`, `position`, `is_active`; migrazione `2026_12_10_100000_create_sponsors_table`, che inserisce anche la voce di menù pubblica «Sponsor» in `pages` con `route_name` `sponsors.index`), modello `Sponsor` (scope `visible()`, registro azioni con `RecordsAdminActions`; sostituendo o eliminando lo sponsor il logo e le varianti vengono rimossi con `ImageProcessor::delete`).
- Pannello admin: risorsa «Sponsor» (`App\Filament\Resources\Sponsors`) con nome, link, logo (caricato tramite `ImageProcessor`, cartella `sponsors/`), interruttore «Visibile sul sito» e riordino col trascinamento.
- Sito: pagina pubblica `/sponsor` (`resources/views/sponsors/index.blade.php`, nella sitemap tramite `pages`) e riquadro `<x-sponsor-box>` in home subito sotto le notizie dal ciclismo, mostrato solo se esiste almeno uno sponsor attivo. Solo loghi, con `alt` uguale al nome dello sponsor; i link si aprono in una nuova scheda con `rel="sponsored noopener noreferrer"`. Il glow al passaggio del mouse o al focus da tastiera è in `app.css` (`.sponsor-logo`): loghi in scala di grigi con sottile contorno chiaro (leggibili anche se scuri) dentro tessere scure a griglia, di 15 x 10 rem, uguali in tema chiaro e scuro; quello attivo si accende: colori originali su un bagliore soffuso (gradiente radiale), leggero sollevamento e alone sottile; i loghi vanno quindi caricati con sfondo trasparente e testi/colori leggibili su fondo scuro; con `prefers-reduced-motion` non c'è movimento; sui dispositivi senza mouse (`hover: none`, mobile) i loghi si accendono a turno da soli ogni 8 secondi, perché il passaggio non esiste.
- Rilascio: la migrazione va consegnata anche come SQL (tabella `sponsors` e riga della pagina «Sponsor»); `public_html/storage/sponsors` deve essere scrivibile. Nessun cookie né risorsa di terzi: i loghi sono serviti dal sito e i link esterni non tracciano.

### Riquadro «Scopri il sito» in home

- Componente `<x-pagine-box>` (`resources/views/components/pagine-box.blade.php`) in home, subito prima delle notizie dal ciclismo: una card per ogni voce del menù hamburger (`config('menu.main')` più `Page::menuItems()`, quindi le pagine riservate compaiono solo dopo il login). Il menù «i» (pagine legali) è escluso.
- Icona e breve descrizione di ogni card sono in `config/menu.php`, chiave `cards`, indicizzate per slug della pagina (attenzione: lo slug dei completini è `completini`); «Eventi» e «Gare» descrivono appuntamenti in tutta Italia (senza implicare la partecipazione della squadra). Le pagine non elencate usano l'icona `info` e nessuna descrizione. La chiave facoltativa `intro` (usata da Completini) è mostrata come paragrafo nel riquadro in alto della pagina `pages.show`, sotto il titolo.
- Stili in `app.css` (`.pagine-grid`, `.pagina-card`), tessere scure come quelle degli sponsor. Nessun cookie né risorsa di terzi.

## Contattaci

- Pagina pubblica `/contattaci` (rotta `contact.show`, componente Livewire `App\Livewire\ContactForm`, vista `livewire/contact-form.blade.php`), voce di menù «Contattaci» subito dopo «Sponsor» (inserita dalla migrazione `2026_12_10_110000_create_contact_messages_table` in `pages` con `route_name` `contact.show`). Stile e struttura riprendono il modulo del progetto Fantasie d'artista: nome, email, oggetto, messaggio, campo trappola anti-bot, limite di 3 invii l'ora per IP e casella obbligatoria dell'informativa privacy.
- Oggetti selezionabili in `ContactMessage::SUBJECTS`; `/contattaci?oggetto=sponsor` apre il modulo con l'oggetto già scelto. Se l'utente è loggato, nome ed email sono precompilati.
- Ogni messaggio viene salvato nella tabella `contact_messages` (nome, email, oggetto, testo, `read_at`; l'indirizzo IP non viene salvato) e inviato per email a `config('mail.contact_address')` (variabile `MAIL_CONTACT_ADDRESS`, predefinito `info@napoliinbike.it`; in locale arriva in Mailpit). L'email usa il template `contact_form` (modificabile in «Messaggi email» del pannello) e ha come «Rispondi a» l'indirizzo di chi ha scritto.
- Pannello admin: risorsa «Messaggi ricevuti» (`App\Filament\Resources\ContactMessages`), solo admin, con badge dei messaggi da leggere; «Leggi» apre il messaggio e lo segna come letto; si possono segnare più messaggi come letti o eliminarli (l'eliminazione finisce nel Registro Azioni). I messaggi vanno eliminati quando non servono più (dati personali: conservarli solo il tempo necessario a rispondere).
- Richiami al modulo: pagina Sponsor, riquadro sponsor in home («Vuoi diventare sponsor? Contattaci») e footer di tutte le pagine.
- Rilascio: la migrazione va consegnata anche come SQL (tabella `contact_messages` e riga della pagina «Contattaci»). Verificare la consegna delle mail dal server di produzione. L'informativa privacy va aggiornata con il trattamento dei dati inviati dal modulo (nome, email, messaggio; finalità: rispondere alla richiesta).

## Punti di incontro

- Tabella `meeting_points` (`name`, `description` facoltativa, `lat`, `lng` decimali, `position`, `is_active`; migrazione `2026_12_10_160000_create_meeting_points_table`), modello `App\Models\MeetingPoint` (scope `visible()` = attivi in ordine, `mapUrl()`, registro azioni con `RecordsAdminActions`: `meeting_point.created/updated/deleted`).
- Pannello admin: risorsa «Punti di incontro» (`App\Filament\Resources\MeetingPoints`): nome, descrizione breve, interruttore «Proposto agli utenti», riordino col trascinamento. La posizione si sceglie su una mappa con ricerca indirizzo (vista `resources/views/filament/forms/meeting-point-map.blade.php`, funzione Alpine `adminPointMap` in `resources/js/ride-map.js`): il clic sulla mappa o la scelta di un risultato Nominatim valorizzano i campi Latitudine e Longitudine, che restano modificabili e spostano il segnaposto. Gli script e gli stili Leaflet sono nell'entry Vite `resources/js/admin-map.js`, caricata dal render hook `HEAD_END` di `AdminPanelProvider` solo nelle pagine `admin/meeting-points/*`.
- Form del giro (`CreateRide`, `meeting_point_id`): se esiste almeno un punto attivo compare un menù con i punti predefiniti e la voce «Altro punto: lo scelgo sulla mappa»; scegliere un punto imposta `meeting_lat`/`meeting_lng` e sposta la mappa (evento `meeting-point-selected`, metodo `goTo`); un clic sulla mappa azzera la scelta. Senza punti il form funziona come prima. Il giro salva comunque solo le coordinate (nessun legame con il punto, che si può modificare o eliminare senza effetti sui giri).
- Mobile: ricerca indirizzo e pulsante «Cerca» (`.ride-search`) sono in colonna sotto i 640 px.
- Rilascio: la migrazione va consegnata anche come SQL; i punti creati in locale si esportano con un SQL ripetibile (`02-punti-incontro-dati.sql` nel rilascio v3: 4 punti). Nessun cookie né risorsa di terzi nuova (Leaflet e Nominatim sono già usati nel form del giro; l'indirizzo cercato è inviato a Nominatim). Test: `tests/Feature/MeetingPointTest.php`.

## Guida al sito

- Stile di fantasiedartista: invito «Ti serve una mano?» dopo 5 secondi (solo in home e area personale, una volta per visita: `sessionStorage` chiave `guida-sito`) e tour a passi con evidenziazione. Componente `<x-guida-sito>` (passi per zona: home, area personale, sito), script `resources/js/guida-sito.js`, stili `.guide-*`.
- I passi puntano agli elementi con `data-tour="..."` (box della home, giri, notizie, pulsanti dell'area personale, link Area personale/Registrati nel menu); i passi il cui elemento manca vengono saltati. Il tour si riavvia dal link «Guida al sito» nel footer. Per aggiungere un passo: attributo `data-tour` sull'elemento + voce in `guida-sito.blade.php`.

## Sitemap e robots

- `/sitemap.xml` (`SeoController::sitemap`): home e pagine statiche visibili (senza `route_name`, quindi esclusi lo Storico Giri e le pagine nascoste), con `lastmod`. I giri, l'area personale e il login non sono pubblici e non compaiono.
- `/robots.txt` (`SeoController::robots`) è generato dalla rotta: indica la sitemap e blocca admin, area personale, giri, storico, accedi, registrati. Il file statico `public/robots.txt` è stato rimosso: al rilascio non va ricreato né lasciato in `public_html` (altrimenti coprirebbe la rotta).

## Eventi e Gare 2027

- Pagine pubbliche `/eventi` (`events.index`) e `/gare` (`races.index`), viste `resources/views/calendar/*.blade.php` che usano `<x-calendario :calendario="Classe::class">` (scheda singola in `<x-calendario-voce>`). Due viste, scelte con `?vista=mesi` (senza parametro: per regione): per regione («Più regioni» in testa, poi le regioni vicine `Calendario::REGIONI_VICINE` con badge «Vicino a noi», poi ordine alfabetico) e per mese. Filtri rapidi per tipo (es. «Campionato nazionale CSI») e ricerca lato client (`resources/js/calendario.js`, attributi `data-cal-*`); link esterni con `rel="noopener noreferrer"`.
- Dati statici in `app/Support/Calendario/` (`EventiAmatoriali`, `GareAgonistiche`, base `Calendario`). Riga: `[dal|null, al|null, nome, luogo, provincia, regione, tipo, confermata, info|null, link|null]`. `confermata=false` mostra il badge «Data da confermare»; con `dal` null la voce finisce nella sezione «Date da definire». Le Gare includono i campionati nazionali UISP e CSI (calendario CSI ciclismo aggiornato al 16 dicembre 2026; fonte: centrosportivoitaliano.it/eventi/campionatinazionali2027; tre titoli senza data: Cicloturismo Strada, Strada Seconda Serie, MTB XC).
- Per aggiornare: modificare l'elenco nella classe e verificare le date sui siti degli organizzatori. Fonti: UISP, Cyclonline, Velunite, maratona.it, ARI, calendario UCI. Le randonnée ARI 2027 sono ancora poco pubblicate.
- Le pagine Eventi/Gare sono nella tabella `pages` con `route_name`; `/pagine/eventi` reindirizza a `/eventi`.

## Grandi Giri

- Pagine pubbliche: `/grandi-giri` (`grandi-giri.index`, tre schede), `/grandi-giri/{giro}` (`grandi-giri.giro`, edizioni per anno, dalla più recente) e `/grandi-giri/{giro}/{anno}` (`grandi-giri.edizione`, dati generali, evidenza e elenco tappe con riposi, fonti). Controller `GrandiGiriController`, viste `resources/views/grandi-giri/`; giro o anno inesistenti danno 404.
- Dati statici in `config/grandi_giri.php`, per slug (`giro-d-italia`, `tour-de-france`, `vuelta-a-espana`): nome, sito, descrizione, `edizioni[anno]` con numero, dal, al, partenza, arrivo, km, dislivello, sintesi, `evidenza` (titolo, testo, numero tappa), link, fonti e `tappe`. Tappa: `[numero|null, data, partenza, arrivo, km, tipo, difficoltà 1-5|null, nota|null]` (numero null = giorno di riposo). Disponibili il Giro d'Italia 2027 (tappa 8 Trasacco–Napoli evidenziata) e il Tour de France 2027 (114ª edizione, 2–25 luglio, 3.479 km, 53.450 m di dislivello, 21 tappe e 3 riposi; fonte letour.fr); la Vuelta ha `edizioni => []` e mostra «arriveranno a breve» (percorso 2027 non ancora pubblicato). Per aggiungere un anno basta una nuova voce in `edizioni`.
- Chiave facoltativa `dislivelli` nell'edizione (numero tappa => metri): mostrata come tag «Dislivello N m» sulla tappa (`edizione.blade.php`). Tour: tutte le 21 tappe (somma 53.450 m); Giro 2027: solo tappe 1, 2, 3 e 16, perché per le altre il dato è solo nei grafici delle altimetrie.
- Grafica: banner a tutta larghezza per i tre giri (`resources/views/components/giro-hero.blade.php`, stili `.giro-*` in `app.css`) con emblema SVG originale e colore del giro (rosa Giro, giallo Tour, rosso Vuelta); le pagine giro ed edizione seguono lo stesso stile. I loghi ufficiali sono marchi registrati e non sono usati: servirebbe l'autorizzazione dei titolari.
- Voce di menù «Grandi Giri» (dopo «Gare») creata dalla migrazione `2026_12_19_100000_add_grandi_giri_page`, card in `config/menu.php` > `cards`. La migrazione `2026_12_19_110000_remove_storico_giri_page` elimina «Storico Giri» dal menù hamburger (la pagina `/storico-giri` e il pulsante in home restano). Rilascio: SQL `05-grandi-giri-e-menu.sql` in v6. Test: `tests/Feature/GrandiGiriTest.php`.

### Pagine riservate (`pages.login_required`)

Squadra, Completino e Storico Giri sono visibili nel menu e raggiungibili solo da loggati (`/pagine/{slug}` rimanda al login). Flag modificabile dal pannello admin («Solo per utenti loggati»). La sitemap elenca solo pagine visibili e non riservate. Il saluto «Ciao, nome» è presente solo nel riquadro della home, non nell'header.
## Pagine legali e menù «i»

- Pagine `privacy`, `cookie-policy`, `termini-e-condizioni` (`Page::LEGAL_SLUGS`): create dalle migrazioni, modificabili dal pannello Pagine. Compaiono nel menù «i» dell'header e nel footer (`Page::legalItems()`, unite a `config/menu.php` > `legal`), non nel menù principale. Se nascoste dall'admin spariscono dal menù.
- **Da completare:** i testi indicano come titolare «Napoli in Bike, Napoli» con email `info@napoliinbike.it`: inserire i dati reali del titolare (nome, indirizzo) dal pannello Pagine.
- Registrazione: casella obbligatoria «ho letto l'informativa e i termini e acconsento al trattamento dei dati»; la data e' salvata in `users.privacy_accepted_at` (visibile nel pannello admin). I soci gia' registrati hanno il campo vuoto.

## Tracciamento (Google Tag Manager)

- Pagina admin **Tracciamento (GTM)** (solo admin, `/admin/tracciamento`): interruttore + ID contenitore `GTM-XXXXXXX`, salvati nella tabella `site_settings` (chiave/valore, modello `SiteSetting`, cache).
- GTM si carica **solo dopo il consenso** del visitatore dal banner cookie (`cookie-consent.js`, scelta in localStorage `nib-consenso` valida ~6 mesi). Se il tracciamento e' spento, banner e link «Gestisci cookie» (footer) non compaiono.
- `SecurityHeaders` estende la CSP ai domini Google solo con tracciamento attivo.
- Pagina `cookie-policy` creata dalla migrazione, modificabile dal pannello Pagine.

## Template email
Tutte le email del sito (notifiche e mailable markdown) usano i template pubblicati in `be/resources/views/vendor/mail` e `vendor/notifications/email.blade.php`: logo in testa (`asset('images/logo.png')`, URL assoluto basato su `APP_URL`), pulsanti e link nel blu del brand, footer con nome sito, link e «© anno Napoli in Bike. Tutti i diritti riservati.». Le stringhe di sistema (saluto, testo sotto il pulsante) sono tradotte in `be/lang/it.json`. Per una nuova email usare `MailMessage` o `<x-mail::message>` senza creare layout propri. Test: `tests/Feature/MailTemplateTest.php`. In produzione `APP_URL` deve essere il dominio reale, altrimenti il logo non si carica.

## Menu dell'header
Le voci si aggiungono in `be/config/menu.php`: `main` per il menu principale e `legal` per il menu «i» (mostrato solo se non vuoto). Formato: `['label', 'route', 'params'?, 'active'?]`.

**Pagine del sito (menu hamburger)**: tabella `pages` (titolo, slug, contenuto, posizione, visibilità; modello `App\Models\Page`), create dalla migrazione `2026_12_05_140000_create_pages_table` con Società, Eventi, Squadra, Completino. Le voci visibili vengono accodate a `main` di `config/menu.php` (`Page::menuItems()`, ordinate per `position`; se il DB non risponde il menu resta senza di esse). Le pagine con `route_name` valorizzato (Storico Giri) puntano a una rotta e non hanno contenuto proprio. URL `/pagine/{slug}` (rotta `pages.show`, vista `resources/views/pages/show.blade.php`): senza contenuto mostra «Resta connesso, arriverà a breve.»; pagine nascoste o inesistenti danno 404. Nel pannello admin «Pagine e menù» (`App\Filament\Resources\Pages\PageResource`) si creano, modificano (titolo, indirizzo, visibilità, contenuto con editor ricco), eliminano e si riordinano col trascinamento (`reorderable('position')`): l'ordine della tabella è l'ordine del menu. Test: `tests/Feature/PagesTest.php`. Al rilascio la migrazione crea le pagine iniziali.

## Autenticazione
Registrazione con **approvazione admin**: il nuovo iscritto (ruolo `user`) ha `users.approved_at` nullo e non può accedere finché un amministratore non lo approva (il login lo rifiuta con un messaggio dedicato). Dopo la registrazione si viene portati al login con un avviso; la mail di verifica parte comunque. Gli utenti esistenti alla migrazione e l'admin del seeder sono approvati. Gestione nel pannello Filament, voce **Utenti** (`be/app/Filament/Resources/Users`): elenco filtrato di default sugli «In attesa» con badge del conteggio nel menu, azioni Approva (singola e multipla), Revoca, Vedi, Modifica (nome, email) e Elimina (non per sé stessi né per gli admin). All'approvazione l'utente riceve la mail `App\Notifications\UserApproved`. Metodi del modello: `isApproved()`, `approve()`, `revokeApproval()`. **Avviso agli admin**: quando un utente non approvato verifica l'email (evento `Verified`, listener in `AppServiceProvider`) gli utenti con ruolo `admin` ricevono `App\Notifications\NewUserToApprove` (template `new_user_to_approve`, modificabile in «Messaggi email», link alla scheda utente nel pannello). **Sospensione**: colonna `users.suspended_at` (migrazione `2026_12_09_220000_add_suspended_at_to_users_table`), metodi `isSuspended()`, `suspend()`, `reinstate()`; azioni «Sospendi»/«Riattiva» nell'elenco Utenti (non su admin né su sé stessi, audit `user.suspended`/`user.reinstated`). Il sospeso non può accedere (Login) e il middleware `BloccaUtentiNonAttivi` (gruppo `web`) chiude subito la sessione di chi è sospeso o non approvato (esclusi gli admin); `User::active()` e `Newsletter::recipients()` escludono i sospesi. Un utente eliminato perde la sessione alla richiesta successiva perché il guard non trova più l'id. Test: `tests/Feature/UserApprovalTest.php`.

Componenti Livewire in `be/app/Livewire/Auth`: registrazione (nome, email, password con conferma), login, recupero e reset password, verifica email. Ruoli Spatie `admin` e `user` (ogni nuovo iscritto riceve `user`); l'admin è creato dal seeder con `ADMIN_EMAIL`/`ADMIN_PASSWORD` di `be/.env`. Dopo il login si arriva alla home (`Login` usa `redirectIntended(route('home'))`: se l'utente arrivava da un link, per esempio il dettaglio di un giro condiviso, torna lì); l'area personale (`/area-personale`) richiede login ed email verificata. **Verifica email**: il link scade dopo 24 ore (`config/auth.php`, `verification.expire` = 1440). Nell'elenco admin Utenti l'azione «Reinvia verifica email» (`UsersTable`, visibile se l'email non è verificata) rilegge l'utente dal database e invia un link nuovo all'indirizzo aggiornato: l'admin può correggere a mano l'email prima del reinvio. Password: minimo 10 caratteri con lettere, numeri e simboli.

## Piano di sviluppo e stato delle attività
### Fatto
- Base: header (solo scritta «Napoli in Bike», grande), footer, tema chiaro/scuro, home con logo trasparente e pulsanti Accedi/Registrati, template email con logo e footer, Docker, login/registrazione, area personale vuota, pannello Filament, pagine di errore, test di base.
- Pannello admin: link «← Torna al sito» nella barra superiore (hook `USER_MENU_BEFORE` in `AdminPanelProvider`), tema Filament `be/resources/css/filament/admin/theme.css` (regole mobile: pulsanti a tutta larghezza, modali e menù contenuti nello schermo, aree di tocco da 44px) e avatar con foto profilo o iniziali generate in locale (`App\Support\InitialsAvatarProvider`). Il tema ha bisogno di `vendor/` di Filament: il servizio `node` di Docker lo monta (volume `vendor`), quindi `docker compose exec node npm run build` funziona normalmente.
- Profilo utente: la nuova foto caricata mostra subito l'anteprima, prima di «Salva profilo».
- Rilascio v6 (Grandi Giri, calendari Eventi/Gare, riquadro «Scopri il sito» in home) **in produzione dal 2026-12-19**, pacchetto in `rilascio/nib-v6/` (istruzioni nel `LEGGIMI.md`): tipo incrementale senza `vendor/` (`napoliinbike.zip` di 23 file: `app`, `config`, `database`, `resources`, `routes`; `public_html.zip` di 19 file: nuova `build/`) più SQL ripetibile `05-grandi-giri-e-menu.sql` (2 migrazioni: voce «Grandi Giri» e rimozione di «Storico Giri» dal menù), provato due volte e con rollback su MariaDB 10.11 temporaneo. Nessuna nuova variabile `.env`; `composer audit --locked` e `npm audit` a 0; 162 test verdi. Dettagli in [Riquadro «Scopri il sito» in home](#riquadro-scopri-il-sito-in-home), [Eventi e Gare 2027](#eventi-e-gare-2027) e [Grandi Giri](#grandi-giri).
- Rilascio v5 (Tessera Socio CSI, tracce GPX, mappe nei giri, giri virtuali) **in produzione dal 2026-12-18**, pacchetto in `rilascio/nib-v5/` (istruzioni nel `LEGGIMI.md`): tipo incrementale senza `vendor/` (`napoliinbike.zip` con `app`, `database`, `resources`, `routes`; `public_html.zip` con nuova `build/` e `images/csi-logo.webp`) più SQL ripetibile `04-tessere-tracce-giri-virtuali.sql` (3 migrazioni: `csi_cards`, `gpx_tracks`, campi virtuali e coordinate nullable in `rides`), provato due volte e con rollback su MariaDB 10.11 temporaneo. Nessuna nuova variabile `.env`; `composer audit --locked` e `npm audit` a 0; 158 test verdi. Dettagli in [Giri](#giri) e [Profilo utente](#profilo-utente).
- Rilascio v4 (home e pulsanti, Tessera Socio, reinvio verifica email, aggiornamenti di sicurezza) **in produzione dal 2026-12-18**, pacchetto in `rilascio/nib-v4/` (istruzioni nel `LEGGIMI.md`): tipo completo con `vendor/`, nessuna migrazione né SQL, nessuna nuova variabile `.env`. `composer update` ha chiuso 41 avvisi di sicurezza (`laravel/framework` 13.48, `filament` 5.12.6, `livewire` 4.4.13, `guzzle` 8.8.1, `symfony` 8.2.2, `spatie/laravel-permission` 8.6.5). 142 test verdi. Dettagli in [Autenticazione](#autenticazione), [Giri](#giri) e [Profilo utente](#profilo-utente).
- Rilascio v3 (nickname, mail sui giri, punti di incontro) **in produzione dal 2026-12-10**, pacchetto in `rilascio/nib-v3/` (istruzioni nel `LEGGIMI.md`); **delta v3 in produzione il 2026-12-10** (`rilascio/nib-v3/delta/`: `03-informativa-privacy.sql` con REPLACE ripetibile sul testo di produzione e `napoliinbike-delta.zip` con la guida al sito aggiornata); **delta 2 v3 in produzione il 2026-12-11** (`rilascio/nib-v3/delta2/`: solo codice, nessun SQL; anteprima di condivisione dei giri, vedi [Condivisione e foto dei giri](#condivisione-e-foto-dei-giri)); **delta 3 v3 in produzione il 2026-12-14** (`rilascio/nib-v3/delta3/`: solo asset in `public_html/build`; blocco delle mappe su touch, vedi [Giri](#giri)). Dettaglio v3: tipo completo con `vendor/`, SQL incrementale ripetibile `01-nickname-e-punti-incontro.sql` (+ `02-punti-incontro-dati.sql` con i 4 punti) provato due volte e con rollback su MariaDB 10.11 temporaneo; aggiornati `guzzlehttp/guzzle` 8.6.5 e `psr7` 3.6.1 (`be/composer.lock`, da committare se non già fatto). 140 test verdi. Dettagli in [Punti di incontro](#punti-di-incontro), [Giri](#giri) e [Profilo utente](#profilo-utente).
- Rilascio v2 (Sponsor e Contattaci) **in produzione dal 2026-12-10**, pacchetto in `rilascio/nib-v2/` (istruzioni nel `LEGGIMI.md`): SQL ripetibile `01-sponsor-e-contattaci.sql` provato due volte e con rollback su MariaDB 10.11 temporaneo, ZIP del codice senza `vendor/`, `build/` e loghi sponsor. Build asset fuori dal volume: nella copia isolata nel container `node` serve copiare anche `vendor/filament` (il tema admin lo importa). Da fare dopo il rilascio: aggiornare l'informativa privacy per il modulo Contattaci.
- Voci del pannello admin da portare da fantasiedartista, in ordine: 1 Registro Azioni (fatto), 2 Ordine del menù (fatto), 3 Manutenzione (fatto), 4 Documenti Legali (fatto), 5 Messaggi email (fatto), 6 Avvisi (fatto, con export dati del socio), 7 Registro Consensi (fatto), 8 Invia mail agli iscritti (fatto). Ogni step si approva prima di partire e ha test, SQL di rilascio e voce nel manuale.
- **Registro Azioni** (`App\Filament\Resources\AuditLogs`, tabella `audit_logs`, migrazione `2026_12_09_160000_create_audit_logs_table`): elenco di sola lettura per l'admin con filtro per azione. Lo alimenta il trait `App\Models\Concerns\RecordsAdminActions` (usato da `User`, `Ride`, `Page`, `NewsFeed`): registra creazione, modifica ed eliminazione fatte da un admin, salvando solo i nomi dei campi modificati e mai i valori; non registra le azioni di non admin né le modifiche dell'admin al proprio profilo. Approvazione e revoca diventano `user.approved` e `user.approval_revoked`; il cambio ruoli è registrato da `EditUser`. Nuove azioni: `AuditLog::record()` e voce in `AuditLogsTable::ACTIONS`. Migrazione inclusa nell'SQL della v1 (in produzione). Test: `tests/Feature/AuditLogTest.php`.
- **Ordine del menù** (`App\Filament\Pages\OrdineMenu`, solo admin): le voci del menù laterale si riordinano col trascinamento; l'ordine è un elenco di chiavi nella riga `admin_menu_order` di `site_settings` (`App\Support\MenuAdmin`) e lo applica `App\Filament\OrderedNavigationManager`, sostituito a quello di Filament in `AppServiceProvider::register()`. Le voci non presenti nell'elenco (nuove) seguono in coda nell'ordine predefinito. Il pulsante «Ripristina ordine predefinito» cancella l'impostazione. Entrambe le azioni finiscono nel Registro Azioni (`menu.reordered`, `menu.reset`). Nessuna migrazione. Test: `tests/Feature/AdminMenuOrderTest.php`.
- **Manutenzione** (`App\Filament\Pages\Manutenzione`, solo admin): azioni «Attiva manutenzione» (messaggio e ritorno previsto facoltativi) e «Disattiva manutenzione» (con opzione di svuotare cache applicativa e viste). Lo stato è un file flag `storage/framework/manutenzione.json` (`App\Support\Manutenzione`), indipendente dal database. Il middleware `ModalitaManutenzione` (gruppo `web`, in `bootstrap/app.php`) mostra a visitatori e soci la vista `manutenzione.blade.php` con HTTP 503; restano liberi gli admin, `/admin/*`, Livewire e `/up`. Azioni registrate nel Registro Azioni (`maintenance.enabled`, `maintenance.disabled`). Nessuna migrazione. Test: `tests/Feature/ManutenzioneTest.php`.
- **Documenti Legali** (`App\Filament\Pages\DocumentiLegali`, solo admin): elenca le pagine con slug in `Page::LEGAL_SLUGS` (privacy, cookie-policy, termini-e-condizioni) con stato di pubblicazione e data di aggiornamento, e apre la pagina di stampa `admin.documenti.stampa` (`AdminDocumentPrintController`, vista `documenti-stampa.blade.php`, route `/admin/documenti/{slug}/stampa`, slug `tutti` per tutti i documenti; solo ruolo admin) da salvare in PDF con il browser. Il testo si modifica da «Pagine e menù». Nessuna migrazione. Test: `tests/Feature/DocumentiLegaliTest.php`.
- **Messaggi email** (`App\Filament\Resources\MailTemplates`, tabella `mail_templates`, migrazione `2026_12_09_170000_create_mail_templates_table`): l'admin modifica oggetto, testo (editor ricco con segnaposto `{nome}`, `{app}`, `{minuti}`), testo del pulsante e attivazione di verifica email, reimpostazione password e account approvato, con anteprima, invio di prova a sé e ripristino del testo predefinito. I testi predefiniti sono nel catalogo `App\Support\MailTemplates`; le righe si creano alla prima apertura dell'elenco e hanno la precedenza. I valori dei segnaposto sono escapati. Se un template è disattivato la mail non parte (listener `MessageSending` in `AppServiceProvider`, intestazione interna `X-Mail-Template`). La grafica è quella del layout mail del sito (`resources/views/mail/template.blade.php`). Tabella inclusa nell'SQL della v1 (in produzione). Test: `tests/Feature/MailTemplateTest.php`.
- **Avvisi e dati** (`App\Filament\Pages\AvvisiEDati`, solo admin, slug `avvisi-e-dati`): avviso in alto in tutte le pagine (componente `x-avviso-sito`, logica in `App\Support\SiteNotice`, impostazioni in `site_settings`), con tipo (info, avviso, urgente), titolo, testo escapato, lampeggio facoltativo (rispetta `prefers-reduced-motion`), periodo dal/al, giorni della settimana e fascia oraria (anche a cavallo della mezzanotte). Nessun cookie. Messaggi predefiniti in tabella `notice_presets` (migrazione `2026_12_09_180000_create_notice_presets_table`), gestiti da modale. Interruttore «Scarica i miei dati»: se attivo l'area personale mostra il pulsante che porta a `/area-personale/scarica-dati` (`MemberDataExportController`, limite 3 richieste ogni 10 minuti), uno ZIP con `dati.json` (profilo, giri organizzati, partecipazioni, commenti), avatar e foto dei giri; ogni download è nel Registro Azioni (`member.data_exported`). Tabella inclusa nell'SQL della v1 (in produzione). Test: `tests/Feature/AvvisiTest.php`.
- **Registro Consensi** (`App\Filament\Pages\RegistroConsensi`, solo admin, slug `registro-consensi`): ricerca per email (anche di account eliminati) delle prove di consenso, con esportazione CSV (formule neutralizzate) e report stampabile con impronta SHA-256 e testo dei documenti legali in vigore. Tabelle `consent_logs` (registro di sola aggiunta: email in hash SHA-256, tipo, esito, fonte, versione e hash dei testi, IP troncato, user agent) e `legal_document_snapshots` (copia dei testi legali, una per contenuto), migrazione `2026_12_09_190000_create_consent_logs_tables` con ricostruzione dei consensi esistenti da `privacy_accepted_at` (fonte `backfill`). `App\Support\ConsentLogger` registra la prova alla registrazione (`Register`); alla cancellazione dell'utente (`User::deleting`) la prova resta con scadenza `retain_until` (10 anni per l'accettazione di termini e privacy, `config/legal.php`, da cui anche `terms_version`, da aggiornare a ogni modifica sostanziale dei testi legali). Il comando `consents:purge` (schedulato ogni giorno in `routes/console.php`, ma in produzione non sono disponibili cron job: non viene eseguito) o il pulsante «Elimina prove scadute» eliminano le prove scadute; in produzione si usa il pulsante, da premere periodicamente (le prove scadono dopo 10 anni, quindi nessuna urgenza). Ogni ricerca, esportazione ed eliminazione è nel Registro Azioni. Tabelle incluse nell'SQL della v1 (in produzione). Da aggiornare nella privacy policy: registrazione di IP troncato e user agent come prova del consenso e conservazione per 10 anni dopo la cancellazione dell'account. Test: `tests/Feature/ConsensiTest.php`.
- **Invia mail agli iscritti** (`App\Filament\Pages\InviaMail`, solo admin, slug `invia-mail`): scelta dei ruoli destinatari, conteggio, oggetto, corpo (editor ricco), anteprima, invio di prova a se stessi e invio reale; elenco delle campagne recenti. Destinatari: soci approvati, con email verificata e consenso alle comunicazioni promozionali (`App\Support\Newsletter`). Il consenso è la casella nel profilo (`users.marketing_consent_at`, tracciata in `consent_logs` come tipo `marketing`, fonte «modifica profilo») ed è revocabile anche dal link di disiscrizione firmato nel piè di pagina di ogni mail (rotta `marketing.unsubscribe`, header List-Unsubscribe). Ogni mail è `App\Mail\CampaignMessage` (in coda); con `QUEUE_CONNECTION=sync` (default) l'invio è immediato, con altri driver serve un worker. Tabella `mail_campaigns` e colonna `users.marketing_consent_at` (migrazione `2026_12_09_200000_add_marketing_consent_and_create_mail_campaigns`): inclusa nell'SQL della v1 (in produzione). L'invio è nel Registro Azioni (`campaign.sent`) e l'export dati del socio include la data del consenso. Da aggiornare nella privacy policy: finalità e consenso alle comunicazioni promozionali. Test: `tests/Feature/MailCampaignTest.php`. Corretto anche un bug del profilo: salvando senza peso, i salvataggi successivi fallivano la validazione.
- **Profilo Strava nella scheda socio**: in `membro-card.blade.php` il link è un pulsante a pillola arancione (`.strava-link`) con icona Strava (`x-social-icon network="strava"`), testo e freccia «apri link»; al passaggio del mouse o con la tastiera si scurisce e si solleva; si apre in una nuova scheda (testo per screen reader incluso). Pagina Squadra: se resa pubblica (`login_required` disattivato dal pannello Pagine), gli ospiti vedono solo foto, nome e cognome e, se configurato, il pulsante Strava (prop `strava` della card); ruolo, email, telefono, età e peso restano per gli utenti loggati. Nella pagina Società le card degli ospiti restano senza Strava.
- **Favicon**: `public/favicon.ico` (16, 32, 48, 64 px), `icon-192.png` e `apple-touch-icon.png` sono generate dal logo `doc/logo/Logo Napoli in Bike.png` (ritagliato sui bordi, sfondo trasparente, bianco per l'apple-touch). Il pannello admin la usa con `->favicon(asset('favicon.ico'))` in `AdminPanelProvider`.
- Segnalatore di primo utilizzo: la pulsazione del pulsante menu (`is-hint`) resta attiva finché non si apre il menu; quella del logo centrale (`.home-logo`) è più intensa e dura solo 10 secondi (4 cicli da 2,5 s, solo CSS), poi il logo resta fermo.
- **Footer unificato e link social**: nel footer del sito "Gestisci cookie" (solo con GTM attivo) e "Guida al sito" sono nella stessa riga dei link legali; sotto compaiono il copyright, l'email e le icone Facebook, Instagram e TikTok (`x-social-links`, `x-social-icon`); le stesse icone (`social-chip`, 44 px) sono anche dentro il riquadro della home, in una sezione "Seguici" sotto una linea di separazione (`.home-access-social`), mentre il saluto sta in alto sopra una linea (`.home-access-legend`); i pulsanti sono in `.home-access-buttons`. I pulsanti social sono tondi con tinta del colore primario e sollevamento al passaggio del mouse (solo se il link è impostato); non sono nell'header. Le mail (HTML e testo, `vendor/mail/*/message.blade.php`) usano lo stesso footer tramite `App\Support\MailFooter` (link legali con URL assoluti, social come testo, copyright, email; senza cookie e guida, che richiedono JavaScript). Pagina admin **Link social** (`App\Filament\Pages\LinkSocial`, solo admin, slug `link-social`): tre URL https validati per dominio, salvati in `site_settings` (`social_facebook`, `social_instagram`, `social_tiktok`; nessuna nuova migrazione); se un link è vuoto l'icona resta visibile ma non cliccabile. Test: `LinkSocialTest`. In produzione dal delta 1.
- **Messaggi dopo il salvataggio e foto profilo** (sito pubblico): `resources/js/scroll-messaggi.js` porta in vista (scroll morbido, rispetta `prefers-reduced-motion`) il primo messaggio di errore (`.text-red-600`, `[role=alert]`) o di esito (`[role=status]`) dopo l'invio di un form, sia con aggiornamento Livewire sia con ricarica della pagina; lo scroll avviene solo dopo un submit e solo se il messaggio non è già interamente visibile; i form di ricerca (`role="search"`) o con `data-no-scroll` sono esclusi; per gli errori il focus passa al messaggio. La foto profilo (pagina profilo e schede Squadra) è un pulsante `data-foto-intera` che apre il `<dialog data-foto-dialog>` del layout con la foto originale intera (`object-fit: contain`), chiuso da ×, Esc o clic fuori (`resources/js/foto-profilo.js`, stili `.avatar-open` e `.foto-dialog` in `app.css`). Nessun cookie né risorsa di terzi. Test: `AuthTest::test_foto_profilo_e_sostituita_e_rimossa`. In produzione dal delta 1.
- **Rilascio v1 in produzione (2026-12-09)**: pacchetto completo di prima installazione, rigenerato da zero in `rilascio/nib-v1/` (SQL unico con 28 tabelle, 25 migrazioni, ruoli, pagine e admin iniziale `info@tinoiuliano.com`; `napoliinbike.zip`, `public_html.zip`, `env-produzione.txt`, `LEGGIMI.md`). Include tutte le voci admin portate da fantasiedartista e la correzione dell'hash dell'admin (errore 500 «does not use the Bcrypt algorithm»: l'hash era stato troncato dall'espansione di `$` in PowerShell). La password iniziale dell'admin va cambiata in produzione. Sull'hosting non ci sono cron job: `consents:purge` si sostituisce col pulsante in Registro Consensi.
- **Delta 1 della v1 in produzione (2026-12-09)**: pacchetto in `rilascio/nib-v1/delta/` (due ZIP, `01-sospensione-utenti.sql` e `LEGGIMI.md`). Contiene link social con footer unificato, riquadro Home, limite 20 foto per giro, regole dei giri conclusi, pulsante Strava, favicon dal logo, Squadra pubblica con sole card, ruoli multipli per l'admin, mail agli admin per i nuovi iscritti e sospensione degli utenti (colonna `users.suspended_at`, migrazione 26). Ora produzione = repository (commit del delta) + la migrazione `2026_12_09_220000_add_suspended_at_to_users_table`.

### Da fare
- Importare in produzione il delta v3: **fatto il 2026-12-10** (informativa privacy aggiornata per nickname, mail sui giri e modulo Contattaci + guida al sito, pacchetto `rilascio/nib-v3/delta/`). Resta da far rivedere il testo dell'informativa a un professionista.
- Sul server: eliminare il `public_html/robots.txt` statico (la route dinamica lo sostituisce).
- Dopo la v6: ora produzione = repository (tutto committato). Raccogliere i dati della Vuelta 2027 quando sarà pubblicato il percorso e, se disponibili, i dislivelli per tappa del Giro 2027.
- Dopo la v5: ora produzione = repository (tutto committato). Aggiornare l'informativa privacy (Admin → Pagine) per le immagini delle tessere CSI (possibili dati personali) e per le tracce GPX (luoghi sensibili) e farla validare da un professionista; includere `storage/app/private` (`csi-cards`, `gpx-tracks`) nei backup.
- Dopo la v4: **delta 1 v4 in produzione il 2026-12-18** (`rilascio/nib-v4/delta/`: solo codice, nessun SQL; guida al sito riallineata ai pulsanti spostati e a Tessera Socio, con attributi `data-tour` in `home.blade.php` e `account/home.blade.php`). Ora produzione = repository. Committare `be/composer.lock`, i test aggiornati e le modifiche del delta.
- Definire le voci di menu e le pagine di contenuto.
- Scrivere AF, AT e DB man mano che le funzioni nascono.
- Aggiornare la privacy policy dal pannello admin (IP troncato e user agent come prova del consenso, conservazione 10 anni, consenso alle comunicazioni promozionali) e completare i dati del titolare.
- Cambiare la password dell'admin iniziale e inserire l'ID del contenitore GTM, se serve.
- Eventuale cambio lingua e cookie banner (non portati da Fantasie D'Artista).

### Questioni aperte
- Nome «Napoli in Bike» accanto al logo nell'header: tenerlo o toglierlo.
