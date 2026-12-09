<?php

namespace App\Filament\Resources\Users\Pages;

use App\Enums\UserRole;
use App\Filament\Resources\Users\UserResource;
use App\Models\AuditLog;
use App\Services\ImageProcessor;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    // Date di approvazione e verifica non sono assegnabili in massa: si impostano a parte
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $dates = array_intersect_key($data, array_flip(['approved_at', 'email_verified_at']));
        unset($data['approved_at'], $data['email_verified_at']);

        $oldAvatar = $record->avatar_path;
        $record->update($data);
        $record->forceFill($dates)->save();

        if ($oldAvatar && $oldAvatar !== $record->avatar_path) {
            app(ImageProcessor::class)->delete($oldAvatar);
        }

        return $record;
    }

    // Il ruolo non è una colonna: va sincronizzato a parte. Sul proprio account l'admin può aggiungere altri ruoli ma non perdere il proprio
    protected function afterSave(): void
    {
        $roles = array_values(array_filter((array) ($this->form->getRawState()['roles'] ?? []), fn ($role) => UserRole::tryFrom((string) $role)));

        if ($this->record->id === auth()->id() && $this->record->isAdmin()) {
            $roles = array_values(array_unique([...$roles, UserRole::Admin->value]));
        }

        if ($roles !== []) {
            $before = $this->record->getRoleNames()->sort()->values()->all();
            $this->record->syncRoles($roles);

            if ($before !== collect($roles)->sort()->values()->all()) {
                AuditLog::record('user.roles_changed', $this->record, $this->record->name, ['ruoli' => $roles]);
            }
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make()->visible(fn () => $this->record->id !== auth()->id() && ! $this->record->hasRole('admin')),
        ];
    }
}