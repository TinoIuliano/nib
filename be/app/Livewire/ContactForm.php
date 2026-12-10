<?php

namespace App\Livewire;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class ContactForm extends Component
{
    public string $name = '';

    public string $email = '';

    public string $subject = 'info';

    public string $message = '';

    public bool $accept_privacy = false;

    // Campo trappola per i bot: gli utenti reali non lo vedono né lo compilano.
    public string $website = '';

    public bool $sent = false;

    // Permette ai richiami del sito (es. pagina Sponsor) di aprire il modulo con l'oggetto già scelto: /contattaci?oggetto=sponsor
    public function mount(): void
    {
        $oggetto = request()->query('oggetto');

        if (is_string($oggetto) && array_key_exists($oggetto, ContactMessage::SUBJECTS)) {
            $this->subject = $oggetto;
        }

        $user = auth()->user();

        if ($user) {
            $this->name = $user->name;
            $this->email = $user->email;
        }
    }

    public function send(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'subject' => ['required', Rule::in(array_keys(ContactMessage::SUBJECTS))],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'accept_privacy' => ['accepted'],
        ], attributes: ['accept_privacy' => __("l'informativa sulla privacy")]);

        if ($this->website !== '') {
            // Finge il successo senza salvare né inviare nulla.
            $this->sent = true;

            return;
        }

        $key = 'contact:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            throw ValidationException::withMessages([
                'message' => __('Hai inviato troppi messaggi. Riprova più tardi.'),
            ]);
        }
        RateLimiter::hit($key, 3600);

        $contact = ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        Mail::to(config('mail.contact_address'))->send(new ContactMessageReceived($contact));

        $this->reset(['name', 'email', 'message', 'accept_privacy']);
        $this->subject = 'info';
        $this->sent = true;
    }

    public function render()
    {
        return view('livewire.contact-form')->title(__('Contattaci'));
    }
}
