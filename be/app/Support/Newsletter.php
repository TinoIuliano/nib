<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\URL;
use Spatie\Permission\Models\Role;

/** Destinatari e link di disiscrizione delle comunicazioni promozionali. */
class Newsletter
{
    private const ROLE_LABELS = [
        'admin' => 'Amministratori',
        'presidente' => 'Presidente',
        'consigliere' => 'Consiglieri',
        'moderatore' => 'Moderatori',
        'socio' => 'Soci',
    ];

    /** @return array<string, string> nome ruolo => etichetta */
    public static function roleOptions(): array
    {
        return Role::orderBy('name')->pluck('name')
            ->mapWithKeys(fn (string $name) => [$name => self::ROLE_LABELS[$name] ?? ucfirst($name)])
            ->all();
    }

    /** Solo utenti approvati, con email verificata e consenso alle comunicazioni promozionali */
    public static function recipients(array $roles): Builder
    {
        return User::role($roles)
            ->whereNotNull('approved_at')
            ->whereNull('suspended_at')
            ->whereNotNull('email_verified_at')
            ->whereNotNull('marketing_consent_at');
    }

    public static function unsubscribeUrl(User $user): string
    {
        return URL::signedRoute('marketing.unsubscribe', ['user' => $user->id]);
    }
}
