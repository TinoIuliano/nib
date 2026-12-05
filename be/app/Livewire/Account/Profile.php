<?php

namespace App\Livewire\Account;

use App\Rules\NoUrl;
use App\Services\ImageProcessor;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.app')]
class Profile extends Component
{
    use WithFileUploads;

    public string $first_name = '';

    public string $last_name = '';

    public ?string $age = null;

    public ?string $weight = null;

    public string $strava_url = '';

    public string $phone = '';

    public $avatar = null;

    public function mount(): void
    {
        $user = auth()->user();

        $this->first_name = (string) $user->first_name;
        $this->last_name = (string) $user->last_name;
        $this->age = $user->age === null ? null : (string) $user->age;
        $this->weight = $user->weight === null ? null : (string) $user->weight;
        $this->strava_url = (string) $user->strava_url;
        $this->phone = (string) $user->phone;
    }

    public function save(ImageProcessor $images): void
    {
        $this->age = $this->age === '' ? null : $this->age;
        $this->weight = $this->weight === '' ? null : str_replace(',', '.', (string) $this->weight);

        $data = $this->validate([
            'first_name' => ['nullable', 'string', 'max:100', new NoUrl],
            'last_name' => ['nullable', 'string', 'max:100', new NoUrl],
            'age' => ['nullable', 'integer', 'between:10,110'],
            'weight' => ['nullable', 'numeric', 'between:20,300'],
            'strava_url' => ['nullable', 'url:https', 'max:255', 'regex:~^https://((www\.)?strava\.com|strava\.app\.link)/~i'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:~^\+?[0-9 ./-]{6,30}$~'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.ImageProcessor::MAX_SIZE_KB],
        ], [
            'strava_url.regex' => __('Inserisci un link del tuo profilo Strava (https://www.strava.com/… o https://strava.app.link/…).'),
            'phone.regex' => __('Inserisci un numero di telefono valido.'),
        ]);

        $user = auth()->user();
        $first = trim($data['first_name'] ?? '');
        $last = trim($data['last_name'] ?? '');

        $fields = [
            'first_name' => $first ?: null,
            'last_name' => $last ?: null,
            'age' => $data['age'] ?? null,
            'weight' => $data['weight'] ?? null,
            'strava_url' => $data['strava_url'] ?: null,
            'phone' => trim($data['phone'] ?? '') ?: null,
        ];

        // Il nome mostrato nel sito diventa «Nome Cognome» appena compilato
        if ($first !== '' || $last !== '') {
            $fields['name'] = trim("$first $last");
        }

        if ($this->avatar) {
            try {
                $fields['avatar_path'] = $images->store($this->avatar, 'avatars/'.$user->id);
            } catch (InvalidArgumentException $e) {
                throw ValidationException::withMessages(['avatar' => $e->getMessage()]);
            }

            $this->deleteAvatar($user->avatar_path, $images);
        }

        $user->update($fields);
        $this->reset('avatar');

        session()->flash('status', __('Profilo aggiornato.'));
    }

    public function removeAvatar(ImageProcessor $images): void
    {
        $user = auth()->user();

        $this->deleteAvatar($user->avatar_path, $images);
        $user->update(['avatar_path' => null]);
    }

    private function deleteAvatar(?string $path, ImageProcessor $images): void
    {
        if ($path) {
            $images->delete($path);
        }
    }

    public function render()
    {
        return view('livewire.account.profile', ['user' => auth()->user()->fresh()])->title(__('Modifica profilo'));
    }
}