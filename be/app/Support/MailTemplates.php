<?php

namespace App\Support;

use App\Models\MailTemplate;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Mail\Markdown;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\HtmlString;
use Symfony\Component\Mime\Email;

/**
 * Catalogo dei messaggi email inviati dal sito.
 * I testi predefiniti sono nel codice; le modifiche dell'amministratore stanno in `mail_templates` e hanno la precedenza.
 */
class MailTemplates
{
    /** Intestazione interna che lega la mail al suo template; viene tolta prima dell'invio */
    public const HEADER = 'X-Mail-Template';

    /** Segnaposto disponibili nei testi, con descrizione ed esempio per l'anteprima */
    public const PLACEHOLDERS = [
        'app' => ['Nome del sito', 'Napoli in Bike'],
        'nome' => ['Nome del destinatario', 'Mario Rossi'],
        'minuti' => ['Minuti di validità del link', '60'],
        'utente' => ['Nome del nuovo iscritto', 'Luca Bianchi'],
        'email' => ['Email del nuovo iscritto', 'luca.bianchi@example.com'],
        'nome_mittente' => ['Nome di chi scrive dal modulo Contattaci', 'Anna Verdi'],
        'email_mittente' => ['Email di chi scrive dal modulo Contattaci', 'anna.verdi@example.com'],
        'oggetto' => ['Oggetto scelto nel modulo Contattaci', 'Voglio diventare sponsor'],
        'messaggio' => ['Testo del messaggio inviato dal modulo Contattaci', 'Buongiorno, vorrei avere informazioni.'],
        'giro' => ['Nome del giro', 'Giro del lungomare'],
        'data_giro' => ['Data e ora di inizio del giro', 'sabato 20 dicembre 2026, 09:00'],
        'organizzatore' => ['Nome dell\'organizzatore del giro', 'Luca Bianchi'],
        'partecipante' => ['Nome del socio che si è iscritto al giro', 'Anna Verdi'],
    ];

    /** @return array<string, array{label: string, placeholders: list<string>, subject: string, body: string, action_label: ?string}> */
    public static function catalog(): array
    {
        return [
            'verify_email' => [
                'label' => 'Verifica indirizzo email (iscrizione)',
                'placeholders' => ['app', 'nome'],
                'subject' => 'Verifica il tuo indirizzo email',
                'body' => '<p>Ciao {nome},</p><p>grazie per esserti registrato su {app}. Conferma il tuo indirizzo email con il pulsante qui sotto.</p><p>Se non hai creato tu l\'account, ignora questo messaggio.</p>',
                'action_label' => 'Verifica email',
            ],
            'reset_password' => [
                'label' => 'Reimpostazione password',
                'placeholders' => ['app', 'nome', 'minuti'],
                'subject' => 'Reimposta la tua password',
                'body' => '<p>Ciao {nome},</p><p>hai richiesto di reimpostare la password di {app}. Il link scade tra {minuti} minuti.</p><p>Se non l\'hai richiesto tu, ignora questo messaggio: la password resta invariata.</p>',
                'action_label' => 'Reimposta password',
            ],
            'account_approved' => [
                'label' => 'Account approvato',
                'placeholders' => ['app', 'nome'],
                'subject' => 'Il tuo account è stato approvato',
                'body' => '<p>Ciao {nome},</p><p>la tua registrazione è stata approvata: ora puoi accedere a {app}.</p>',
                'action_label' => 'Accedi',
            ],
            'new_user_to_approve' => [
                'label' => 'Nuovo iscritto da approvare (agli amministratori)',
                'placeholders' => ['app', 'nome', 'utente', 'email'],
                'subject' => 'Nuovo iscritto da approvare: {utente}',
                'body' => '<p>Ciao {nome},</p><p>{utente} ({email}) ha verificato il suo indirizzo email su {app} e attende la tua approvazione.</p>',
                'action_label' => 'Apri la scheda utente',
            ],
            'contact_form' => [
                'label' => 'Messaggio dal modulo Contattaci (alla redazione)',
                'placeholders' => ['app', 'nome_mittente', 'email_mittente', 'oggetto', 'messaggio'],
                'subject' => 'Contattaci: {oggetto}',
                'body' => '<p>{nome_mittente} ({email_mittente}) ha scritto dal modulo Contattaci di {app}.</p><p><strong>Oggetto:</strong> {oggetto}</p><p style="white-space: pre-line">{messaggio}</p><p>Rispondendo a questa mail la risposta arriva direttamente a chi ha scritto.</p>',
                'action_label' => null,
            ],
            'new_ride' => [
                'label' => 'Nuovo giro (a tutti i soci)',
                'placeholders' => ['app', 'nome', 'giro', 'data_giro', 'organizzatore'],
                'subject' => 'Nuovo giro: {giro}',
                'body' => '<p>Ciao {nome},</p><p>{organizzatore} ha organizzato un nuovo giro su {app}: <strong>{giro}</strong>, {data_giro}.</p><p>Apri la scheda per i dettagli e, se vuoi, iscriviti.</p>',
                'action_label' => 'Vedi il giro',
            ],
            'ride_participant_joined' => [
                'label' => 'Nuovo partecipante al giro (all\'organizzatore)',
                'placeholders' => ['app', 'nome', 'giro', 'data_giro', 'partecipante'],
                'subject' => '{partecipante} partecipa al giro {giro}',
                'body' => '<p>Ciao {nome},</p><p>{partecipante} si è iscritto al tuo giro <strong>{giro}</strong> ({data_giro}).</p>',
                'action_label' => 'Vedi il giro',
            ],
        ];
    }

    public static function definition(string $key): array
    {
        return self::catalog()[$key] ?? throw new \InvalidArgumentException("Template email sconosciuto: {$key}");
    }

    /** @return array{subject: string, body: string, action_label: ?string} Testo predefinito (senza modifiche dell'admin) */
    public static function defaults(string $key): array
    {
        $definition = self::definition($key);

        return ['subject' => $definition['subject'], 'body' => $definition['body'], 'action_label' => $definition['action_label']];
    }

    /** Crea le righe mancanti, così l'admin le trova tutte nell'elenco */
    public static function ensureAll(): void
    {
        foreach (array_keys(self::catalog()) as $key) {
            MailTemplate::firstOrCreate(['key' => $key], self::defaults($key));
        }
    }

    /** @return array{subject: string, body: string, action_label: ?string} */
    public static function resolve(string $key): array
    {
        $row = MailTemplate::where('key', $key)->first();

        return $row
            ? ['subject' => $row->subject, 'body' => $row->body, 'action_label' => $row->action_label]
            : self::defaults($key);
    }

    /** Un template disattivato dall'admin non invia più la mail corrispondente */
    public static function isActive(string $key): bool
    {
        return ! MailTemplate::where(['key' => $key, 'active' => false])->exists();
    }

    /** Il RichEditor in modifica tiene lo stato come JSON: qui lo si porta in HTML */
    public static function html(mixed $body): string
    {
        return is_array($body) ? RichContentRenderer::make($body)->toHtml() : (string) $body;
    }

    /** @return array<string, string> Valori di esempio per l'anteprima */
    public static function examples(string $key): array
    {
        $examples = [];
        foreach (self::definition($key)['placeholders'] as $name) {
            $examples[$name] = self::PLACEHOLDERS[$name][1];
        }

        return $examples;
    }

    /**
     * @param  array{subject: string, body: string, action_label: ?string}  $template
     * @param  array<string, scalar|null>  $vars
     * @return array{subject: string, html: string}
     */
    public static function renderTemplate(array $template, array $vars, ?string $url = null, ?string $footerExtra = null): array
    {
        $vars += ['app' => config('app.name')];
        $plain = [];
        $escaped = [];
        foreach ($vars as $name => $value) {
            $plain['{'.$name.'}'] = (string) $value;
            $escaped['{'.$name.'}'] = e((string) $value);
        }

        $subject = strtr($template['subject'], $plain);
        $html = (string) app(Markdown::class)->render('mail.template', [
            'content' => new HtmlString(strtr($template['body'], $escaped)),
            'actionLabel' => $template['action_label'] ?? null,
            'actionUrl' => $url,
            'footerExtra' => $footerExtra,
        ]);

        return ['subject' => $subject, 'html' => $html];
    }

    /**
     * Testo del template (con eventuali modifiche dell'admin) già compilato con i valori.
     *
     * @param  array<string, scalar|null>  $vars
     * @return array{subject: string, html: string}
     */
    public static function render(string $key, array $vars, ?string $url = null): array
    {
        return self::renderTemplate(self::resolve($key), $vars, $url);
    }

    public static function message(string $key, array $vars, ?string $url = null): MailMessage
    {
        $template = self::resolve($key);
        $rendered = self::renderTemplate($template, $vars, $url);

        return (new MailMessage)
            ->subject($rendered['subject'])
            ->view('mail.raw', ['html' => new HtmlString($rendered['html'])])
            ->withSymfonyMessage(fn ($message) => $message->getHeaders()->addTextHeader(self::HEADER, $key));
    }

    /** Usato dall'evento MessageSending: false se il template della mail è disattivato */
    public static function allowsSending(Email $message): bool
    {
        $headers = $message->getHeaders();
        $key = $headers->get(self::HEADER)?->getBodyAsString();

        if ($key === null) {
            return true;
        }
        $headers->remove(self::HEADER);

        return self::isActive($key);
    }
}
