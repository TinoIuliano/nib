<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_404_mantiene_il_codice_ed_e_noindex(): void
    {
        $this->get('/pagina-inesistente')
            ->assertNotFound()
            ->assertSee('Questo indirizzo non è più valido')
            ->assertSee('noindex', false);
    }

    public function test_altri_codici_http_usano_le_pagine_dedicate(): void
    {
        foreach ([401, 403, 419, 429, 500, 503] as $codice) {
            Route::get("/_errore/{$codice}", fn () => abort($codice));
            $this->get("/_errore/{$codice}")->assertStatus($codice)->assertSee('noindex', false);
        }
    }
}
