<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use App\Services\RideMapPreview;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class RidePreviewController extends Controller
{
    public function __invoke(Ride $ride, RideMapPreview $preview): Response
    {
        $path = $preview->path($ride);

        if ($path === null) {
            return redirect(asset('images/og-default.png'));
        }

        return (new BinaryFileResponse($path, 200, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'public, max-age=86400',
            'X-Robots-Tag' => 'noindex',
        ]));
    }
}
