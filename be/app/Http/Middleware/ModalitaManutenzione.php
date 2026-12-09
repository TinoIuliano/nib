<?php

namespace App\Http\Middleware;

use App\Support\Manutenzione;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ModalitaManutenzione
{
    /** Percorsi sempre raggiungibili, necessari agli admin per autenticarsi e usare il pannello (Livewire usa anche un prefisso con hash). */
    private const PERCORSI_LIBERI = ['admin', 'admin/*', 'livewire-*/*', 'livewire/*', 'up'];

    public function handle(Request $request, Closure $next): Response
    {
        if (! Manutenzione::attiva() || $request->is(self::PERCORSI_LIBERI) || $request->user()?->isAdmin()) {
            return $next($request);
        }

        return response()->view('manutenzione', ['messaggio' => Manutenzione::messaggio(), 'ritorno' => Manutenzione::ritorno()], 503, ['Retry-After' => 3600]);
    }
}
