<?php

namespace App\Livewire\Rides;

use App\Models\Ride;
use App\Models\RidePhoto;
use App\Services\ImageProcessor;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Livewire\Component;
use Livewire\WithFileUploads;

class RidePhotos extends Component
{
    use WithFileUploads;

    public const MAX_PER_RIDE = 20;

    public Ride $ride;

    public bool $readonly = false;

    public array $uploads = [];

    public function save(ImageProcessor $images): void
    {
        abort_unless(auth()->user()->canAddRidePhotos($this->ride), 403);

        $room = self::MAX_PER_RIDE - $this->ride->photos()->count();

        $this->validate([
            'uploads' => ['required', 'array', 'max:'.max($room, 0)],
            'uploads.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:'.ImageProcessor::MAX_SIZE_KB],
        ], [
            'uploads.max' => __('Puoi aggiungere ancora al massimo :n foto.', ['n' => max($room, 0)]),
        ]);

        // Ogni file viene validato nel contenuto, ridimensionato e ricodificato in WebP (niente EXIF)
        $paths = [];

        try {
            foreach ($this->uploads as $i => $file) {
                $paths[] = $images->store($file, 'ride-photos/'.$this->ride->id);
            }
        } catch (InvalidArgumentException $e) {
            foreach ($paths as $path) {
                $images->delete($path);
            }

            throw ValidationException::withMessages(['uploads.'.$i => $e->getMessage()]);
        }

        foreach ($paths as $path) {
            $this->ride->photos()->create(['user_id' => auth()->id(), 'path' => $path]);
        }

        $this->reset('uploads');
        $this->dispatch('foto-aggiornate');
    }

    public function delete(int $id): void
    {
        $photo = $this->ride->photos()->findOrFail($id);

        abort_unless(auth()->user()->canManagePhoto($photo), 403);

        $photo->delete();
        $this->dispatch('foto-aggiornate');
    }

    public function render()
    {
        $photos = $this->ride->photos()->with('author:id,name,nickname')->get();

        return view('livewire.rides.ride-photos', [
            'photos' => $photos,
            'canAdd' => ! $this->readonly && auth()->user()->canAddRidePhotos($this->ride),
            'gallery' => $photos->map(fn (RidePhoto $p) => ['url' => $p->url(), 'author' => $p->author->publicName()])->values(),
        ]);
    }
}
