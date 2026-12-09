<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Prova di un consenso o di una revoca. Il registro è di sola aggiunta: le righe non si modificano. */
#[Fillable(['user_id', 'subject_email_hash', 'type', 'granted', 'source', 'document_version', 'document_hash', 'ip_truncated', 'user_agent', 'retain_until'])]
class ConsentLog extends Model
{
    public const UPDATED_AT = null;

    public const TYPES = [
        'terms_acceptance' => 'Accettazione termini e informativa privacy',
        'marketing' => 'Comunicazioni promozionali via email',
    ];

    protected function casts(): array
    {
        return [
            'granted' => 'boolean',
            'retain_until' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function snapshot(): BelongsTo
    {
        return $this->belongsTo(LegalDocumentSnapshot::class, 'document_hash', 'hash');
    }

    public static function hashEmail(string $email): string
    {
        return hash('sha256', mb_strtolower(trim($email)));
    }
}
