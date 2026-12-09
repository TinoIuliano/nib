<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Support\ConsentLogger;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Register extends Component
{
    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $accept_privacy = false;

    public function register()
    {
        $key = 'register:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => __('Troppi tentativi di registrazione. Riprova più tardi.'),
            ]);
        }
        RateLimiter::hit($key, 3600);

        $data = $this->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'accept_privacy' => ['accepted'],
        ]);

        $user = User::create([
            // Il nome vero si compila poi in «Modifica profilo»; intanto si mostra la parte locale dell'email
            'name' => Str::limit(Str::before($data['email'], '@'), 100, ''),
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
        $user->forceFill(['privacy_accepted_at' => now()])->save();
        ConsentLogger::record('terms_acceptance', true, $user, 'registrazione');
        $user->assignRole('socio');

        event(new Registered($user));

        session()->flash('status', __('Registrazione completata. Il tuo account sarà attivo dopo l\'approvazione di un amministratore: riceverai un\'email.'));

        return $this->redirectRoute('login');
    }

    protected function messages(): array
    {
        return ['accept_privacy.accepted' => __('Per registrarti devi accettare i termini e il trattamento dei dati personali.')];
    }

    public function render()
    {
        return view('livewire.auth.register')->title(__('Registrati'));
    }
}
