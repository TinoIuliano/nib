<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class ForgotPassword extends Component
{
    public string $email = '';

    public ?string $status = null;

    public function sendLink(): void
    {
        $this->validate(['email' => ['required', 'string', 'email']]);

        $key = 'forgot:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => __('Troppe richieste. Riprova più tardi.'),
            ]);
        }
        RateLimiter::hit($key, 3600);

        Password::sendResetLink(['email' => $this->email]);

        // Risposta identica a prescindere dall'esistenza dell'email, per non rivelare quali sono registrate.
        $this->status = __("Se l'indirizzo è registrato, riceverai un'email con le istruzioni per reimpostare la password.");
    }

    public function render()
    {
        return view('livewire.auth.forgot-password')->title(__('Password dimenticata'));
    }
}
