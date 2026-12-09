<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Support\Str;

/**
 * Registra nel Registro Azioni creazione, modifica ed eliminazione fatte da un amministratore.
 * Dei campi modificati si salvano solo i nomi, mai i valori (dati personali e password restano fuori dal registro).
 * Il modello deve definire auditLabel().
 */
trait RecordsAdminActions
{
    public static function bootRecordsAdminActions(): void
    {
        static::created(fn ($model) => $model->recordAdminAction('created'));

        static::updated(function ($model) {
            $changed = array_values(array_diff(array_keys($model->getChanges()), ['updated_at', 'password', 'remember_token']));

            if ($changed !== []) {
                $model->recordAdminAction('updated', $changed);
            }
        });

        static::deleted(fn ($model) => $model->recordAdminAction('deleted'));
    }

    abstract public function auditLabel(): string;

    protected function auditAction(string $event, array $changed): string
    {
        return Str::snake(class_basename($this)).'.'.$event;
    }

    protected function shouldAudit(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function recordAdminAction(string $event, array $changed = []): void
    {
        if (! $this->shouldAudit()) {
            return;
        }

        AuditLog::record($this->auditAction($event, $changed), $this, $this->auditLabel(), $changed ? ['campi' => $changed] : null);
    }
}
