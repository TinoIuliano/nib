<?php

namespace App\Http\Controllers;

use App\Models\GpxTrack;
use App\Models\Ride;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GpxTrackDownloadController extends Controller
{
    // Il file è scaricabile dal proprietario o da chi può vedere un giro che usa la traccia
    public function track(GpxTrack $track)
    {
        abort_unless($track->user_id === auth()->id(), 403);

        return $this->download($track);
    }

    public function ride(Ride $ride)
    {
        abort_unless($ride->gpxTrack, 404);

        return $this->download($ride->gpxTrack, $ride->name);
    }

    private function download(GpxTrack $track, ?string $name = null)
    {
        abort_unless(Storage::disk(GpxTrack::DISK)->exists($track->path), 404);

        return Storage::disk(GpxTrack::DISK)->download($track->path, (Str::slug($name ?? $track->name) ?: 'traccia').'.gpx', [
            'Content-Type' => 'application/gpx+xml',
            'X-Robots-Tag' => 'noindex',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
