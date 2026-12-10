<?php

namespace App\Mail;

use App\Models\ContactMessage;
use App\Support\MailTemplates;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Support\HtmlString;

/** Messaggio del modulo «Contattaci» inoltrato alla redazione; rispondendo si scrive a chi l'ha inviato. */
class ContactMessageReceived extends Mailable
{
    public function __construct(public ContactMessage $contact) {}

    private function rendered(): array
    {
        return MailTemplates::render('contact_form', [
            'nome_mittente' => $this->contact->name,
            'email_mittente' => $this->contact->email,
            'oggetto' => $this->contact->subjectLabel(),
            'messaggio' => $this->contact->message,
        ]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->contact->email, $this->contact->name)],
            subject: $this->rendered()['subject'],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.raw', with: ['html' => new HtmlString($this->rendered()['html'])]);
    }

    public function headers(): Headers
    {
        return new Headers(text: [MailTemplates::HEADER => 'contact_form']);
    }
}
