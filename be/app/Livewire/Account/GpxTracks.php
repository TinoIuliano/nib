<?php

namespace App\Livewire\Account;

use App\Models\AuditLog;
use App\Models\GpxTrack;
use App\Rules\NoUrl;
use App\Services\GpxParser;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
class GpxTracks extends Component
{
    use WithFileUploads;

    public const MAX_TRACKS = 50;

    public string $name = '';

    public $file = null;

    public ?int $editingId = null;

    public string $editingName = '';

    // Traccia di cui è aperta la mappa (una alla volta, per non caricare tutti i percorsi)
    public ?int $mapFor = null;

    public function toggleMap(int $id): void
    {
        $this->mapFor = $this->mapFor === $id ? null : $this->ownTrack($id)->id;
    }

    public function save(GpxParser $parser): void
    {
        abort_if(auth()->user()->gpxTracks()->count() >= self::MAX_TRACKS, 403);

        $this->validate([
            'name' => ['required', 'string', 'max:100', new NoUrl],
            'file' => ['required', 'file', 'max:2048', 'extensions:gpx'],
        ], [
            'file.required' => __('Scegli il file GPX.'),
            'file.*' => __('Carica un file GPX valido (massimo 2 MB).'),
        ], ['name' => __('nome')]);

        try {
            $parsed = $parser->parse((string) file_get_contents($this->file->getRealPath()));
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages(['file' => $e->getMessage()]);
        }

        $path = $this->file->storeAs('gpx-tracks/'.auth()->id(), Str::uuid().'.gpx', GpxTrack::DISK);

        $track = auth()->user()->gpxTracks()->create([
            'name' => trim($this->name),
            'path' => $path,
            'route' => $parsed['points'],
            'distance_m' => $parsed['distance_m'],
            'ascent_m' => $parsed['ascent_m'],
        ]);

        AuditLog::record('gpx_track.created', $track, $track->name);

        $this->reset('name', 'file');
        session()->flash('status', __('Traccia GPX caricata.'));
    }

    public function edit(int $id): void
    {
        $track = $this->ownTrack($id);
        $this->editingId = $track->id;
        $this->editingName = $track->name;
        $this->resetErrorBag();
    }

    public function cancelEdit(): void
    {
        $this->reset('editingId', 'editingName');
        $this->resetErrorBag();
    }

    public function rename(): void
    {
        $track = $this->ownTrack((int) $this->editingId);

        $this->validate(['editingName' => ['required', 'string', 'max:100', new NoUrl]], [], ['editingName' => __('nome')]);

        $track->update(['name' => trim($this->editingName)]);
        $this->reset('editingId', 'editingName');
        session()->flash('status', __('Nome della traccia aggiornato.'));
    }

    public function delete(int $id): void
    {
        $track = $this->ownTrack($id);
        $name = $track->name;
        $track->delete();
        $this->mapFor = $this->mapFor === $id ? null : $this->mapFor;

        AuditLog::record('gpx_track.deleted', null, $name);
        session()->flash('status', __('Traccia GPX eliminata: i giri che la usavano restano senza percorso.'));
    }

    private function ownTrack(int $id): GpxTrack
    {
        return auth()->user()->gpxTracks()->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.account.gpx-tracks', [
            'tracks' => auth()->user()->gpxTracks()->withCount('rides')->latest()->get(['id', 'user_id', 'name', 'distance_m', 'ascent_m', 'created_at']),
            'mapRoute' => $this->mapFor ? auth()->user()->gpxTracks()->whereKey($this->mapFor)->value('route') : null,
            'maxTracks' => self::MAX_TRACKS,
        ])->title(__('Le tue tracce GPX'));
    }
}
