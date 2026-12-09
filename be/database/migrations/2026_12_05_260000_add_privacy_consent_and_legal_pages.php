<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Data del consenso al trattamento dei dati e all'accettazione dei termini, data in fase di registrazione
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('privacy_accepted_at')->nullable()->after('approved_at');
        });

        $titolare = 'Napoli in Bike, iniziativa sportiva con sede a Napoli, email <a href="mailto:info@napoliinbike.it">info@napoliinbike.it</a>';

        $pagine = [
            'privacy' => ['Informativa sulla privacy', <<<HTML
<p>Informativa ai sensi dell'art. 13 del Regolamento (UE) 2016/679 (GDPR) e del D.Lgs. 196/2003. Ultimo aggiornamento: 5 dicembre 2026.</p>
<h2>1. Titolare del trattamento</h2>
<p>Il titolare del trattamento è {$titolare}, gestore del sito https://www.napoliinbike.it (il «Sito»). Non è stato nominato un Responsabile della protezione dei dati (DPO), perché non obbligatorio.</p>
<h2>2. Dati trattati, finalità e basi giuridiche</h2>
<ul>
<li><strong>Registrazione e gestione dell'account</strong> (email, password conservata cifrata, data del consenso al trattamento e dell'accettazione dei termini). Base giuridica: esecuzione del contratto (art. 6.1.b) e consenso (art. 6.1.a), dato con la casella obbligatoria in fase di registrazione. Conservazione: fino alla cancellazione dell'account. L'accesso è attivo solo dopo l'approvazione di un amministratore.</li>
<li><strong>Profilo del socio</strong> (facoltativo: nome, cognome, foto profilo, data di nascita, peso, link Strava, telefono). Base giuridica: consenso (art. 6.1.a), revocabile in ogni momento svuotando i campi da «Modifica profilo». I dati del profilo, telefono compreso, sono visibili agli altri soci registrati e approvati nella pagina «Squadra» (la data di nascita non viene mostrata: si vede solo l'età calcolata); i visitatori non registrati non li vedono. Conservazione: fino alla modifica o alla cancellazione dell'account.</li>
<li><strong>Giri, partecipazioni, commenti e foto</strong> (giri proposti o a cui si partecipa, commenti, foto caricate, con nome dell'autore e data). Base giuridica: esecuzione del servizio richiesto (art. 6.1.b) e legittimo interesse a moderare i contenuti (art. 6.1.f). Sono visibili ai soli utenti registrati. Le foto sono ridimensionate e private dei dati di posizione e di altri metadati al caricamento. Ti invitiamo a non ritrarre o nominare terzi senza il loro consenso. Conservazione: fino all'eliminazione del contenuto o dell'account.</li>
<li><strong>Funzionamento e sicurezza del Sito</strong> (indirizzo IP, dati tecnici di navigazione, log del server, limiti ai tentativi di accesso). Base giuridica: legittimo interesse (art. 6.1.f). Conservazione: 6 mesi.</li>
<li><strong>Email di servizio</strong> (verifica dell'indirizzo, approvazione, reimpostazione della password). Base giuridica: contratto (art. 6.1.b). Conservazione: come l'account. Non inviamo comunicazioni promozionali.</li>
<li><strong>Misurazione delle visite con Google Tag Manager</strong> (facoltativa: avviene solo se il gestore la attiva e solo dopo il tuo consenso dal banner). Base giuridica: consenso (art. 6.1.a GDPR e art. 122 D.Lgs. 196/2003), rifiutabile o revocabile in ogni momento dal link «Gestisci cookie» in fondo alla pagina. Dettagli nella <a href="/pagine/cookie-policy">cookie policy</a>.</li>
</ul>
<p>Il Sito non usa cookie di profilazione pubblicitaria e non svolge processi decisionali automatizzati. Non vengono trattate categorie particolari di dati: ti invitiamo a non inserirle nei campi di testo libero.</p>
<h2>3. Destinatari dei dati</h2>
<p>I dati sono trattati, in qualità di responsabile del trattamento (art. 28 GDPR), dal fornitore di hosting e di posta elettronica <strong>Netsons</strong> (netsons.com). I dati non sono venduti né ceduti a terzi per finalità di marketing e sono comunicati ad autorità pubbliche solo se previsto dalla legge.</p>
<p><strong>Mappe.</strong> Le mappe dei giri caricano le immagini cartografiche da OpenStreetMap e cercano gli indirizzi con il servizio Nominatim (OpenStreetMap Foundation, Regno Unito): quando le usi, il tuo indirizzo IP e l'indirizzo cercato sono visibili a quel servizio. Informativa: <a href="https://wiki.osmfoundation.org/wiki/Privacy_Policy">wiki.osmfoundation.org/wiki/Privacy_Policy</a>.</p>
<p><strong>Strava e condivisione.</strong> Il link Strava e i pulsanti di condivisione sono semplici collegamenti: i relativi servizi ricevono dati solo se li apri, secondo le loro informative.</p>
<p><strong>Google Tag Manager.</strong> Se la misurazione è attiva e hai dato il consenso, il tuo browser si collega a Google Ireland Limited (Irlanda), che può trasferire i dati a Google LLC (Stati Uniti), nel rispetto del Capo V del GDPR. Prima del consenso non viene effettuata alcuna connessione. Informativa: <a href="https://policies.google.com/privacy">policies.google.com/privacy</a>.</p>
<h2>4. Diritti dell'interessato</h2>
<p>Puoi chiedere in qualsiasi momento l'accesso (art. 15), la rettifica (16), la cancellazione (17), la limitazione (18), la portabilità (20), l'opposizione (21) e la revoca del consenso, senza pregiudicare i trattamenti già effettuati (art. 7.3). Molti dati si modificano direttamente da «Modifica profilo»; per il resto scrivi a <a href="mailto:info@napoliinbike.it">info@napoliinbike.it</a>: rispondiamo entro un mese. Hai il diritto di proporre reclamo al Garante per la protezione dei dati personali (<a href="https://www.garanteprivacy.it">www.garanteprivacy.it</a>).</p>
<h2>5. Natura del conferimento</h2>
<p>Email, password e consenso al trattamento sono necessari per la registrazione: senza questi dati non è possibile creare l'account. Gli altri dati del profilo sono facoltativi.</p>
<h2>6. Sicurezza</h2>
<p>Il Sito usa HTTPS, password cifrate, protezione CSRF, cookie di sessione sicuri e accesso amministrativo con ruoli e permessi. In caso di violazione dei dati personali si applicano gli artt. 33 e 34 GDPR.</p>
<h2>7. Minori</h2>
<p>La registrazione è riservata a chi ha almeno 18 anni. Se ritieni che un minore si sia registrato, segnalacelo scrivendo a <a href="mailto:info@napoliinbike.it">info@napoliinbike.it</a> e rimuoveremo i dati senza ritardo.</p>
<h2>8. Modifiche</h2>
<p>L'informativa può essere aggiornata: la data è indicata all'inizio.</p>
HTML],
            'termini-e-condizioni' => ['Termini e condizioni', <<<HTML
<p>Ultimo aggiornamento: 5 dicembre 2026. Registrandoti al sito di {$titolare} accetti i presenti termini.</p>
<h2>1. Il servizio</h2>
<p>Il Sito permette ai soci di Napoli in Bike di consultare e proporre giri in bicicletta, partecipare, commentare, caricare foto e conoscere gli altri soci. Il servizio è gratuito.</p>
<h2>2. Registrazione e approvazione</h2>
<p>La registrazione è riservata a persone maggiorenni. Devi indicare un indirizzo email valido e custodire con cura la password. L'accesso diventa attivo dopo la verifica dell'email e l'approvazione di un amministratore, che può rifiutare o sospendere un account in caso di abuso.</p>
<h2>3. Contenuti degli utenti</h2>
<p>Sei responsabile di ciò che pubblichi (commenti, foto, dati del profilo). Non pubblicare contenuti offensivi, illeciti, pubblicitari o che violino diritti di terzi, né foto o dati di altre persone senza il loro consenso. Ci riserviamo di rimuovere i contenuti non conformi. Mantieni i diritti sui tuoi contenuti e ci concedi il permesso di mostrarli agli utenti del Sito.</p>
<h2>4. Sicurezza in bicicletta e responsabilità</h2>
<p>I giri sono iniziative amatoriali tra soci. Partecipi sotto la tua responsabilità: rispetta il codice della strada, usa il casco e valuta la tua preparazione. Napoli in Bike non risponde di incidenti, danni o smarrimenti avvenuti durante i giri, né dell'esattezza dei percorsi indicati dagli utenti, nei limiti consentiti dalla legge.</p>
<h2>5. Dati personali</h2>
<p>Il trattamento dei dati è descritto nell'<a href="/pagine/privacy">informativa sulla privacy</a> e nella <a href="/pagine/cookie-policy">cookie policy</a>.</p>
<h2>6. Modifiche e contatti</h2>
<p>Possiamo modificare questi termini, indicando la data di aggiornamento. Per qualsiasi richiesta scrivi a <a href="mailto:info@napoliinbike.it">info@napoliinbike.it</a>. Si applica la legge italiana.</p>
HTML],
        ];

        $posizione = (int) DB::table('pages')->max('position');
        foreach ($pagine as $slug => [$titolo, $html]) {
            if (! DB::table('pages')->where('slug', $slug)->exists()) {
                DB::table('pages')->insert([
                    'title' => $titolo, 'slug' => $slug, 'content' => $html, 'position' => ++$posizione,
                    'is_visible' => true, 'login_required' => false, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('pages')->whereIn('slug', ['privacy', 'termini-e-condizioni'])->delete();
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('privacy_accepted_at'));
    }
};