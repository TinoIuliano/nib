<?php

namespace App\Models;

use App\Enums\Difficulty;
use App\Enums\VirtualPlatform;
use App\Models\Concerns\RecordsAdminActions;
use App\Notifications\RideParticipantJoined;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'type', 'virtual_platform', 'virtual_link', 'starts_at', 'ends_at', 'difficulty', 'description', 'meeting_lat', 'meeting_lng', 'gpx_track_id'])]
class Ride extends Model
{
    use RecordsAdminActions;

    protected $attributes = ['type' => 'reale'];

    public function auditLabel(): string
    {
        return $this->name;
    }

    protected static function booted(): void
    {
        // Le righe spariscono in cascata dal database: i file vanno eliminati prima
        static::deleting(function (self $ride) {
            $ride->photos->each->delete();
            app(\App\Services\RideMapPreview::class)->delete($ride);
        });
    }

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'difficulty' => Difficulty::class,
            'meeting_lat' => 'float',
            'meeting_lng' => 'float',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function gpxTrack(): BelongsTo
    {
        return $this->belongsTo(GpxTrack::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps()->orderByPivot('created_at');
    }

    // Iscrive o toglie il socio; all'iscrizione avvisa l'organizzatore. Un errore di invio non blocca l'iscrizione
    public function toggleParticipation(User $user): void
    {
        $changes = $this->participants()->toggle($user->id);

        if ($changes['attached'] === []) {
            return;
        }

        try {
            $this->organizer->notify(new RideParticipantJoined($this, $user));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function comments(): HasMany
    {
        return $this->hasMany(RideComment::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(RidePhoto::class)->oldest();
    }

    public function isVirtual(): bool
    {
        return $this->type === 'virtuale';
    }

    public function platformLabel(): ?string
    {
        return $this->virtual_platform ? VirtualPlatform::tryFrom($this->virtual_platform)?->label() : null;
    }

    public function isFinished(): bool
    {
        return $this->ends_at->isPast();
    }

    public function mapUrl(): string
    {
        return sprintf('https://www.openstreetmap.org/?mlat=%1$s&mlon=%2$s#map=16/%1$s/%2$s', $this->meeting_lat, $this->meeting_lng);
    }
}
