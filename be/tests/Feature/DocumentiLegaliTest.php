<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentiLegaliTest extends TestCase
{
    use RefreshDatabase;

    private function paginaPrivacy(): Page
    {
        return Page::updateOrCreate(['slug' => 'privacy'], ['title' => 'Privacy', 'content' => '<p>Testo privacy</p>', 'is_visible' => true]);
    }

    public function test_admin_vede_elenco_e_stampa(): void
    {
        $this->paginaPrivacy();
        $admin = User::factory()->create()->assignRole('admin');

        $this->actingAs($admin)->get('/admin/documenti-legali')->assertOk()->assertSee('Privacy');
        $this->actingAs($admin)->get('/admin/documenti/privacy/stampa')->assertOk()->assertSee('Testo privacy', false);
        $this->actingAs($admin)->get('/admin/documenti/tutti/stampa')->assertOk();
        $this->actingAs($admin)->get('/admin/documenti/non-legale/stampa')->assertNotFound();
    }

    public function test_non_admin_non_accede_alla_stampa(): void
    {
        $this->paginaPrivacy();

        $this->get('/admin/documenti/privacy/stampa')->assertRedirect();
        $this->actingAs(User::factory()->create())->get('/admin/documenti/privacy/stampa')->assertForbidden();
    }
}
