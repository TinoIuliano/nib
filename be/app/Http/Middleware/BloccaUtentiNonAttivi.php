<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Chiude subito la sessione di chi è stato sospeso o a cui è stata revocata l'approvazione */
class BloccaUtentiNonAttivi
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && ! $user->isAdmin() && ($user->isSuspended() || ! $user->isApproved())) {
            $messaggio = $user->isSuspended()
                ? __('Il tuo account è sospeso. Per informazioni contatta un amministratore.')
                : __('Il tuo account è in attesa di approvazione da parte di un amministratore.');

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('status', $messaggio);
        }

        return $next($request);
    }
}
