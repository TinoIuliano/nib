<?php

namespace App\Support;

use App\Models\ConsentLog;
use App\Models\LegalDocumentSnapshot;
use App\Models\Page;
use App\Models\User;

/** Registra le prove di consenso (art. 7.1 GDPR): chi, cosa, quale testo, quando, da dove. */
class ConsentLogger
{
    private const WITH_DOCUMENT = ['terms_acceptance', 'marketing'];

    /** Prove con scadenza passata (usata dal comando consents:purge e dal pulsante admin). */
    public static function expiredQuery()
    {
        return ConsentLog::whereNotNull('retain_until')->whereDate('retain_until', '<', now());
    }

    /** Elimina le prove scadute e le copie dei testi non più referenziate; restituisce [prove, copie]. */
    public static function purgeExpired(): array
    {
        $logs = self::expiredQuery()->delete();
        $snapshots = LegalDocumentSnapshot::whereNotIn('hash', ConsentLog::whereNotNull('document_hash')->select('document_hash'))->delete();

        return [$logs, $snapshots];
    }

    public static function record(string $type, bool $granted, User $user, string $source): ConsentLog
    {
        $snapshot = in_array($type, self::WITH_DOCUMENT, true) ? self::snapshot() : null;

        return ConsentLog::create([
            'user_id' => $user->id,
            'subject_email_hash' => ConsentLog::hashEmail($user->email),
            'type' => $type,
            'granted' => $granted,
            'source' => $source,
            'document_version' => $snapshot?->version,
            'document_hash' => $snapshot?->hash,
            'ip_truncated' => self::truncateIp(request()->ip()),
            'user_agent' => ($agent = request()->userAgent()) ? mb_substr($agent, 0, 255) : null,
            // Con l'account attivo la prova non scade: la scadenza parte alla cancellazione (scheduleRetention)
            'retain_until' => null,
        ]);
    }

    /** Alla cancellazione dell'account la prova resta, minimizzata, per il periodo di prescrizione. */
    public static function scheduleRetention(User $user): void
    {
        ConsentLog::where('user_id', $user->id)->get()->each(
            fn (ConsentLog $log) => $log->forceFill(['retain_until' => self::retainUntil($log->type)])->save()
        );
    }

    private static function retainUntil(string $type): string
    {
        $years = config("legal.consent_retention_years.{$type}", config('legal.consent_retention_years.default'));

        return now()->addYears($years)->toDateString();
    }

    /** Salva (una sola volta per contenuto) la copia dei testi legali e ne restituisce l'impronta. */
    public static function snapshot(): LegalDocumentSnapshot
    {
        $pages = Page::whereIn('slug', Page::LEGAL_SLUGS)->orderBy('slug')->get()
            ->map(fn (Page $page) => ['slug' => $page->slug, 'title' => $page->title, 'content' => $page->content])
            ->all();

        $content = json_encode($pages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return LegalDocumentSnapshot::firstOrCreate(
            ['hash' => hash('sha256', $content)],
            ['version' => config('legal.terms_version'), 'content' => $content],
        );
    }

    /** IPv4 con ultimo ottetto azzerato; IPv6 limitato al prefisso /48 (minimizzazione dei dati). */
    public static function truncateIp(?string $ip): ?string
    {
        $binary = $ip ? @inet_pton($ip) : false;

        if ($binary === false) {
            return null;
        }

        $keep = strlen($binary) === 4 ? 3 : 6;

        return inet_ntop(substr($binary, 0, $keep).str_repeat("\0", strlen($binary) - $keep));
    }
}
