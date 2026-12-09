<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Ride;
use App\Models\RideComment;
use App\Models\RidePhoto;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class MemberDataExportController extends Controller
{
    /** ZIP con i dati del socio autenticato: profilo, giri, partecipazioni, commenti e foto caricate. */
    public function __invoke(): BinaryFileResponse
    {
        abort_unless(SiteSetting::dataExportEnabled(), 404);

        $user = auth()->user();
        $organized = $user->organizedRides()->orderBy('starts_at')->get();
        $participations = Ride::whereHas('participants', fn ($q) => $q->whereKey($user->id))->orderBy('starts_at')->get();
        $comments = RideComment::where('user_id', $user->id)->with('ride:id,name')->orderBy('id')->get();
        $photos = RidePhoto::where('user_id', $user->id)->orderBy('id')->get();

        $path = tempnam(sys_get_temp_dir(), 'dati-');
        $zip = new ZipArchive;
        abort_unless($zip->open($path, ZipArchive::OVERWRITE) === true, 500);

        $zip->addFromString('dati.json', json_encode($this->data($user, $organized, $participations, $comments, $photos), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $this->addImage($zip, $user->avatar_path, 'profilo/');
        foreach ($photos as $photo) {
            $this->addImage($zip, $photo->path, 'foto-giri/');
        }
        $zip->close();

        AuditLog::record('member.data_exported', $user, $user->name, ['giri' => $organized->count(), 'foto' => $photos->count()]);

        return response()->download($path, 'i-miei-dati-'.now()->format('Ymd').'.zip')->deleteFileAfterSend(true);
    }

    private function data(User $user, $organized, $participations, $comments, $photos): array
    {
        return [
            'esportato_il' => now()->toIso8601String(),
            'profilo' => [
                'nome_utente' => $user->name,
                'nome' => $user->first_name,
                'cognome' => $user->last_name,
                'email' => $user->email,
                'telefono' => $user->phone,
                'data_di_nascita' => $user->birth_date?->toDateString(),
                'peso' => $user->weight,
                'strava' => $user->strava_url,
                'iscritto_il' => $user->created_at?->toIso8601String(),
                'privacy_accettata_il' => $user->privacy_accepted_at?->toIso8601String(),
                'approvato_il' => $user->approved_at?->toIso8601String(),
                'consenso_comunicazioni_promozionali_il' => $user->marketing_consent_at?->toIso8601String(),
            ],
            'giri_organizzati' => $organized->map(fn (Ride $r) => $this->ride($r))->all(),
            'giri_a_cui_partecipi' => $participations->map(fn (Ride $r) => $this->ride($r))->all(),
            'commenti' => $comments->map(fn (RideComment $c) => ['giro' => $c->ride?->name, 'testo' => $c->body, 'scritto_il' => $c->created_at?->toIso8601String()])->all(),
            'foto' => $photos->map(fn (RidePhoto $p) => ['file' => basename($p->path), 'caricata_il' => $p->created_at?->toIso8601String()])->all(),
        ];
    }

    private function ride(Ride $ride): array
    {
        return [
            'nome' => $ride->name,
            'inizio' => $ride->starts_at?->toIso8601String(),
            'fine' => $ride->ends_at?->toIso8601String(),
            'descrizione' => $ride->description,
        ];
    }

    private function addImage(ZipArchive $zip, ?string $path, string $folder): void
    {
        if (blank($path) || ! Storage::disk('public')->exists($path)) {
            return;
        }

        $zip->addFile(Storage::disk('public')->path($path), $folder.basename($path));
    }
}
