<?php

namespace App\Livewire\Rides;

use App\Models\Ride;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('components.layouts.app')]
class RideDetail extends Component
{
    public Ride $ride;

    public bool $confirmingDelete = false;

    public ?string $newOrganizerId = null;

    public ?string $newParticipantId = null;

    #[On('foto-aggiornate')]
    public function refreshPhotos(): void
    {
    }

    public function removeParticipant(int $userId): void
    {
        abort_unless(auth()->user()->canEditRide($this->ride), 403);

        $this->ride->participants()->detach($userId);
    }

    public function addParticipant(): void
    {
        abort_unless(auth()->user()->canEditRide($this->ride), 403);

        $user = User::whereNotNull('approved_at')->whereKeyNot($this->ride->user_id)->find($this->newParticipantId);

        if ($user) {
            $this->ride->participants()->syncWithoutDetaching([$user->id]);
        }

        $this->newParticipantId = null;
    }

    public function toggleParticipation(): void
    {
        $user = auth()->user();

        abort_unless($user && $user->isApproved() && $user->hasVerifiedEmail(), 403);

        if ($this->ride->user_id === $user->id || $this->ride->isFinished()) {
            return;
        }

        $this->ride->toggleParticipation($user);
    }

    // Con un nuovo organizzatore il giro resta attivo; senza, viene eliminato fisicamente (i partecipanti vanno via in cascata)
    public function deleteRide()
    {
        abort_unless(auth()->user()->canDeleteRide($this->ride), 403);

        if ($this->newOrganizerId) {
            $newOrganizer = User::whereNotNull('approved_at')
                ->whereKeyNot($this->ride->user_id)
                ->find($this->newOrganizerId);

            if (! $newOrganizer) {
                $this->addError('newOrganizerId', __('Utente non valido.'));

                return;
            }

            $this->ride->participants()->detach($newOrganizer->id);
            $this->ride->forceFill(['user_id' => $newOrganizer->id])->save();

            session()->flash('status', __('Hai passato l\'organizzazione del giro a :nome.', ['nome' => $newOrganizer->name]));
        } else {
            $this->ride->delete();

            session()->flash('status', __('Giro eliminato.'));
        }

        return $this->redirectRoute('home');
    }

    public function render()
    {
        $this->ride->load(['organizer:id,name,nickname', 'participants:id,name,nickname', 'gpxTrack:id,name,route,distance_m,ascent_m']);

        $me = auth()->user();
        $canEdit = $me->canEditRide($this->ride);
        $canDelete = $me->canDeleteRide($this->ride);

        $candidates = collect();

        if ($canEdit || $canDelete) {
            $candidates = User::whereNotNull('approved_at')->whereKeyNot($this->ride->user_id)->orderBy('name')->get(['id', 'name', 'nickname']);
        }

        $participantIds = $this->ride->participants->pluck('id');

        return view('livewire.rides.ride-detail', [
            'canEdit' => $canEdit,
            'canDelete' => $canDelete,
            'participantCandidates' => $candidates->whereIn('id', $participantIds),
            'otherCandidates' => $candidates->whereNotIn('id', $participantIds),
            'addableUsers' => $canEdit ? $candidates->whereNotIn('id', $participantIds) : collect(),
        ])->title($this->ride->name);
    }
}
