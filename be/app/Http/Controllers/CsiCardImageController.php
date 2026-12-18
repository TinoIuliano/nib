<?php

namespace App\Http\Controllers;

use App\Models\CsiCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CsiCardImageController extends Controller
{
    /** L'immagine della tessera è visibile solo al socio titolare e a chi gestisce le tessere (admin e presidente). */
    public function __invoke(Request $request, CsiCard $card)
    {
        $viewer = $request->user();

        abort_unless($viewer->id === $card->user_id || $viewer->canManageCsiCards(), 403);

        abort_unless(Storage::disk(CsiCard::DISK)->exists($card->image_path), 404);

        return Storage::disk(CsiCard::DISK)->response($card->image_path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
