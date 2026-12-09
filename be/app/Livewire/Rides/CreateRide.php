<?php

namespace App\Livewire\Rides;

use App\Enums\Difficulty;
use App\Models\Ride;
use App\Rules\NoUrl;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class CreateRide extends Component
{
    public string $name = '';

    public string $starts_at = '';

    public string $ends_at = '';

    public string $difficulty = '';

    public string $description = '';

    public ?float $meeting_lat = null;

    public ?float $meeting_lng = null;

    public ?Ride $ride = null;

    public function mount(?Ride $ride = null): void
    {
        if (! $ride?->exists) {
            return;
        }

        abort_unless(auth()->user()->canEditRide($ride), 403);

        $this->ride = $ride;
        $this->name = $ride->name;
        $this->starts_at = $ride->starts_at->format('Y-m-d\TH:i');
        $this->ends_at = $ride->ends_at->format('Y-m-d\TH:i');
        $this->difficulty = $ride->difficulty->value;
        $this->description = $ride->description ?? '';
        $this->meeting_lat = (float) $ride->meeting_lat;
        $this->meeting_lng = (float) $ride->meeting_lng;
    }

    protected function rules(): array
    {
        // In modifica la data di inizio può restare quella già salvata
        $startsRules = ['required', 'date'];
        if (! $this->ride || $this->starts_at !== $this->ride->starts_at->format('Y-m-d\TH:i')) {
            $startsRules[] = 'after:now';
        }

        return [
            'name' => ['required', 'string', 'max:255', new NoUrl],
            'starts_at' => $startsRules,
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'difficulty' => ['required', Rule::enum(Difficulty::class)],
            'description' => ['nullable', 'string', 'max:2000', new NoUrl],
            'meeting_lat' => ['required', 'numeric', 'between:-90,90'],
            'meeting_lng' => ['required', 'numeric', 'between:-180,180'],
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

        if ($this->ride) {
            $this->ride->update($data);
            session()->flash('status', __('Giro aggiornato.'));

            return $this->redirectRoute('rides.show', $this->ride);
        }

        auth()->user()->organizedRides()->create($data);

        session()->flash('status', __('Giro creato: lo trovi nella home.'));

        return $this->redirectRoute('home');
    }

    public function render()
    {
        return view('livewire.rides.create-ride', ['difficulties' => Difficulty::cases()])
            ->title($this->ride ? __('Modifica il giro') : __('Crea un giro'));
    }
}
