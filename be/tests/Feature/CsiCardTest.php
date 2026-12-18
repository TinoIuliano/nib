<?php

namespace Tests\Feature;

use App\Livewire\Account\CsiCards;
use App\Models\CsiCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CsiCardTest extends TestCase
{
    use RefreshDatabase;

    private function utente(string $ruolo): User
    {
        Role::findOrCreate($ruolo);
        $user = User::factory()->create();
        $user->assignRole($ruolo);

        return $user;
    }

    public function test_solo_admin_e_presidente_vedono_pulsante_e_pagina(): void
    {
        $socio = $this->utente('socio');

        $this->actingAs($socio)->get(route('account.home'))->assertDontSee('data-tour="btn-tessere-csi"', false);
        $this->actingAs($socio)->get(route('home'))->assertDontSee('data-tour="btn-tessere-csi"', false);
        $this->actingAs($socio)->get(route('account.csi-cards'))->assertForbidden();

        foreach (['admin', 'presidente'] as $ruolo) {
            $user = $this->utente($ruolo);
            $this->actingAs($user)->get(route('home'))->assertSee('data-tour="btn-tessere-csi"', false);
            $this->actingAs($user)->get(route('account.csi-cards'))->assertOk();
        }
    }

    public function test_presidente_carica_sostituisce_e_rimuove_la_tessera(): void
    {
        Storage::fake('local');
        $presidente = $this->utente('presidente');
        $socio = $this->utente('socio');

        $this->actingAs($presidente);
        Livewire::test(CsiCards::class)
            ->call('startUpload', $socio->id)
            ->set('card', UploadedFile::fake()->image('tessera.jpg', 900, 510))
            ->call('save')
            ->assertHasNoErrors();

        $primo = $socio->csiCards()->first()->image_path;
        Storage::disk('local')->assertExists($primo);
        $this->assertSame($presidente->id, $socio->csiCards()->first()->uploaded_by);
        $this->assertSame((int) now()->year, $socio->csiCards()->first()->year);

        Livewire::test(CsiCards::class)
            ->call('startUpload', $socio->id)
            ->set('card', UploadedFile::fake()->image('nuova.png', 900, 510))
            ->call('save');

        Storage::disk('local')->assertMissing($primo);
        $this->assertSame(1, CsiCard::count());

        $path = $socio->csiCards()->first()->image_path;
        Livewire::test(CsiCards::class)->call('remove', $socio->id);
        $this->assertSame(0, CsiCard::count());
        Storage::disk('local')->assertMissing($path);
    }

    public function test_file_non_immagine_viene_rifiutato(): void
    {
        Storage::fake('local');
        $admin = $this->utente('admin');
        $socio = $this->utente('socio');

        Livewire::actingAs($admin)->test(CsiCards::class)
            ->call('startUpload', $socio->id)
            ->set('card', UploadedFile::fake()->create('x.pdf', 10, 'application/pdf'))
            ->call('save')
            ->assertHasErrors('card');

        $this->assertSame(0, CsiCard::count());
    }

    public function test_socio_non_puo_caricare(): void
    {
        $socio = $this->utente('socio');

        Livewire::actingAs($socio)->test(CsiCards::class)->assertForbidden();
    }

    public function test_immagine_visibile_solo_a_titolare_e_gestori(): void
    {
        Storage::fake('local');
        $socio = $this->utente('socio');
        $altro = $this->utente('socio');
        $admin = $this->utente('admin');

        Livewire::actingAs($admin)->test(CsiCards::class)
            ->call('startUpload', $socio->id)
            ->set('card', UploadedFile::fake()->image('t.jpg', 900, 510))
            ->call('save');

        $url = route('account.csi-card.image', $socio->csiCards()->first());

        $this->actingAs($socio)->get($url)->assertOk();
        $this->actingAs($admin)->get($url)->assertOk();
        $this->actingAs($altro)->get($url)->assertForbidden();
        auth()->logout();
        $this->get($url)->assertRedirect();
    }

    public function test_la_lista_mostra_lo_stato_per_anno_selezionato(): void
    {
        $admin = $this->utente('admin');
        $socio = $this->utente('socio');
        $socio->csiCards()->create(['year' => 2026, 'image_path' => 'csi-cards/x.webp']);
        $socio->csiCards()->create(['year' => 2027, 'image_path' => 'csi-cards/y.webp']);
        $senza = $this->utente('socio');

        $this->actingAs($admin);
        $test = Livewire::test(CsiCards::class)->assertSet('year', (int) now()->year);

        $test->call('selectYear', 2026)->assertSee('Tessera caricata')->assertSee('Tessera mancante');
        $this->assertContains(2027, \App\Models\CsiCard::years());
        $test->call('selectYear', 2027)->assertSet('year', 2027);
        $test->call('selectYear', 1999)->assertNotFound();
    }

    public function test_tessera_socio_mostra_la_tessera_solo_se_presente(): void
    {
        Storage::fake('local');
        $socio = $this->utente('socio');

        $this->actingAs($socio)->get(route('account.membership-card'))
            ->assertSee('Appena sarà pronta')->assertSee('data-csi-card', false)->assertDontSee('csi-front-img', false);

        $socio->csiCards()->create(['year' => 2026, 'image_path' => 'csi-cards/x.webp']);

        $this->actingAs($socio->fresh())->get(route('account.membership-card'))
            ->assertSee('data-csi-card', false)->assertSee('csi-front-img', false)->assertDontSee('Appena sarà pronta');
    }
}
