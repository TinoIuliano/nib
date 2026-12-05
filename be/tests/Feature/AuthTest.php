<?php

namespace Tests\Feature;

use App\Livewire\Account\Profile;
use App\Livewire\Auth\Register;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_utente_si_registra_con_email_e_password(): void
    {
        Role::findOrCreate('socio');

        Livewire::test(Register::class)
            ->set('email', 'mario@example.com')
            ->set('password', 'Password#2026ok')
            ->set('password_confirmation', 'Password#2026ok')
            ->call('register')
            ->assertHasNoErrors();

        $user = User::where('email', 'mario@example.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('socio'));
        $this->assertSame('mario', $user->name);
    }

    public function test_pagine_pubbliche_rispondono(): void
    {
        foreach (['/', '/accedi', '/registrati', '/password-dimenticata'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_registrazione_senza_nome_e_profilo_modificabile(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)->test(Profile::class)
            ->set('first_name', 'Mario')
            ->set('last_name', 'Rossi')
            ->set('age', '42')
            ->set('weight', '72,5')
            ->set('strava_url', 'https://www.strava.com/athletes/123')
            ->set('phone', '+39 333 1234567')
            ->call('save')
            ->assertHasNoErrors()
            ->set('strava_url', 'https://strava.app.link/rMp9RLx3C8b')
            ->call('save')
            ->assertHasNoErrors();

        $user->refresh();
        $this->assertSame('Mario Rossi', $user->name);
        $this->assertSame(42, $user->age);
        $this->assertSame(72.5, $user->weight);
        $this->assertSame('https://strava.app.link/rMp9RLx3C8b', $user->strava_url);
    }

    public function test_profilo_rifiuta_dati_non_validi(): void
    {
        Livewire::actingAs(User::factory()->create())->test(Profile::class)
            ->set('first_name', 'www.sito.it')
            ->set('age', '5')
            ->set('weight', '700')
            ->set('strava_url', 'https://example.com/me')
            ->set('phone', 'abc')
            ->call('save')
            ->assertHasErrors(['first_name', 'age', 'weight', 'strava_url', 'phone']);
    }

    public function test_foto_profilo_e_sostituita_e_rimossa(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $component = Livewire::actingAs($user)->test(Profile::class)
            ->set('avatar', UploadedFile::fake()->image('a.jpg', 600, 600))
            ->call('save')
            ->assertHasNoErrors();

        $path = $user->fresh()->avatar_path;
        Storage::disk('public')->assertExists($path);

        $component->call('removeAvatar');
        Storage::disk('public')->assertMissing($path);
        $this->assertNull($user->fresh()->avatar_path);
    }

    public function test_profilo_richiede_login_e_area_personale_ha_il_pulsante(): void
    {
        $this->get(route('profile.edit'))->assertRedirect();
        $this->actingAs(User::factory()->create())->get(route('account.home'))->assertSee('Modifica profilo');
    }}
