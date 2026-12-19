<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class GrandiGiriController extends Controller
{
    public function index(): View
    {
        return view('grandi-giri.index', ['giri' => config('grandi_giri')]);
    }

    public function giro(string $giro): View
    {
        return view('grandi-giri.giro', ['slug' => $giro, 'giro' => $this->trovaGiro($giro)]);
    }

    public function edizione(string $giro, int $anno): View
    {
        $dati = $this->trovaGiro($giro);
        $edizione = $dati['edizioni'][$anno] ?? abort(404);

        return view('grandi-giri.edizione', ['slug' => $giro, 'giro' => $dati, 'anno' => $anno, 'edizione' => $edizione]);
    }

    private function trovaGiro(string $slug): array
    {
        return config('grandi_giri.'.$slug) ?? abort(404);
    }
}
