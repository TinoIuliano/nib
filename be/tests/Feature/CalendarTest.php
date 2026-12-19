<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CalendarTest extends TestCase
{
    use RefreshDatabase;

    public function test_eventi_e_gare_sono_pubblici_con_ricerca_e_regioni(): void
    {
        $this->get('/eventi')->assertOk()->assertSee('data-cal-search', false)->assertSee('Campania')->assertSee('Vesuvio Gravel');
        $this->get('/gare')->assertOk()->assertSee('data-cal-search', false)->assertSee('Giro d');
    }

    public function test_gare_includono_i_campionati_csi_e_le_date_da_definire(): void
    {
        $this->get('/gare')->assertOk()->assertSee('Campionato Nazionale di Ciclocross (CSI)')->assertSee('Date da definire')
            ->assertSee('Vicino a noi')->assertSee('data-cal-tipo', false);
        $this->get('/gare?vista=mesi')->assertOk()->assertSee('Gennaio 2027')->assertSee('Campionato Nazionale di Gravel (CSI)');
    }

    public function test_pagine_private_solo_per_loggati(): void
    {
        $this->get('/')->assertDontSee('/pagine/squadra', false)->assertDontSee('/pagine/completino', false)
            ->assertSee(route('events.index'), false)->assertSee(route('races.index'), false);
        $this->get('/pagine/squadra')->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())->get('/pagine/squadra')->assertOk();
    }

    public function test_il_saluto_non_e_nell_header_fuori_dalla_home(): void
    {
        $this->actingAs(User::factory()->create(['name' => 'Mario']))->get('/eventi')->assertDontSee('Ciao, Mario');
    }
}