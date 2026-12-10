<?php

namespace Tests\Feature;

use App\Filament\Resources\Sponsors\Pages\CreateSponsor;
use App\Models\Sponsor;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SponsorTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_e_pagina_mostrano_i_soli_sponsor_attivi_con_alt_e_link(): void
    {
        Sponsor::create(['name' => 'Bici Rossi', 'url' => 'https://rossi.example', 'logo_path' => 'sponsors/a.webp', 'position' => 1]);
        Sponsor::create(['name' => 'Nascosto', 'url' => 'https://nascosto.example', 'logo_path' => 'sponsors/b.webp', 'position' => 2, 'is_active' => false]);

        foreach (['/', '/sponsor'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('alt="Bici Rossi"', false)
                ->assertSee('https://rossi.example', false)
                ->assertDontSee('Nascosto');
        }
    }

    public function test_senza_sponsor_il_riquadro_in_home_non_compare(): void
    {
        $this->get('/')->assertOk()->assertDontSee('I nostri sponsor');
        $this->get('/sponsor')->assertOk()->assertSee('Nessuno sponsor al momento.');
    }

    public function test_la_pagina_sponsor_e_nel_menu_e_nella_sitemap(): void
    {
        $this->get('/')->assertSee(route('sponsors.index'), false);
        $this->get('/sitemap.xml')->assertSee(route('sponsors.index'), false);
    }

    public function test_l_admin_crea_uno_sponsor_con_logo_ottimizzato(): void
    {
        Storage::fake('public');
        Role::findOrCreate('admin');
        $this->actingAs(tap(User::factory()->create(), fn (User $u) => $u->assignRole('admin')));
        Filament::setCurrentPanel('admin');

        Livewire::test(CreateSponsor::class)
            ->fillForm(['name' => 'Bici Rossi', 'url' => 'https://rossi.example', 'logo_path' => [UploadedFile::fake()->image('logo.png', 300, 200)]])
            ->call('create')
            ->assertHasNoFormErrors();

        $sponsor = Sponsor::firstOrFail();
        $this->assertStringEndsWith('.webp', $sponsor->logo_path);
        Storage::disk('public')->assertExists($sponsor->logo_path);

        $sponsor->delete();
        Storage::disk('public')->assertMissing($sponsor->logo_path);
    }
}
