<?php

namespace App\Providers;

use App\Filament\OrderedNavigationManager;
use App\Support\MailTemplates;
use Filament\Navigation\NavigationManager;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(NavigationManager::class, fn () => new OrderedNavigationManager);
    }

    public function boot(): void
    {
        // In produzione tutti gli URL generati (asset, link, redirect) usano HTTPS.
        URL::forceHttps($this->app->isProduction());

        VerifyEmail::toMailUsing(fn ($notifiable, string $url) => MailTemplates::message('verify_email', ['nome' => $notifiable->name], $url));

        ResetPassword::toMailUsing(fn ($notifiable, string $token) => MailTemplates::message('reset_password', [
            'nome' => $notifiable->name,
            'minuti' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire'),
        ], route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()])));

        // Se l'admin disattiva un template, la mail corrispondente non viene più inviata
        Event::listen(MessageSending::class, fn (MessageSending $event) => MailTemplates::allowsSending($event->message) ? null : false);

        Password::defaults(function () {
            $rule = Password::min(10)->letters()->numbers()->symbols();

            return $this->app->isProduction() ? $rule->uncompromised() : $rule;
        });
    }
}
