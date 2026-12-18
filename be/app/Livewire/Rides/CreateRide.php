<?php

namespace App\Livewire\Rides;

use App\Enums\Difficulty;
use App\Enums\VirtualPlatform;
use App\Models\GpxTrack;
use App\Models\MeetingPoint;
use App\Models\Ride;
use App\Models\User;
use App\Notifications\NewRideCreated;
use App\Rules\NoUrl;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class CreateRide extends Component
{
    public string $type = 'reale';

    public string $virtual_platform = '';

    public string $virtual_link = '';

    public string $name = '';

    public string $starts_at = '';

    public string $ends_at = '';

    public string $difficulty = '';

    public string $description = '';

    public ?float $meeting_lat = null;

    public ?float $meeting_lng = null;

    public string $meeting_point_id = '';

    public ?Ride $ride = null;

    public string $gpx_track_id = '';

    // Solo per l'anteprima sulla mappa: il percorso viene sempre riletto dalla traccia scelta
    public array $route = [];

    public function mount(?Ride $ride = null): void
    {
        if (! $ride?->exists) {
            return;
        }

        abort_unless(auth()->user()->canEditRide($ride), 403);

        $this->ride = $ride;
        $this->name = $ride->name;
        $this->type = $ride->type;
        $this->virtual_platform = $ride->virtual_platform ?? '';
        $this->virtual_link = $ride->virtual_link ?? '';
        $this->starts_at = $ride->starts_at->format('Y-m-d\TH:i');
        $this->ends_at = $ride->ends_at->format('Y-m-d\TH:i');
        $this->difficulty = $ride->difficulty->value;
        $this->description = $ride->description ?? '';
        $this->meeting_lat = $ride->meeting_lat;
        $this->meeting_lng = $ride->meeting_lng;
        $this->gpx_track_id = (string) ($ride->gpx_track_id ?? '');
        $this->route = $this->ownTrack()?->route ?? [];
    }

    // Scegliendo una traccia il percorso viene disegnato subito sulla mappa
    public function updatedGpxTrackId(): void
    {
        $this->route = $this->ownTrack()?->route ?? [];
        $this->dispatch('route-updated', points: $this->route);
    }

    // Solo le tracce del creatore; in modifica resta valida anche quella già collegata al giro
    private function ownTrack(): ?GpxTrack
    {
        if ($this->gpx_track_id === '') {
            return null;
        }

        return GpxTrack::query()
            ->whereKey($this->gpx_track_id)
            ->where(fn ($query) => $query->where('user_id', auth()->id())
                ->orWhere('id', $this->ride?->gpx_track_id))
            ->first();
    }

    // Scegliendo un punto predefinito si valorizzano le coordinate e la mappa si sposta sul punto
    public function updatedMeetingPointId(string $value): void
    {
        $point = $value === '' ? null : MeetingPoint::visible()->find($value);

        if (! $point) {
            return;
        }

        $this->meeting_lat = $point->lat;
        $this->meeting_lng = $point->lng;
        $this->dispatch('meeting-point-selected', lat: $point->lat, lng: $point->lng);
    }

    protected function rules(): array
    {
        // In modifica la data di inizio può restare quella già salvata
        $startsRules = ['required', 'date'];
        if (! $this->ride || $this->starts_at !== $this->ride->starts_at->format('Y-m-d\TH:i')) {
            $startsRules[] = 'after:now';
        }

        $isVirtual = $this->type === 'virtuale';

        return [
            'type' => ['required', Rule::in(['reale', 'virtuale'])],
            'virtual_platform' => [Rule::requiredIf($isVirtual), 'nullable', Rule::enum(VirtualPlatform::class)],
            'virtual_link' => ['nullable', 'url:https', 'max:255'],
            'name' => ['required', 'string', 'max:255', new NoUrl],
            'starts_at' => $startsRules,
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'difficulty' => ['required', Rule::enum(Difficulty::class)],
            'description' => ['nullable', 'string', 'max:2000', new NoUrl],
            'meeting_lat' => [Rule::requiredIf(! $isVirtual), 'nullable', 'numeric', 'between:-90,90'],
            'meeting_lng' => [Rule::requiredIf(! $isVirtual), 'nullable', 'numeric', 'between:-180,180'],
            'gpx_track_id' => ['nullable', 'integer', fn ($attribute, $value, $fail) => $this->ownTrack() ?: $fail(__('Traccia GPX non valida.'))],
        ];
    }

    protected function messages(): array
    {
        return [
            'meeting_lat.required' => __('Seleziona il punto di incontro sulla mappa.'),
            'meeting_lng.required' => __('Seleziona il punto di incontro sulla mappa.'),
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'name' => __('nome'),
            'virtual_platform' => __('piattaforma'),
            'virtual_link' => __('link'),
            'starts_at' => __('inizio'),
            'ends_at' => __('fine'),
            'difficulty' => __('difficoltà'),
            'description' => __('descrizione'),
        ];
    }

    public function save()
    {
        // Il giro può essersi concluso mentre il form era aperto
        abort_if($this->ride && ! auth()->user()->canEditRide($this->ride), 403);

        $data = $this->validate();
        $data['description'] = trim($data['description'] ?? '') ?: null;

        if ($data['type'] === 'virtuale') {
            $data['meeting_lat'] = $data['meeting_lng'] = $data['gpx_track_id'] = null;
            $data['virtual_link'] = trim($data['virtual_link'] ?? '') ?: null;
        } else {
            $data['virtual_platform'] = $data['virtual_link'] = null;
            $data['gpx_track_id'] = $this->ownTrack()?->id;
        }

        if ($this->ride) {
            $this->ride->update($data);
            session()->flash('status', __('Giro aggiornato.'));

            return $this->redirectRoute('rides.show', $this->ride);
        }

        $ride = auth()->user()->organizedRides()->create($data);

        // Un errore di invio non deve impedire la creazione del giro
        try {
            Notification::send(User::active()->whereKeyNot(auth()->id())->get(), new NewRideCreated($ride));
        } catch (\Throwable $e) {
            report($e);
        }

        session()->flash('status', __('Giro creato: lo trovi nella home.'));

        return $this->redirectRoute('home');
    }

    public function render()
    {
        return view('livewire.rides.create-ride', [
            'difficulties' => Difficulty::cases(),
            'platforms' => VirtualPlatform::cases(),
            'meetingPoints' => MeetingPoint::visible()->get(['id', 'name', 'description']),
            'tracks' => GpxTrack::query()
                ->where(fn ($query) => $query->where('user_id', auth()->id())->orWhere('id', $this->ride?->gpx_track_id))
                ->orderBy('name')
                ->get(['id', 'name', 'distance_m']),
        ])
            ->title($this->ride ? __('Modifica il giro') : __('Crea un giro'));
    }
}
