<?php

namespace Tests\Feature;

use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        Role::findOrCreate('admin');

        return tap(User::factory()->create(), fn (User $user) => $user->assignRole('admin'));
    }

    public function test_le_pagine_sono_nel_menu_in_ordine(): void
    {
        $this->get('/')
            ->assertSeeInOrder(['Società', 'Eventi', 'Gare']);
        $this->actingAs(User::factory()->create())->get('/')->assertSeeInOrder(['Società', 'Eventi', 'Gare', 'Squadra', 'Completino']);
    }

    public function test_pagina_vuota_mostra_resta_connesso(): void
    {
        $this->actingAs(User::factory()->create())->get(route('pages.show', 'completino'))
            ->assertOk()
            ->assertSee('Resta connesso, arriverà a breve.');
    }

    public function test_pagina_con_contenuto_e_pagina_nascosta(): void
    {
        Page::where('slug', 'societa')->update(['content' => '<p>Contenuto di prova</p>']);
        Page::where('slug', 'squadra')->update(['is_visible' => false]);

        $this->get(route('pages.show', 'societa'))->assertSee('Contenuto di prova')->assertDontSee('Resta connesso');
        $this->actingAs(User::factory()->create());
        $this->get(route('pages.show', 'squadra'))->assertNotFound();
        $this->get('/')->assertDontSee('Squadra');
    }

    public function test_admin_modifica_e_riordina_le_pagine(): void
    {
        $this->actingAs($this->admin());
        $page = Page::where('slug', 'completino')->first();

        Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])
            ->fillForm(['title' => 'Maglia'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Maglia', $page->fresh()->title);

        Livewire::test(ListPages::class)
            ->call('reorderTable', Page::orderByDesc('position')->pluck('id')->all());

        $this->assertSame('storico-giri', Page::orderBy('position')->first()->slug);
    }

    public function test_squadra_elenca_i_profili_attivi_in_ordine_alfabetico(): void
    {
        $viewer = User::factory()->create();
        User::factory()->create(['first_name' => 'Zeno', 'last_name' => 'Rossi', 'age' => 40, 'weight' => 70.5, 'phone' => '333 1234567', 'strava_url' => 'https://www.strava.com/athletes/1', 'approved_at' => now(), 'email_verified_at' => now()]);
        User::factory()->create(['first_name' => 'Anna', 'last_name' => 'Verdi', 'approved_at' => now(), 'email_verified_at' => now()]);
        User::factory()->create(['first_name' => 'Aaron', 'last_name' => 'Nonattivo', 'approved_at' => null, 'email_verified_at' => now()]);

        $this->actingAs($viewer)->get(route('pages.show', 'squadra'))
            ->assertOk()
            ->assertSeeInOrder(['Anna Verdi', 'Zeno Rossi'])
            ->assertSee('70,5 kg')
            ->assertSee('40 anni')
            ->assertSee('333 1234567')
            ->assertSee('https://www.strava.com/athletes/1', false)
            ->assertDontSee('Aaron Nonattivo');
    }

    public function test_societa_mostra_presidente_sopra_e_consiglieri_sotto(): void
    {
        Role::findOrCreate('presidente');
        Role::findOrCreate('consigliere');
        $dati = ['approved_at' => now(), 'email_verified_at' => now()];
        $presidente = User::factory()->create($dati + ['first_name' => 'Paolo', 'last_name' => 'Capo', 'email' => 'capo@example.com']);
        $presidente->assignRole('presidente');
        foreach (['Zoe Verdi', 'Ada Bianchi'] as $nome) {
            [$first, $last] = explode(' ', $nome);
            User::factory()->create($dati + ['first_name' => $first, 'last_name' => $last])->assignRole('consigliere');
        }

        $this->get(route('pages.show', 'societa'))
            ->assertOk()
            ->assertSeeInOrder(['Paolo Capo', 'Ada Bianchi', 'Zoe Verdi'])
            ->assertDontSee('capo@example.com');

        $this->actingAs(User::factory()->create())->get(route('pages.show', 'societa'))
            ->assertSee('capo@example.com');
    }

    public function test_societa_senza_presidente_mostra_da_nominare(): void
    {
        $this->get(route('pages.show', 'societa'))->assertSee('Da nominare');
    }}
