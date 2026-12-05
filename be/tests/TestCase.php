<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Nessuna richiesta reale verso i feed RSS: i test che servono notizie le simulano con Http::fake
        Http::preventStrayRequests();
    }
}
