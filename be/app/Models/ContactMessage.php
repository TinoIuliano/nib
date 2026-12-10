<?php

namespace App\Models;

use App\Models\Concerns\RecordsAdminActions;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'email', 'subject', 'message', 'read_at'])]
class ContactMessage extends Model
{
    use RecordsAdminActions {
        recordAdminAction as protected registraAzioneAdmin;
    }

    /** Oggetti selezionabili nel modulo (chiave => etichetta) */
    public const SUBJECTS = [
        'info' => 'Informazioni generali',
        'sponsor' => 'Voglio diventare sponsor',
        'segnalazione' => 'Segnalazione o problema',
        'altro' => 'Altro',
    ];

    public function auditLabel(): string
    {
        return 'Messaggio #'.$this->id;
    }

    public function subjectLabel(): string
    {
        return self::SUBJECTS[$this->subject] ?? $this->subject;
    }

    protected function recordAdminAction(string $event, array $changed = []): void
    {
        // Ricezione e lettura non sono azioni da registrare: resta traccia solo dell'eliminazione
        if ($event === 'deleted') {
            $this->registraAzioneAdmin($event, $changed);
        }
    }

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }
}
