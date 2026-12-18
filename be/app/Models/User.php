<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Models\Concerns\RecordsAdminActions;
use App\Notifications\UserApproved;
use App\Services\ImageProcessor;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'first_name', 'last_name', 'nickname', 'avatar_path', 'birth_date', 'weight', 'strava_url', 'phone'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, RecordsAdminActions;

    public function auditLabel(): string
    {
        return $this->name;
    }

    protected function auditAction(string $event, array $changed): string
    {
        if ($event === 'updated' && $changed === ['approved_at']) {
            return $this->approved_at ? 'user.approved' : 'user.approval_revoked';
        }

        if ($event === 'updated' && $changed === ['suspended_at']) {
            return $this->suspended_at ? 'user.suspended' : 'user.reinstated';
        }

        return 'user.'.$event;
    }

    // Le modifiche che l'admin fa al proprio profilo dal sito non sono azioni amministrative
    protected function shouldAudit(): bool
    {
        $actor = auth()->user();

        return $actor?->isAdmin() && $actor->id !== $this->id;
    }

    protected static function booted(): void
    {
        // Le righe collegate spariscono in cascata dal database: i file vanno eliminati prima
        static::deleting(function (self $user) {
            \App\Support\ConsentLogger::scheduleRetention($user);
            RidePhoto::where('user_id', $user->id)->get()->each->delete();
            $user->csiCards->each->delete();
            $user->gpxTracks->each->delete();

            if ($user->avatar_path) {
                app(ImageProcessor::class)->delete($user->avatar_path);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'suspended_at' => 'datetime',
            'marketing_consent_at' => 'datetime',
            'privacy_accepted_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'weight' => 'float',
        ];
    }

    // Età calcolata dalla data di nascita (non è memorizzata)
    protected function age(): Attribute
    {
        return Attribute::get(fn (): ?int => $this->birth_date?->age);
    }

    public function avatarUrl(?int $width = null): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        return $width ? ImageProcessor::variantUrl($this->avatar_path, $width) : Storage::disk('public')->url($this->avatar_path);
    }

    public function organizedRides(): HasMany
    {
        return $this->hasMany(Ride::class);
    }

    public function isApproved(): bool
    {
        return $this->approved_at !== null;
    }

    public function approve(): void
    {
        if ($this->isApproved()) {
            return;
        }

        $this->forceFill(['approved_at' => now()])->save();
        $this->notify(new UserApproved);
    }

    public function revokeApproval(): void
    {
        $this->forceFill(['approved_at' => null])->save();
    }

    public function isSuspended(): bool
    {
        return $this->suspended_at !== null;
    }

    public function suspend(): void
    {
        $this->forceFill(['suspended_at' => now()])->save();
    }

    public function reinstate(): void
    {
        $this->forceFill(['suspended_at' => null])->save();
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin();
    }

    // Utenti approvati e con email verificata, in ordine alfabetico per nome
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotNull('approved_at')
            ->whereNull('suspended_at')
            ->whereNotNull('email_verified_at')
            ->orderByRaw('LOWER(COALESCE(NULLIF(first_name, \'\'), name))')
            ->orderByRaw('LOWER(COALESCE(last_name, \'\'))');
    }

    public function displayName(): string
    {
        return trim($this->first_name.' '.$this->last_name) ?: $this->name;
    }

    // Nome mostrato pubblicamente nel sito: il nickname, se valorizzato
    public function publicName(): string
    {
        return $this->nickname ?: $this->name;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(UserRole::Admin->value);
    }

    public function gpxTracks(): HasMany
    {
        return $this->hasMany(GpxTrack::class);
    }

    public function csiCards(): HasMany
    {
        return $this->hasMany(CsiCard::class);
    }

    // Tessera mostrata al socio: quella dell'anno corrente, altrimenti la più recente
    public function currentCsiCard(): ?CsiCard
    {
        return $this->csiCards()->orderByRaw('year = ? desc', [now()->year])->orderByDesc('year')->first();
    }

    // Admin e presidente caricano le tessere CSI dei soci
    public function canManageCsiCards(): bool
    {
        return $this->hasAnyRole([UserRole::Admin->value, UserRole::Presidente->value]);
    }

    public function isModerator(): bool
    {
        return $this->hasRole(UserRole::Moderatore->value);
    }

    // Autore entro 5 minuti e senza risposte; admin e moderatori sempre
    public function canManageComment(RideComment $comment): bool
    {
        if ($this->isAdmin() || $this->isModerator()) {
            return true;
        }

        return $comment->user_id === $this->id && ! $comment->isFrozen();
    }

    // Foto: organizzatore, partecipanti, moderatori e admin le aggiungono (anche a giro concluso)
    public function canAddRidePhotos(Ride $ride): bool
    {
        if (! $this->isApproved() || ! $this->hasVerifiedEmail()) {
            return false;
        }

        return $this->isAdmin() || $this->isModerator() || $ride->user_id === $this->id || $ride->participants()->whereKey($this->id)->exists();
    }

    public function canManagePhoto(RidePhoto $photo): bool
    {
        return $this->isAdmin() || $this->isModerator() || $photo->user_id === $this->id;
    }

    // Organizzatore, moderatore e admin modificano un giro (e i suoi partecipanti); dopo la conclusione solo l'admin
    public function canEditRide(Ride $ride): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return ! $ride->isFinished() && ($ride->user_id === $this->id || $this->isModerator());
    }

    // Eliminano un giro l'organizzatore e l'admin (non il moderatore); dopo la conclusione solo l'admin
    public function canDeleteRide(Ride $ride): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return ! $ride->isFinished() && $ride->user_id === $this->id;
    }
}
