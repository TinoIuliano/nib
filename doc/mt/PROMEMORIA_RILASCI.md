# Promemoria rilasci - Napoli in Bike

Promemoria operativo per l'assistente: cosa preparare, dove metterlo e cosa verificare a ogni rilascio. Procedura identica a quella di Fantasie D'Artista (hosting Netsons senza SSH). Complementa `MT_NapoliInBike.md` (sezione «Deploy su public_html»). Le lezioni apprese su Fantasie D'Artista sono incorporate nelle regole qui sotto; aggiungere in fondo quelle nuove.

## Indice
- [Contesto fisso dell'hosting](#contesto-fisso-dellhosting)
- [Tipi di rilascio](#tipi-di-rilascio)
- [Cosa produrre](#cosa-produrre)
- [Costruzione del pacchetto](#costruzione-del-pacchetto)
- [Modifiche al database senza SSH](#modifiche-al-database-senza-ssh)
- [Cosa NON sovrascrivere mai](#cosa-non-sovrascrivere-mai)
- [Procedura per l'utente](#procedura-per-lutente)
- [Verifiche e rollback](#verifiche-e-rollback)
- [Da ricordare all'assistente](#da-ricordare-allassistente)
- [Cronologia dei rilasci](#cronologia-dei-rilasci)

## Contesto fisso dell'hosting
Valori da compilare all'attivazione del nuovo piano (stesse caratteristiche di quello di Fantasie D'Artista). Finché sono segnaposto, chiedere all'utente il dato reale prima di preparare un pacchetto.

| Elemento | Valore |
|---|---|
| Hosting | Netsons "Hosting Web 10" (cPanel), **senza SSH** |
| Strumenti disponibili all'utente | File Manager (estrazione ZIP), FTP, phpMyAdmin |
| Sito | `https://www.<dominio>` (da definire) |
| App | `/home/<utente cPanel>/napoliinbike/` (da definire) |
| Document root | `/home/<utente cPanel>/public_html/` (sorella dell'app) |
| Database | `<prefisso cPanel>_nib` (da definire) |
| PHP | 8.4 (ea-php84) |
| Pacchetti | `rilascio/nib-v<N>/` in locale, escluso da Git |

Conseguenze dell'assenza di SSH: non si eseguono `artisan`, `composer` o `npm` sul server. **Tutto si prepara in locale** (Docker) e si carica come ZIP.

## Tipi di rilascio
```mermaid
flowchart TD
    A[Modifica da rilasciare] --> B{Cosa cambia?}
    B -->|Solo codice, viste, traduzioni| C[Tipo 1: ZIP app parziale]
    B -->|Asset CSS/JS, immagini del tema| D[Tipo 2: ZIP public_html]
    B -->|Tabelle o colonne| E[Tipo 3: script SQL incrementale + Tipo 1]
    B -->|Dipendenze composer| F[Tipo 4: ZIP con vendor]
    B -->|Contenuti dal locale| G[Tipo 5: SQL dati + ZIP immagini]
```

| Tipo | Quando | Cosa si consegna |
|---|---|---|
| 1. Codice | Modifiche a `app/`, `routes/`, `resources/`, `config/`, `lang/` | ZIP con solo le cartelle modificate, senza `vendor` |
| 2. Asset | Cambia grafica o JS; `public/build` cambia a ogni build | ZIP da estrarre in `public_html` (con nuovo `build/`) |
| 3. Database | Nuova migrazione | Script `.sql` per phpMyAdmin più il ZIP del codice |
| 4. Dipendenze | Cambia `composer.lock` | ZIP completo con `vendor` (si sostituisce l'intera cartella) |
| 5. Contenuti | Dati o immagini da portare dal locale | Dump SQL dei soli record e ZIP con le sole immagini referenziate |

Nel dubbio fra tipi: consegnare il pacchetto completo e dirlo chiaramente. Il **primo rilascio** è sempre completo (app con `vendor`, `public_html`, database pulito, modello `.env`).

## Cosa produrre
Cartella `rilascio/nib-v<N>/` **creata dall'utente** (contiene `backup/`): il pacchetto va lì dentro, non in una nuova cartella.

| Elemento | Contenuto |
|---|---|
| `LEGGIMI.md` | Indice, elenco dei file, procedura passo passo per l'utente, verifiche, rollback. Scritto per chi non ha SSH |
| `1-database/` | Solo script SQL nuovi, numerati (es. `03-...sql`), con rollback `99-rollback-...-NON-IMPORTARE.sql`; mai il dump completo se il DB è già popolato |
| `5-zip/` | ZIP pronti: `napoliinbike.zip` (app) e `public_html.zip` (solo se cambiano gli asset) |
| `6-contenuti/` | ZIP immagini, solo per i rilasci di tipo 5 |
| `env-produzione.txt` | Modello del `.env` di produzione, con soli segnaposto `INSERIRE_...` |

Nel pacchetto si consegnano **solo gli ZIP** (più `LEGGIMI.md`, SQL ed `env-produzione.txt`): niente cartelle decompresse come `app/` o `public_html/`, che duplicano gli ZIP.

Gli ZIP si creano con Python `zipfile`, percorsi con `/` **relativi alla cartella di estrazione** (`app/...`, `lang/...`, senza prefisso `napoliinbike/`), **senza cartella radice**. **Permessi**: ogni voce va scritta con `zipfile.ZipInfo` e `external_attr = 0o100644 << 16`; `ZipFile.write()` da Windows assegna `666` e `writestr(nome, dati)` assegna `600`, con 404 o 403 sul server. Dopo la creazione verificare gli attributi e il primo livello di ogni ZIP. Nel container non ci sono `zip` né `unzip`.

Prima di consegnare: dire all'utente dimensione e numero di file di ogni ZIP e quale tipo di rilascio è. Alla fine aggiornare la «Cronologia dei rilasci» in questo file.

## Costruzione del pacchetto
1. Creare lo staging **dentro il container `app`** estraendo solo i file tracciati: `git archive HEAD be | docker exec -i nib-app-1 sh -c "mkdir /tmp/x; tar xf - -C /tmp/x && mv /tmp/x/be /tmp/stgN"`. **Non usare** `docker cp be` né `tar` da `/var/www/html` (disco Windows lentissimo). Creare in staging `storage/framework/{views,cache/data,sessions,testing}`, `storage/logs` e `bootstrap/cache`. Le modifiche non committate non entrano nello staging: verificare con `git status`.
2. In staging: `composer install --no-dev --optimize-autoloader` e `npm run build`. Copiare `vendor` con `cp -a`, non con symlink. Compilare gli asset in una copia isolata nel container `node` (`npm ci`, `npm audit`, `npm run build`) senza toccare il volume `node_modules`, poi portarli in staging **prima** di lanciare i test (senza `public/build` i test falliscono con `ViteManifestNotFoundException`).
3. Escludere: `node_modules`, `tests`, `.env`, `.env.example`, `.phpunit.result.cache`, `AGENTS.md`, `CLAUDE.md`, `.mcp.json`, `boost.json`, `public/hot`, contenuto di `storage/` e `bootstrap/cache/` (restano i placeholder).
4. `public_html/index.php`: `$basePath = dirname(__DIR__).'/napoliinbike'`, controllo manutenzione e `vendor/autoload.php` e `bootstrap/app.php` da `$basePath`, poi `$app->usePublicPath(__DIR__)`. Il `.htaccess` forza HTTPS e `www` (esclusa `/.well-known/`) e include le regole standard di Laravel. Dal secondo rilascio copiarli dal `public_html.zip` del pacchetto precedente, non da `be/public`.
5. `composer audit` e `npm audit` prima di costruire.
6. Test (`php artisan test`) in staging: il pacchetto si crea solo a test verdi. Nello staging il `.env` copiato da `.env.example` va completato con `php artisan key:generate`, `ADMIN_EMAIL` e `ADMIN_PASSWORD` fittizi e `APP_LOCALE=it`, `APP_FALLBACK_LOCALE=it`; poi va eliminato.
7. Smoke test con `php -S 127.0.0.1:8099 -t public` in staging, con variabili d'ambiente esplicite verso un DB temporaneo (mai il DB locale) e prova delle rotte pubbliche (home, `/accedi`, `/registrati`, `/password-dimenticata`, `/admin/login`, una URL inesistente per la 404). Terminare solo il PID avviato: **non cercare né uccidere i processi `php -S` per nome**, perché `artisan serve` del container `app` li usa. Poi eliminare server, DB e cartelle temporanee.
8. Il confronto del CSS con la produzione si fa con il `manifest.json` di produzione: nel nuovo CSS non deve mancare nessuna regola presente in quello online.
9. Script lunghi nel container: passarli via stdin (`@'...'@ | docker exec -i app sh`) per evitare l'espansione di `$variabili` e i CRLF.

## Modifiche al database senza SSH
Non si può eseguire `php artisan migrate` sul server. Per ogni nuova migrazione:
1. Ricavare l'SQL con `php artisan migrate --pretend` su un DB temporaneo allineato alla produzione (container `mariadb:10.11` usa e getta, `docker run`; schema con `mariadb-dump --no-data`).
2. Aggiungere in coda l'`INSERT INTO migrations (migration, batch)` con il nome esatto della migrazione e il batch successivo, in forma ripetibile: `INSERT ... SELECT 'nome', (SELECT COALESCE(MAX(batch), 0) + 1 FROM migrations) FROM DUAL WHERE NOT EXISTS (...)`.
3. Numerare gli script (`03-...sql`) e indicare nel `LEGGIMI.md` **in che ordine** importarli rispetto al codice.
4. Provare ogni script due volte su un DB temporaneo e provare il rollback (schema identico). Poi `docker rm -f -v` del container.
5. Mai `migrate:fresh`, `DROP` o `TRUNCATE` su dati di produzione.
6. Se il rilascio precedente era parziale, confrontare sempre le righe `migrations` del dump con i file di migrazione.

I seeder non aggiornano righe esistenti: ruoli, permessi e testi (es. pagine legali) vanno consegnati anche come SQL.

## Cosa NON sovrascrivere mai
| Percorso sul server | Motivo |
|---|---|
| `napoliinbike/.env` | Contiene password e `APP_KEY` (0600). Se cambiano le variabili, dare all'utente **solo le righe da aggiungere**, senza valori segreti |
| `napoliinbike/storage/` | Log, sessioni, cache e file privati |
| `public_html/storage/` | Immagini caricate dagli utenti |
| DB di produzione | Solo script incrementali |
| `public_html/.well-known/`, `cgi-bin/` | Certificati SSL e hosting |
| `public_html/robots.txt` | Non deve esistere come file: `/robots.txt` è generato dalla rotta (indica la sitemap). Se sul server c'è un file statico, va rimosso nel primo rilascio con la sitemap |

Gli ZIP del codice non devono contenere nessuno di questi percorsi.

## Procedura per l'utente
Scrivila sempre nel `LEGGIMI.md` del pacchetto, in questo ordine:
1. **Backup**: esportare il DB da phpMyAdmin (*Esporta*) e scaricare via FTP `napoliinbike/.env`. Per rilasci con `vendor` o molte modifiche, comprimere la cartella dell'app dal File Manager.
2. (Se tipo 3) Importare lo script SQL.
3. Caricare lo ZIP in `napoliinbike/` (o `public_html/`), **Estrai** con il File Manager, confermare la sovrascrittura, eliminare lo ZIP.
4. Per cartelle sostituite per intero (`vendor`, `public_html/build`): eliminare prima la vecchia.
5. **Svuotare `napoliinbike/storage/framework/views`** (viste compilate) dopo ogni caricamento con modifiche a codice o viste.
6. Aggiungere al `.env` le eventuali nuove variabili.
7. Verifiche (sotto).

Nel File Manager attivare *Mostra file nascosti* per vedere `.htaccess` e `.env`.

## Verifiche e rollback
Verifiche minime dopo ogni rilascio:
- Home, `/accedi`, `/registrati`, `/admin` (accesso con l'admin).
- Una URL inesistente mostra la pagina 404 del sito.
- Immagini e grafica visibili (se manca la grafica: permessi dei file in `build/`, devono essere `644`).
- «Password dimenticata»: l'email arriva (SMTP).
- HTTPS: `http://` reindirizza a `https://`, la risposta contiene `Strict-Transport-Security` e il cookie di sessione è `Secure` e `HttpOnly` (`.env` con `SESSION_SECURE_COOKIE=true`).
- La funzione modificata in questo rilascio.

In caso di errore 500: `napoliinbike/storage/logs/laravel.log` (chiedere solo le ultime righe, mai le password), poi `APP_KEY`, estensione `intl`, permessi (755 per `storage`, `bootstrap/cache`, `public_html/storage`). Se l'errore è «Route [...] not defined» dopo un rilascio con nuove rotte: eliminare `bootstrap/cache/routes-v7.php`, `config.php`, `events.php` se presenti; altrimenti è l'OPcache di Netsons: azzerarlo con un file temporaneo `public_html/opreset.php` (`<?php opcache_reset();`) aperto dal browser e **poi eliminato**. Aggiungere questo passo al `LEGGIMI` quando il rilascio aggiunge rotte.

Rollback: ricaricare il backup (codice dal backup, DB reimportato dal file esportato). Gli script SQL non hanno rollback automatico: preparare sempre lo script inverso.

## Da ricordare all'assistente
- **Cartella del rilascio**: il pacchetto va in `rilascio/nib-v<N>/` creata dall'utente, quella che contiene `backup/`; non creare cartelle di rilascio proprie. Il backup contiene la versione **precedente**. Poi è l'utente a dire se usarlo per generare il nuovo pacchetto.
- **Allineamento produzione/locale prima di ogni rilascio**: chiedere il backup aggiornato (`napoliinbike.zip`, `public_html.zip`, dump `.sql`) in `rilascio/nib-v<N>/backup/` e confrontarlo con il repository **prima** di scrivere script e ZIP: codice e `public_html` contro il commit dell'ultimo rilascio (hash dei file con righe finali normalizzate; `vendor/composer/installed.json` contro `composer.lock`); schema DB contro locale; `migrations` contro i file; ruoli e permessi contro i seeder; immagini referenziate dal DB contro `public_html/storage`. Il dump si importa in un DB temporaneo, **mai** nel DB locale, e si elimina a fine lavoro. Ogni scostamento va segnalato prima di procedere. Non leggere né riportare `.env` o dati personali.
- **Delta**: solo su richiesta esplicita dell'utente («crea un delta rispetto alla vX»): si crea una sottocartella `delta/` (o `delta<k>/`) dentro la cartella del rilascio, con i **soli file modificati** rispetto a quella versione (ZIP, eventuali SQL con rollback, `LEGGIMI.md`); non si modificano i file già consegnati. Nome dello ZIP = cartella di destinazione: `napoliinbike-delta<k>.zip` per `~/napoliinbike/`, `public_html-delta<k>.zip` per `~/public_html/`; mai uno ZIP misto. Se l'utente chiede di «preparare» senza dire delta, si rigenera il pacchetto completo come prima installazione (ripulendo i file precedenti).
- **Documenti e cronologia**: la «Cronologia dei rilasci» e il manuale tecnico si aggiornano solo quando l'utente comunica che il rilascio è in produzione.
- **ZIP veloci**: staging, `vendor` e ZIP si creano dentro il container `app` (script PHP con `ZipArchive`, `setExternalAttributesName` con `0100644 << 16`, pochi secondi); sull'host si copia solo lo ZIP finito. Non copiare lo staging sull'host: zippare lì richiede molti minuti.
- **Build CSS/JS**: prima di creare uno ZIP con `build/` eseguire sempre `npm run build` dal sorgente attuale e confrontare i selettori CSS con quelli in produzione; verificare che `manifest.json` punti al CSS incluso.
- **Segreti**: non scrivere mai password o chiavi in chat o in file versionati; `env-produzione.txt` resta con soli segnaposto. Se l'utente incolla un file con segreti, non ripeterli.
- **Pulizia Docker a rilascio completato**: quando l'utente comunica che il rilascio è in produzione, eliminare ciò che ho creato per il rilascio (container temporanei, volumi anonimi o nominati creati da me, reti collegate a mano, cartelle temporanee nei container), dopo aver verificato che non appartengano ai servizi del progetto (`db`, ecc.), e poi elencare cosa è stato rimosso.
- **Hash e `$` nei dump SQL**: negli script con hash bcrypt (`$2y$12$...`) usare sempre apici singoli e lo strumento di modifica dei file, mai doppi apici in PowerShell (`$2y`, `$12` verrebbero espansi e l'hash risulterebbe troncato, con errore 500 «does not use the Bcrypt algorithm» al login). Dopo la generazione verificare che ogni hash inizi con `$2y$` e sia lungo 60 caratteri.
- Controllare sempre le variabili `env()` nuove in `config/` rispetto al pacchetto precedente e segnalare i valori predefiniti cambiati.
- Il registro delle richieste (SR) include anche i messaggi di servizio dell'utente.
- `rilascio/` è escluso da Git: segnalare di non committarlo. Commit e push li fa l'utente.
- `composer audit` e aggiornamento delle dipendenze vanno proposti periodicamente.
- Pagine legali: quando verranno aggiunte, i testi nei documenti, nei seeder e nel sito devono restare identici e consegnati anche come SQL di aggiornamento.

## Cronologia dei rilasci
| Versione | Data | Tipo | Note |
|---|---|---|---|
| v1 | 2026-12-05 | Completo (prima installazione) | Pacchetto in `rilascio/nib-v1/`. Rigenerato il 2026-12-09 e **in produzione dal 2026-12-09**: SQL unico (28 tabelle, 25 migrazioni, ruoli, pagine legali, foto Completini e admin iniziale), `napoliinbike.zip`, `public_html.zip`, env modello. Include le 8 voci admin (Registro Azioni, Ordine menù, Manutenzione, Documenti Legali, Messaggi email, Avvisi e dati, Registro Consensi, Invia mail). Nessun cron disponibile sull'hosting. Senza backup di produzione. Dominio `www.napoliinbike.it` dedotto dall'email: da confermare |
| v1 delta 1 | 2026-12-09 | Delta (tipo 3: SQL incrementale + codice) | Pacchetto in `rilascio/nib-v1/delta/`, **in produzione dal 2026-12-09**: `napoliinbike-delta1.zip` (33 file), `public_html-delta1.zip` (19 file: `build/` e 3 icone), `01-sospensione-utenti.sql` (colonna `users.suspended_at`, migrazione 26, ripetibile) e `LEGGIMI.md`. Novità: link social e footer unificato, riquadro Home con «Seguici», limite 20 foto per giro, giri conclusi non modificabili dai non admin, pulsante Strava, favicon dal logo (anche in `/admin`), pagina Squadra pubblica con solo card, ruoli multipli anche per l'admin, mail agli admin per i nuovi iscritti, sospensione utenti |
| v2 | 2026-12-10 | Incrementale (tipo 3: SQL incrementale + codice, con backup di produzione) | Pacchetto in `rilascio/nib-v2/`, **in produzione dal 2026-12-10**: `napoliinbike.zip` (248 file: `app`, `config`, `database`, `resources`, `routes`, senza `vendor/`), `public_html.zip` (16 file: `build/`), `sponsor-loghi.zip` (9 file, da estrarre in `public_html/`), `01-sponsor-e-contattaci.sql` (tabelle `sponsors` e `contact_messages`, voci di menù Sponsor e Contattaci, 3 sponsor, migrazioni; ripetibile, provato due volte e con rollback su MariaDB 10.11 temporaneo), `99-rollback-...-NON-IMPORTARE.sql`, env con `MAIL_CONTACT_ADDRESS` opzionale e `LEGGIMI.md`. Novità: pagina e riquadro Sponsor con pannello admin (ordine, attivo), pagina Contattaci con archivio «Messaggi ricevuti» e mail a `info@napoliinbike.it`, upload immagini sempre ottimizzati (limite 10 MB), logo centrale che lampeggia 10 s. Da fare: aggiornare l'informativa privacy per il modulo Contattaci. Nota build: nella copia isolata nel container `node` serve copiare anche `vendor/filament` |
| v3 delta 2 | 2026-12-11 | Delta (solo codice, nessun SQL) | Pacchetto in `rilascio/nib-v3/delta2/`, **in produzione dal 2026-12-11**: `napoliinbike-delta2.zip` (9 file, 11 KB), `public_html-delta2.zip` (1 file, 151 KB: `images/og-default.png`) e `LEGGIMI.md`. Novità: anteprima di condivisione del giro (nome del giro e mappa del punto di incontro generata con tile OpenStreetMap e in cache, pagina per ospiti `noindex` che porta al login), immagine di condivisione predefinita 1200x630 con logo scuro, ritorno alla pagina richiesta dopo il login. Nessun cambio a database, `.env`, `vendor` o `build`. 142 test verdi. Da valutare: citare nell'informativa privacy il punto di incontro pubblico nell'anteprima |
| v3 delta | 2026-12-10 | Delta (SQL + codice) | Pacchetto in `rilascio/nib-v3/delta/`, **in produzione dal 2026-12-10**: `03-informativa-privacy.sql` (nickname, email sui giri, modulo Contattaci nell'informativa; REPLACE sulle frasi di produzione, ripetibile, provato due volte su copia del backup) e `napoliinbike-delta.zip` (solo `guida-sito.blade.php`). Da fare: far rivedere l'informativa a un professionista; `terms_version` invariata |
| v3 delta 3 | 2026-12-14 | Delta (solo asset, nessun SQL) | Pacchetto in `rilascio/nib-v3/delta3/`, **in produzione dal 2026-12-14**: `public_html-delta3.zip` (4 file, 49 KB: `build/manifest.json` e 3 JS) e `LEGGIMI.md`. Novità: su touch le mappe (form del giro, pannello admin, anteprima del dettaglio) restano ferme finché non si toccano; nelle mappe di scelta del punto il primo tocco sblocca soltanto. Compatibile con delta 1 e delta 2 (nessun file in comune). Nessun cambio a database, `.env`, `vendor` o CSS. Da eliminare sul server i 3 JS vecchi (indicati nel `LEGGIMI.md`) |
| v3 | 2026-12-10 | Completo (app con `vendor` + `public_html`, SQL incrementale, con backup di produzione) | Pacchetto in `rilascio/nib-v3/`, **in produzione dal 2026-12-10**: `napoliinbike.zip` (15.256 file, 19,2 MB, con `vendor/`), `public_html.zip` (70 file, 2,0 MB), `01-nickname-e-punti-incontro.sql` (colonna `users.nickname`, tabella `meeting_points`, migrazioni batch 4; ripetibile, provato due volte e con rollback su MariaDB 10.11 temporaneo), `02-punti-incontro-dati.sql` (4 punti di incontro, ripetibile), rollback `99-...-NON-IMPORTARE.sql`, env invariato e `LEGGIMI.md`. Novità: nickname nel profilo, mail ai soci per ogni nuovo giro e all'organizzatore per ogni iscrizione (template disattivabili), punti di incontro predefiniti gestiti da admin con mappa, ricerca indirizzo su mobile, email nella card Squadra. Sicurezza: `guzzlehttp/guzzle` 8.6.5 e `psr7` 3.6.1. Da fare: aggiornare l'informativa privacy (nickname, mail di servizio, modulo Contattaci), eliminare il `public_html/robots.txt` statico sul server. Nota: la `vendor` è stata estratta sopra l'esistente, senza rinominarla in `vendor_vecchio`. Lezioni: i comandi lunghi con here-string vanno salvati come script file, perché la CLI richiede di scorrere il comando prima di poter approvare; verificare `composer audit` prima del pacchetto |
| v4 | 2026-12-18 | Completo (app con `vendor` + `public_html`, nessun SQL, con backup di produzione) | Pacchetto in `rilascio/nib-v4/`, **in produzione dal 2026-12-18**: `napoliinbike.zip` (15.278 file, 20,0 MB, con `vendor/`), `public_html.zip` (78 file, 2,4 MB), env invariato e `LEGGIMI.md`. Nessuna migrazione: lo schema resta quello della v3. Novità: home con «Crea Giro» e «Prossimi Giri», pulsanti tutti con icona e maiuscolo, «Indietro» coerente con la navigazione, login che porta alla home, pagina «Tessera Socio», azione admin «Reinvia verifica email» e scadenza del link di verifica a 24 ore. Sicurezza: `composer update` per 41 avvisi su 10 pacchetti (`laravel/framework` 13.48, `filament` 5.12.6, `livewire` 4.4.13, `guzzle` 8.8.1, `symfony` 8.2.2, `spatie/laravel-permission` 8.6.5, ecc.); `composer audit` e `npm audit` a 0. 142 test verdi. Da committare: `composer.lock` e i due test aggiornati |
| v4 delta 1 | 2026-12-18 | Delta (solo codice, nessun SQL) | Pacchetto in `rilascio/nib-v4/delta/`, **in produzione dal 2026-12-18**: `napoliinbike-delta1.zip` (3 file: `components/guida-sito.blade.php`, `home.blade.php`, `account/home.blade.php`) e `LEGGIMI.md`. Novità: guida al sito allineata ai pulsanti spostati (passi Storico Giri e Area Personale nella home; Tessera Socio, Scarica i miei dati e Indietro in area personale; testo del menù senza «crea giri»). Nessun cambio a database, `.env`, `vendor` o `build`. 142 test verdi |
| v5 | 2026-12-18 | Incrementale (codice senza `vendor`, `public_html` con nuova `build/`, SQL ripetibile, con backup di produzione) | Pacchetto in `rilascio/nib-v5/`, **in produzione dal 2026-12-18**: `napoliinbike.zip` (268 file, 246 KB: `app`, `database`, `resources`, `routes`), `public_html.zip` (20 file, 483 KB: nuova `build/` e `images/csi-logo.webp`), `1-database/04-tessere-tracce-giri-virtuali.sql` (3 migrazioni: `csi_cards`, `gpx_tracks`, campi virtuali in `rides`; provato due volte e con rollback `99-…-NON-IMPORTARE.sql`), env invariato e `LEGGIMI.md`. Novità: Tessera Socio CSI (fronte/retro, sempre visibile), «Tessere CSI» per admin e presidente, «Le tue tracce GPX», mappe con traccia e «Punto di incontro» in crea giro, lista e dettaglio, giri virtuali (piattaforme note, card viola), selezione file più chiara, «Annulla» in modifica coerente con Indietro, guida aggiornata. `composer audit --locked` e `npm audit` a 0; 158 test verdi; nel nuovo CSS non manca nessun selettore di produzione (la build isolata richiede anche `vendor/laravel/framework`, scansionato da Tailwind per la paginazione). Da fare: informativa privacy per tessere e tracce GPX |
| v6 | 2026-12-19 | Incrementale (codice senza `vendor`, `public_html` con nuova `build/`, SQL ripetibile, con backup di produzione) | Pacchetto in `rilascio/nib-v6/`, **in produzione dal 2026-12-19**: `napoliinbike.zip` (23 file, 36 KB: `app`, `config`, `database`, `resources`, `routes`), `public_html.zip` (19 file, 417 KB: nuova `build/`), `1-database/05-grandi-giri-e-menu.sql` (2 migrazioni: voce di menù «Grandi Giri» dopo «Gare» e rimozione di «Storico Giri» dal menù; provato due volte e con rollback `99-…-NON-IMPORTARE.sql` su MariaDB 10.11 temporaneo importando il dump di backup), env invariato e `LEGGIMI.md`. Novità: riquadro «Scopri il sito» in home, calendari Eventi/Gare riscritti con campionati CSI 2027, sezione Grandi Giri (Giro 2027 e Tour 2027 completi, Vuelta in arrivo, dislivelli per tappa), descrizioni di Completini e Squadra. `composer audit --locked` e `npm audit` a 0; 162 test verdi; nel nuovo CSS non manca nessun selettore di produzione. Lezione: lo staging dal `git archive` non ha `vendor`, `.env`, `bootstrap/cache` e `build`: copiare `vendor` dal container `app`, creare le cartelle `storage/framework/*` e `bootstrap/cache` e copiarvi la `build` prima di `php artisan test` (altrimenti 76 test falliscono per il manifest Vite mancante) |

- Migrazioni da consegnare anche come SQL: `2026_12_05_180000_create_news_feeds_table` e `2026_12_05_190000_add_login_required_and_calendar_pages` (colonna `pages.login_required`, pagina Gare, route di Eventi). Non ricreare `public_html/robots.txt` (è dinamico).

- Migrazione da consegnare anche come SQL: `2026_12_05_200000_create_ride_photos_table` (foto dei giri). Verificare i limiti di upload PHP (>= 10 MB, estensione GD con WebP) e che `public_html/storage` sia scrivibile.

- Migrazione da consegnare anche come SQL: `2026_12_05_210000_add_profile_fields_to_users_table` (campi profilo in `users`).
- Migrazione da consegnare anche come SQL: `2026_12_05_220000_add_societa_description` (UPDATE del testo della pagina Società in `pages.content`, solo se vuoto; in alternativa incollare il testo dal pannello admin).
- Migrazione da consegnare anche come SQL: `2026_12_05_230000_create_presidente_consigliere_roles` (INSERT dei ruoli `presidente` e `consigliere`, guard `web`, nella tabella `roles`). Gli utenti simulati `consigliere1..4@test.local` esistono solo in locale.
- Migrazione da consegnare anche come SQL: `2026_12_05_240000_create_page_images_table` (CREATE TABLE `page_images`; UPDATE `pages` SET `title`='Completini' WHERE `slug`='completino'; INSERT in `page_images` della riga `pages/completino-2026.png` / «Completino 2026» per la pagina completino). Caricare `doc/logo/completino2026/completino-2026.png` nella cartella `pages/` del disco pubblico (`PUBLIC_DISK_ROOT`).
- Migrazione da consegnare anche come SQL: `2026_12_05_250000_create_site_settings_table` (CREATE TABLE `site_settings`; INSERT della pagina `cookie-policy` se assente). Dopo il rilascio inserire in admin > Tracciamento (GTM) l'ID del contenitore e attivarlo.
- Migrazione da consegnare anche come SQL: `2026_12_05_260000_add_privacy_consent_and_legal_pages` (ALTER TABLE `users` ADD `privacy_accepted_at`; INSERT delle pagine `privacy` e `termini-e-condizioni` se assenti). Prima del rilascio completare i dati del titolare nei testi legali.
- Migrazione `2026_12_07_094000_replace_age_with_birth_date_in_users_table` (`age` sostituita da `birth_date`): inclusa nel pacchetto v1 (non ancora in produzione), che è stato rigenerato il 2026-12-07 con SQL, `napoliinbike.zip` e testo della privacy aggiornati. Se v1 fosse già in produzione servirebbe invece uno script incrementale (ALTER TABLE `users` ADD `birth_date` date NULL; DROP `age`; INSERT in `migrations`).
