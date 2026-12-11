<?php

namespace App\Http\Middleware;

use App\Models\Ride;
use App\Services\RideMapPreview;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Agli ospiti (e ai crawler dei social) mostra solo i meta tag di condivisione del giro,
 * senza dati personali, poi li porta al login. Gli utenti autenticati proseguono normalmente.
 */
class RideSharePreview
{
    public function __construct(private RideMapPreview $preview)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            return $next($request);
        }

        $ride = $request->route('ride');
        $ride = $ride instanceof Ride ? $ride : Ride::findOrFail($ride);

        $request->session()->put('url.intended', $request->url());

        return response()
            ->view('rides.share-preview', [
                'ride' => $ride,
                'imageUrl' => route('rides.preview', $ride).'?v='.$this->preview->version($ride),
            ])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
