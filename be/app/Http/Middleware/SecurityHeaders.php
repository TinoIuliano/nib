<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    // 'unsafe-inline' e 'unsafe-eval' servono a Livewire e Alpine (usati anche da Filament).
    private const CSP = "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self' 'unsafe-inline'; "
        ."img-src 'self' data: blob: https://tile.openstreetmap.org; font-src 'self' data:; connect-src 'self' https://nominatim.openstreetmap.org; worker-src 'self' blob:; object-src 'none'; "
        ."base-uri 'self'; form-action 'self'; frame-ancestors 'self'";

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = [
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=()',
        ];

        // Con il server di sviluppo Vite (file "hot") gli asset arrivano da un'altra origine.
        if (! file_exists(public_path('hot'))) {
            $headers['Content-Security-Policy'] = SiteSetting::gtmAttivo() ? $this->cspConTagManager() : self::CSP;
        }

        if ($request->isSecure() && app()->isProduction()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000';
        }

        foreach ($headers as $name => $value) {
            $response->headers->set($name, $value);
        }

        return $response;
    }

    /** Con il tracciamento attivo apre la CSP ai soli domini di Google Tag Manager e Analytics. */
    private function cspConTagManager(): string
    {
        $google = 'https://www.googletagmanager.com';
        $misure = 'https://*.google-analytics.com https://*.analytics.google.com https://*.googletagmanager.com';

        return str_replace(
            ["script-src 'self'", 'img-src \'self\'', "connect-src 'self'"],
            ["script-src 'self' $google", "img-src 'self' $misure", "connect-src 'self' $misure"],
            self::CSP
        );
    }
}
