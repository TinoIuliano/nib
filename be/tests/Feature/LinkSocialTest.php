<?php

namespace Tests\Feature;

use App\Filament\Pages\LinkSocial;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LinkSocialTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        Role::findOrCreate('admin');

        return User::factory()->create()->assignRole('admin');
    }

    public function test_senza_link_le_icone_sono_visibili_ma_non_cliccabili(): void
    {
        $this->get('/')->assertOk()->assertSee('data-social-vuoto', false)->assertSee('social-chip', false)->assertDontSee('facebook.com');

        $html = (string) (new VerifyEmail)->toMail(User::factory()->create())->render();
        $this->assertStringContainsString('Instagram', $html);
        $this->assertStringNotContainsString('instagram.com', $html);
    }

    public function test_l_admin_salva_i_link_che_compaiono_nel_sito_e_nelle_mail(): void
    {
        Livewire::actingAs($this->admin())->test(LinkSocial::class)
            ->fillForm(['facebook' => 'https://www.facebook.com/napoliinbike', 'instagram' => '', 'tiktok' => ''])
            ->call('salva')
            ->assertHasNoFormErrors();

        $this->get('/')->assertSee('href="https://www.facebook.com/napoliinbike"', false);
        $html = (string) (new VerifyEmail)->toMail(User::factory()->create())->render();
        $this->assertStringContainsString('https://www.facebook.com/napoliinbike', $html);
    }

    public function test_dominio_o_protocollo_non_validi_sono_rifiutati(): void
    {
        Livewire::actingAs($this->admin())->test(LinkSocial::class)
            ->fillForm(['facebook' => 'https://example.com/x', 'instagram' => 'http://instagram.com/x'])
            ->call('salva')
            ->assertHasFormErrors(['facebook', 'instagram']);

        $this->assertNull(SiteSetting::get('social_facebook'));
    }

    public function test_solo_l_admin_accede_alla_pagina(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/link-social')->assertForbidden();
    }
}
