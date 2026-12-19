<?php

namespace Tests\Feature;

use Tests\TestCase;

class GrandiGiriTest extends TestCase
{
    public function test_pagine_dei_grandi_giri_raggiungibili(): void
    {
        $this->get('/grandi-giri')->assertOk()->assertSee('Giro d');
        $this->get('/grandi-giri/giro-d-italia')->assertOk()->assertSee('2027');
        $this->get('/grandi-giri/giro-d-italia/2027')->assertOk()->assertSee('Napoli');
        $this->get('/grandi-giri/vuelta-a-espana')->assertOk()->assertSee('arriveranno a breve');
    }

    public function test_edizione_tour_de_france_2027_con_tappe(): void
    {
        $this->get('/grandi-giri/tour-de-france/2027')->assertOk()->assertSee('Col du Portet')->assertSee('Giorno di riposo');
    }

    public function test_giro_o_anno_inesistente_restituisce_404(): void
    {
        $this->get('/grandi-giri/giro-inesistente')->assertNotFound();
        $this->get('/grandi-giri/giro-d-italia/1999')->assertNotFound();
    }
}
