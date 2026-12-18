<?php

namespace App\Livewire\Account;

use App\Models\AuditLog;
use App\Models\CsiCard;
use App\Models\User;
use App\Services\ImageProcessor;
use InvalidArgumentException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
class CsiCards extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';

    // Anno di tesseramento selezionato (default: anno corrente)
    #[Url(as: 'anno')]
    public ?int $year = null;

    // Socio per cui è aperto il modulo di caricamento
    public ?int $uploadingFor = null;

    public $card = null;

    public function mount(): void
    {
        $this->authorizeManager();

        $this->year = in_array($this->year, CsiCard::years(), true) ? $this->year : (int) now()->year;
    }

    public function selectYear(int $year): void
    {
        abort_unless(in_array($year, CsiCard::years(), true), 404);

        $this->year = $year;
        $this->cancelUpload();
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function startUpload(int $userId): void
    {
        $this->authorizeManager();

        $this->uploadingFor = User::active()->findOrFail($userId)->id;
        $this->reset('card');
        $this->resetErrorBag();
    }

    public function cancelUpload(): void
    {
        $this->reset('uploadingFor', 'card');
        $this->resetErrorBag();
    }

    public function save(ImageProcessor $images): void
    {
        $this->authorizeManager();

        $member = User::active()->findOrFail($this->uploadingFor);

        $this->validate([
            'card' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.ImageProcessor::MAX_SIZE_KB],
        ], [
            'card.required' => __('Scegli l\'immagine della tessera.'),
            'card.*' => __('Carica un\'immagine valida (JPG, PNG o WebP).'),
        ]);

        try {
            $path = $images->store($this->card, 'csi-cards/'.$member->id.'/'.$this->year, CsiCard::DISK);
        } catch (InvalidArgumentException $e) {
            $this->addError('card', $e->getMessage());

            return;
        }

        $previous = $member->csiCards()->where('year', $this->year)->first();
        $member->csiCards()->updateOrCreate(['year' => $this->year], ['image_path' => $path, 'uploaded_by' => auth()->id()]);
        $previous && $images->delete($previous->image_path, CsiCard::DISK);

        AuditLog::record('csi_card.uploaded', $member, $member->name, ['anno' => $this->year]);

        $this->reset('uploadingFor', 'card');
        session()->flash('status', __('Tessera CSI :anno caricata.', ['anno' => $this->year]));
    }

    public function remove(int $userId): void
    {
        $this->authorizeManager();

        $member = User::findOrFail($userId);
        $card = $member->csiCards()->where('year', $this->year)->first();

        if ($card) {
            $card->delete();
            AuditLog::record('csi_card.removed', $member, $member->name, ['anno' => $this->year]);
            session()->flash('status', __('Tessera CSI :anno rimossa.', ['anno' => $this->year]));
        }
    }

    private function authorizeManager(): void
    {
        abort_unless(auth()->user()?->canManageCsiCards(), 403);
    }

    public function render()
    {
        $term = trim($this->search);

        $year = $this->year;

        $members = User::active()
            ->with(['csiCards' => fn ($query) => $query->where('year', $year)->select('id', 'user_id', 'year')])
            ->when($term !== '', function ($query) use ($term) {
                $like = '%'.addcslashes($term, '%_\\').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $like)
                    ->orWhere('first_name', 'like', $like)
                    ->orWhere('last_name', 'like', $like)
                    ->orWhere('nickname', 'like', $like));
            })
            ->paginate(20);

        return view('livewire.account.csi-cards', ['members' => $members, 'years' => CsiCard::years()])->title(__('Tessere CSI'));
    }
}
