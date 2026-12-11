<?php

namespace App\Livewire\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function login()
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $key = Str::transliterate(Str::lower($this->email).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            event(new Lockout(request()));

            throw ValidationException::withMessages([
                'email' => __('Troppi tentativi di accesso. Riprova tra :seconds secondi.', ['seconds' => RateLimiter::availableIn($key)]),
            ]);
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($key);

            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        $user = Auth::user();

        if (! $user->isApproved()) {
            Auth::logout();
            RateLimiter::clear($key);

            throw ValidationException::withMessages(['email' => __('Il tuo account è in attesa di approvazione da parte di un amministratore.')]);
        }

        if ($user->isSuspended() && ! $user->isAdmin()) {
            Auth::logout();
            RateLimiter::clear($key);

            throw ValidationException::withMessages(['email' => __('Il tuo account è sospeso. Per informazioni contatta un amministratore.')]);
        }

        RateLimiter::clear($key);

        session()->regenerate();

        return $this->redirectIntended(route('account.home', absolute: false), navigate: false);
    }

    public function render()
    {
        return view('livewire.auth.login')->title(__('Accedi'));
    }
}
