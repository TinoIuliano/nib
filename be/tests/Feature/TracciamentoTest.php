<?php

namespace Tests\Feature;

use App\Filament\Pages\Tracciamento;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TracciamentoTest extends TestCase
{
    use RefreshDatabase;

    private function utente(string $ruolo): User
    {
        $user = User::factory()->create();
        $user->forceFill(['approved_at' => now(), 'email_verified_at' => now()])->save();
        $user->assignRole(Role::findOrCreate($ruolo));

        return $user;
    }

    public function test_senza_tracciamento_il_sito_non_mostra_il_banner(): void
    {
        $this->get('/pagine/societa')->assertOk()->assertDontSee('data-cookie-banner', false)->assertDontSee('Gestisci cookie');
    }

    public function test_con_tracciamento_attivo_compaiono_banner_ma_non_lo_script(): void
    {
        SiteSetting::set(SiteSetting::GTM_ID, 'GTM-ABC1234');
        SiteSetting::set(SiteSetting::GTM_ENABLED, '1');

        $this->get('/pagine/societa')->assertOk()
            ->assertSee('data-gtm-id="GTM-ABC1234"', false)
            ->assertSee('Gestisci cookie')
            ->assertDontSee('googletagmanager.com/gtm.js', false);
    }

    public function test_disattivato_o_con_id_non_valido_il_banner_non_compare(): void
    {
        SiteSetting::set(SiteSetting::GTM_ID, 'GTM-ABC1234');
        SiteSetting::set(SiteSetting::GTM_ENABLED, '0');
        $this->get('/pagine/societa')->assertDontSee('data-cookie-banner', false);

        SiteSetting::set(SiteSetting::GTM_ID, '"><script>alert(1)</script>');
        SiteSetting::set(SiteSetting::GTM_ENABLED, '1');
        $this->get('/pagine/societa')->assertDontSee('data-cookie-banner', false);
    }

    public function test_solo_l_admin_accede_alla_pagina_e_salva(): void
    {
        $this->actingAs($this->utente('socio'))->get('/admin/tracciamento')->assertForbidden();

        $this->actingAs($this->utente('admin'));
        Livewire::test(Tracciamento::class)
            ->fillForm(['attivo' => true, 'gtm_id' => 'gtm-abc1234'])
            ->call('salva')
            ->assertHasNoFormErrors();

        $this->assertSame('GTM-ABC1234', SiteSetting::get(SiteSetting::GTM_ID));
        $this->assertSame('1', SiteSetting::get(SiteSetting::GTM_ENABLED));
    }

    public function test_id_non_valido_o_mancante_con_tracciamento_attivo_e_rifiutato(): void
    {
        $this->actingAs($this->utente('admin'));

        Livewire::test(Tracciamento::class)
            ->fillForm(['attivo' => true, 'gtm_id' => '<script>'])
            ->call('salva')
            ->assertHasFormErrors(['gtm_id']);

        Livewire::test(Tracciamento::class)
            ->fillForm(['attivo' => true, 'gtm_id' => ''])
            ->call('salva')
            ->assertHasFormErrors(['gtm_id' => 'required']);
    }
}