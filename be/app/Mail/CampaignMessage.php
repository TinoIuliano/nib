<?php

namespace App\Mail;

use App\Models\MailCampaign;
use App\Models\User;
use App\Support\MailTemplates;
use App\Support\Newsletter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\HtmlString;

/** Comunicazione promozionale inviata dall'admin a un singolo socio che ha dato il consenso. */
class CampaignMessage extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public MailCampaign $campaign, public User $user) {}

    /** @return array{subject: string, html: string} */
    private function rendered(): array
    {
        return self::compose($this->campaign->subject, $this->campaign->body, $this->user);
    }

    /** @return array{subject: string, html: string} */
    public static function compose(string $subject, string $body, User $recipient, ?string $unsubscribeUrl = null): array
    {
        $unsubscribeUrl ??= Newsletter::unsubscribeUrl($recipient);
        $footer = __('Ricevi questa email perché hai acconsentito a ricevere comunicazioni da :app.', ['app' => config('app.name')])
            .' ['.__('Annulla l\'iscrizione').']('.$unsubscribeUrl.')';

        return MailTemplates::renderTemplate(
            ['subject' => $subject, 'body' => $body, 'action_label' => null],
            ['nome' => $recipient->displayName()],
            null,
            $footer,
        );
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->rendered()['subject']);
    }

    public function content(): Content
    {
        return new Content(view: 'mail.raw', with: ['html' => new HtmlString($this->rendered()['html'])]);
    }

    public function headers(): Headers
    {
        return new Headers(text: [
            'List-Unsubscribe' => '<'.Newsletter::unsubscribeUrl($this->user).'>',
        ]);
    }
}
