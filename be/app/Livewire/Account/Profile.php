<?php

namespace App\Livewire\Account;

use App\Rules\NoUrl;
use App\Services\ImageProcessor;
use App\Support\ConsentLogger;
use Illuminate\Validation\Rule;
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

    public string $nickname = '';

    public ?string $birth_date = null;

    public string $birth_day = '';

    public string $birth_month = '';

    public string $birth_year = '';

    public ?string $weight = null;

    public string $strava_url = '';

    public string $phone = '';

    public $avatar = null;

    public bool $accept_marketing = false;

    public function mount(): void
    {
        $user = auth()->user();

        $this->accept_marketing = $user->marketing_consent_at !== null;
        $this->first_name = (string) $user->first_name;
        $this->last_name = (string) $user->last_name;
        $this->nickname = (string) $user->nickname;
        $this->birth_day = (string) $user->birth_date?->day;
        $this->birth_month = (string) $user->birth_date?->month;
        $this->birth_year = (string) $user->birth_date?->year;
        $this->weight = $user->weight === null ? null : (string) $user->weight;
        $this->strava_url = (string) $user->strava_url;
        $this->phone = (string) $user->phone;
    }

    public function save(ImageProcessor $images): void
    {
        // Giorno, mese e anno vuoti = nessuna data; se incompleta o impossibile (es. 31 febbraio) la validazione la rifiuta
        $this->birth_date = ($this->birth_day.$this->birth_month.$this->birth_year) === ''
            ? null
            : sprintf('%04d-%02d-%02d', $this->birth_year, $this->birth_month, $this->birth_day);
        $this->weight = in_array($this->weight, [null, ''], true) ? null : str_replace(',', '.', (string) $this->weight);

        $data = $this->validate([
            'first_name' => ['nullable', 'string', 'max:100', new NoUrl],
            'last_name' => ['nullable', 'string', 'max:100', new NoUrl],
            'nickname' => ['nullable', 'string', 'max:50', new NoUrl, Rule::unique('users', 'nickname')->ignore(auth()->id())],
            'birth_date' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:'.now()->subYears(10)->toDateString(), 'after_or_equal:'.now()->subYears(110)->toDateString()],
            'weight' => ['nullable', 'numeric', 'between:20,300'],
            'strava_url' => ['nullable', 'url:https', 'max:255', 'regex:~^https://((www\.)?strava\.com|strava\.app\.link)/~i'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:~^\+?[0-9 ./-]{6,30}$~'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.ImageProcessor::MAX_SIZE_KB],
        ], [
            'nickname.unique' => __('Questo nickname è già in uso: scegline un altro.'),
            'strava_url.regex' => __('Inserisci un link del tuo profilo Strava (https://www.strava.com/… o https://strava.app.link/…).'),
            'birth_date.*' => __('Inserisci una data di nascita valida (età tra 10 e 110 anni).'),
            'phone.regex' => __('Inserisci un numero di telefono valido.'),
        ]);

        $user = auth()->user();
        $first = trim($data['first_name'] ?? '');
        $last = trim($data['last_name'] ?? '');

        $fields = [
            'first_name' => $first ?: null,
            'last_name' => $last ?: null,
            'nickname' => trim($data['nickname'] ?? '') ?: null,
            'birth_date' => $data['birth_date'] ?? null,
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

        // La data cambia solo quando il consenso cambia, per conservare quella originale
        if ($this->accept_marketing && $user->marketing_consent_at === null) {
            $user->forceFill(['marketing_consent_at' => now()])->save();
            ConsentLogger::record('marketing', true, $user, 'modifica profilo');
        } elseif (! $this->accept_marketing && $user->marketing_consent_at !== null) {
            $user->forceFill(['marketing_consent_at' => null])->save();
            ConsentLogger::record('marketing', false, $user, 'modifica profilo');
        }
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
        return view('livewire.account.profile', [
            'user' => auth()->user()->fresh(),
            'birthYears' => range(now()->subYears(10)->year, now()->subYears(110)->year),
        ])->title(__('Modifica profilo'));
    }
}
