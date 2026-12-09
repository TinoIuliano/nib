<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Manutenzione;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManutenzioneTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Manutenzione::disattiva();
        parent::tearDown();
    }

    public function test_sito_raggiungibile_senza_manutenzione(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_visitatori_vedono_503_con_messaggio(): void
    {
        Manutenzione::attivaCon('Aggiornamento in corso', 'domani');

        $this->get('/')
            ->assertStatus(503)
            ->assertSee('Sito in manutenzione')
            ->assertSee('Aggiornamento in corso')
            ->assertSee('domani');
    }

    public function test_admin_naviga_normalmente_e_login_admin_resta_libero(): void
    {
        Manutenzione::attivaCon();

        $this->get('/admin/login')->assertOk();

        $admin = User::factory()->create()->assignRole('admin');
        $this->actingAs($admin)->get('/')->assertOk();
    }
}
