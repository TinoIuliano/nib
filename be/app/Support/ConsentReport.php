<?php

namespace App\Support;

use App\Models\ConsentLog;
use Illuminate\Support\Collection;

/** Estrazione e formattazione (CSV e HTML stampabile) delle prove di consenso di una persona. */
class ConsentReport
{
    public static function rows(string $email): Collection
    {
        return ConsentLog::with('snapshot')
            ->where('subject_email_hash', ConsentLog::hashEmail($email))
            ->orderBy('created_at')->orderBy('id')
            ->get();
    }

    /** Impronta dei dati estratti: permette di verificare che il report non sia stato alterato. */
    public static function integrityHash(Collection $rows): string
    {
        return hash('sha256', $rows->map(fn (ConsentLog $r) => [
            $r->id, $r->type, $r->granted, $r->source, $r->document_version, $r->document_hash,
            $r->ip_truncated, $r->user_agent, $r->created_at?->toIso8601String(),
        ])->toJson());
    }

    public static function csv(Collection $rows): string
    {
        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['data_utc', 'tipo', 'esito', 'fonte', 'versione_testi', 'hash_testi', 'ip_troncato', 'user_agent', 'id_account'], ';', '"', '');

        foreach ($rows as $row) {
            fputcsv($out, array_map(self::safeCell(...), [
                $row->created_at?->utc()->format('Y-m-d H:i:s'),
                ConsentLog::TYPES[$row->type] ?? $row->type,
                $row->granted ? 'concesso' : 'revocato',
                $row->source,
                $row->document_version,
                $row->document_hash,
                $row->ip_truncated,
                $row->user_agent,
                $row->user_id,
            ]), ';', '"', '');
        }

        rewind($out);

        return stream_get_contents($out);
    }

    public static function html(Collection $rows, string $email, string $generatedBy): string
    {
        $snapshots = $rows->pluck('snapshot')->filter()->unique('hash');

        return view('filament.pages.consensi-report', [
            'rows' => $rows,
            'email' => $email,
            'generatedBy' => $generatedBy,
            'generatedAt' => now()->utc(),
            'integrity' => self::integrityHash($rows),
            'snapshots' => $snapshots->map(fn ($s) => [
                'hash' => $s->hash,
                'version' => $s->version,
                'pages' => collect(json_decode($s->content, true) ?: []),
            ]),
        ])->render();
    }

    /** Neutralizza le celle che un foglio di calcolo interpreterebbe come formula (CSV injection). */
    private static function safeCell(mixed $value): mixed
    {
        return is_string($value) && preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
