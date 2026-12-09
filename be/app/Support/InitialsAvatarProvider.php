<?php

namespace App\Support;

use App\Models\User;
use Filament\AvatarProviders\Contracts\AvatarProvider;
use Illuminate\Database\Eloquent\Model;

/** Avatar del pannello admin: foto profilo se presente, altrimenti iniziali generate in locale (nessun servizio esterno). */
class InitialsAvatarProvider implements AvatarProvider
{
    public function get(Model $record): string
    {
        if ($record instanceof User && $record->avatar_path) {
            return $record->avatarUrl(240);
        }

        $initials = collect(preg_split('/\s+/', trim((string) $record->name)))
            ->map(fn (string $word) => mb_strtoupper(mb_substr(preg_replace('/^[^\p{L}\p{N}]+/u', '', $word), 0, 1)))
            ->filter()
            ->take(2)
            ->implode('');

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" fill="#b45309"/>'
            .'<text x="32" y="32" fill="#fff" font-family="sans-serif" font-size="26" text-anchor="middle" dominant-baseline="central">'
            .htmlspecialchars($initials, ENT_XML1).'</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
