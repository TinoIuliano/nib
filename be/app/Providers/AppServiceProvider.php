<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // In produzione tutti gli URL generati (asset, link, redirect) usano HTTPS.
        URL::forceHttps($this->app->isProduction());

        VerifyEmail::toMailUsing(fn ($notifiable, string $url) => (new MailMessage)
            ->subject('Verifica il tuo indirizzo email')
            ->greeting('Ciao '.$notifiable->name.',')
            ->line('Grazie per esserti registrato su '.config('app.name').'. Conferma il tuo indirizzo email con il pulsante qui sotto.')
            ->action('Verifica email', $url)
            ->line('Se non hai creato tu l\'account, ignora questo messaggio.'));

        ResetPassword::toMailUsing(fn ($notifiable, string $token) => (new MailMessage)
            ->subject('Reimposta la tua password')
            ->greeting('Ciao '.$notifiable->name.',')
            ->line('Hai richiesto di reimpostare la password di '.config('app.name').'.')
            ->action('Reimposta password', route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()]))
            ->line('Il link scade tra '.config('auth.passwords.'.config('auth.defaults.passwords').'.expire').' minuti. Se non hai chiesto tu il reset, ignora questo messaggio.'));

        Password::defaults(function () {
            $rule = Password::min(10)->letters()->numbers()->symbols();

            return $this->app->isProduction() ? $rule->uncompromised() : $rule;
        });
    }
}
