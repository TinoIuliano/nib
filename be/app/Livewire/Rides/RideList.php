<?php

namespace App\Livewire\Rides;

use App\Models\Ride;
use Livewire\Component;
use Livewire\WithPagination;

class RideList extends Component
{
    use WithPagination;

    // true: storico dei giri conclusi; false: giri in programma
    public bool $history = false;

    public function toggleParticipation(int $rideId): void
    {
        $user = auth()->user();

        abort_unless($user && $user->isApproved() && $user->hasVerifiedEmail(), 403);

        $ride = Ride::findOrFail($rideId);

        if ($ride->user_id === $user->id || $ride->isFinished()) {
            return;
        }

        $ride->toggleParticipation($user);
    }

    public function render()
    {
        abort_unless(auth()->check(), 403);

        $query = Ride::withCount(['comments', 'photos'])->with(['organizer:id,name,nickname', 'participants:id,name,nickname', 'gpxTrack:id,name,route,distance_m,ascent_m']);

        return view('livewire.rides.ride-list', [
            'rides' => ($this->history ? $query->where('ends_at', '<=', now()) : $query->where('ends_at', '>', now()))
                ->orderByDesc('starts_at')
                ->paginate(10),
        ]);
    }
}
