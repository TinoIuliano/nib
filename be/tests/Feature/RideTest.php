<?php

namespace Tests\Feature;

use App\Livewire\Rides\CreateRide;
use App\Livewire\Rides\RideDetail;
use App\Livewire\Rides\RideList;
use App\Models\Ride;
use App\Models\User;
use App\Notifications\NewRideCreated;
use App\Notifications\RideParticipantJoined;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RideTest extends TestCase
{
    use RefreshDatabase;

    private function giro(User $organizer, array $attrs = []): Ride
    {
        return $organizer->organizedRides()->create($attrs + [
            'name' => 'Giro del lungomare',
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHours(2),
            'difficulty' => 'facile',
            'meeting_lat' => 40.83,
            'meeting_lng' => 14.25,
        ]);
    }

    public function test_home_ha_il_pulsante_crea_un_giro(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Crea Giro');
    }

    public function test_utente_crea_un_giro(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)->test(CreateRide::class)
            ->set('name', 'Giro a Posillipo')
            ->set('starts_at', now()->addDays(2)->format('Y-m-d\TH:i'))
            ->set('ends_at', now()->addDays(2)->addHours(3)->format('Y-m-d\TH:i'))
            ->set('difficulty', 'medio')
            ->set('meeting_lat', 40.8)
            ->set('meeting_lng', 14.2)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('rides', ['name' => 'Giro a Posillipo', 'user_id' => $user->id, 'description' => null]);
    }

    public function test_campi_obbligatori_e_fine_dopo_inizio(): void
    {
        Livewire::actingAs(User::factory()->create())->test(CreateRide::class)
            ->call('save')
            ->assertHasErrors(['name', 'starts_at', 'ends_at', 'difficulty', 'meeting_lat'])
            ->set('name', 'x')
            ->set('starts_at', now()->addDays(2)->format('Y-m-d\TH:i'))
            ->set('ends_at', now()->addDay()->format('Y-m-d\TH:i'))
            ->set('difficulty', 'impossibile')
            ->call('save')
            ->assertHasErrors(['ends_at', 'difficulty']);
    }

    public function test_giro_virtuale_richiede_piattaforma_e_non_ha_punto_di_incontro(): void
    {
        $user = User::factory()->create();
        $form = fn () => Livewire::actingAs($user)->test(CreateRide::class)
            ->set('type', 'virtuale')
            ->set('name', 'Giro su MyWhoosh')
            ->set('starts_at', now()->addDays(2)->format('Y-m-d\TH:i'))
            ->set('ends_at', now()->addDays(2)->addHours(2)->format('Y-m-d\TH:i'))
            ->set('difficulty', 'medio');

        $form()->call('save')->assertHasErrors(['virtual_platform'])->assertHasNoErrors(['meeting_lat']);
        $form()->set('virtual_platform', 'sconosciuta')->call('save')->assertHasErrors(['virtual_platform']);
        $form()->set('virtual_platform', 'mywhoosh')->set('virtual_link', 'http://esempio.it')->call('save')->assertHasErrors(['virtual_link']);

        $form()->set('virtual_platform', 'mywhoosh')->set('virtual_link', 'https://esempio.it/gruppo')
            ->call('save')->assertHasNoErrors()->assertRedirect(route('home'));

        $ride = Ride::where('name', 'Giro su MyWhoosh')->firstOrFail();
        $this->assertTrue($ride->isVirtual());
        $this->assertNull($ride->meeting_lat);
        $this->assertSame('MyWhoosh', $ride->platformLabel());

        $this->actingAs($user)->get(route('rides.show', $ride))->assertOk()->assertSee('MyWhoosh')->assertSee('Virtuale');
        $this->get(route('rides.preview', $ride))->assertRedirect();
    }

    public function test_pagina_creazione_richiede_login(): void
    {
        $this->get(route('rides.create'))->assertRedirect(route('login'));
    }

    public function test_home_elenca_i_giri_per_data_decrescente(): void
    {
        $user = User::factory()->create();
        $this->giro($user, ['name' => 'Giro vicino', 'starts_at' => now()->addDay(), 'ends_at' => now()->addDay()->addHour()]);
        $this->giro($user, ['name' => 'Giro lontano', 'starts_at' => now()->addDays(10), 'ends_at' => now()->addDays(10)->addHour()]);

        $this->actingAs($user)->get('/')->assertOk()->assertSeeInOrder(['Giro lontano', 'Giro vicino']);
    }

    public function test_ospite_non_vede_i_giri_in_home(): void
    {
        $this->giro(User::factory()->create(['name' => 'Luca Bianchi']));

        $this->get('/')->assertOk()->assertDontSee('Giro del lungomare')->assertDontSee('Luca Bianchi');
    }

    public function test_dettaglio_giro_mostra_organizzatore_e_anteprima_mappa(): void
    {
        $ride = $this->giro(User::factory()->create(['name' => 'Luca Bianchi']));

        $this->get(route('rides.show', $ride))
            ->assertOk()
            ->assertSee($ride->name)
            ->assertDontSee('Luca Bianchi')
            ->assertSee('property="og:image" content="'.route('rides.preview', $ride), false)
            ->assertSee('summary_large_image', false)
            ->assertSee('noindex', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->actingAs(User::factory()->create())
            ->get(route('rides.show', $ride))
            ->assertOk()
            ->assertSee('Luca Bianchi')
            ->assertSee('ride-organizer', false)
            ->assertSee('ridePreview(40.83, 14.25, ', false);
    }

    public function test_anteprima_giro_genera_la_mappa_del_punto_di_incontro_e_la_mette_in_cache(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        $tile = imagecreatetruecolor(256, 256);
        ob_start();
        imagepng($tile);
        \Illuminate\Support\Facades\Http::fake(['tile.openstreetmap.org/*' => \Illuminate\Support\Facades\Http::response(ob_get_clean())]);

        $ride = $this->giro(User::factory()->create());

        $this->get(route('rides.preview', $ride))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('X-Robots-Tag', 'noindex');

        \Illuminate\Support\Facades\Storage::disk('local')->assertExists('ride-previews/'.$ride->id.'-'.app(\App\Services\RideMapPreview::class)->version($ride).'.jpg');
    }

    public function test_anteprima_giro_senza_tile_ripiega_sul_logo(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        \Illuminate\Support\Facades\Http::fake(['tile.openstreetmap.org/*' => \Illuminate\Support\Facades\Http::response('', 500)]);

        $this->get(route('rides.preview', $this->giro(User::factory()->create())))
            ->assertRedirect(asset('images/og-default.png'));
    }

    public function test_dettaglio_giro_usa_il_nickname_dell_organizzatore(): void
    {
        $ride = $this->giro(User::factory()->create(['name' => 'Luca Bianchi', 'nickname' => 'Lucky']));

        $this->actingAs(User::factory()->create())
            ->get(route('rides.show', $ride))
            ->assertOk()
            ->assertSee('Lucky')
            ->assertDontSee('Luca Bianchi');
    }

    private function giroPassato(User $organizer, array $attrs = []): Ride
    {
        return $this->giro($organizer, $attrs + ['starts_at' => now()->subDays(3), 'ends_at' => now()->subDays(3)->addHours(2)]);
    }

    public function test_storico_elenca_solo_giri_conclusi_in_ordine_decrescente_e_la_home_no(): void
    {
        $organizer = User::factory()->create();
        $this->giroPassato($organizer, ['name' => 'Vecchio uno', 'starts_at' => now()->subDays(10), 'ends_at' => now()->subDays(10)->addHour()]);
        $this->giroPassato($organizer, ['name' => 'Recente due']);
        $this->giro($organizer, ['name' => 'Futuro tre']);

        $this->actingAs(User::factory()->create())->get(route('rides.history'))
            ->assertSeeInOrder(['Recente due', 'Vecchio uno'])
            ->assertDontSee('Futuro tre');

        $this->get('/')->assertSee('Futuro tre')->assertDontSee('Recente due');
    }

    public function test_storico_richiede_login_e_la_voce_di_menu_e_solo_per_loggati(): void
    {
        $this->get(route('rides.history'))->assertRedirect(route('login'));
        $this->get('/')->assertDontSee('Storico Giri');
        $this->actingAs(User::factory()->create())->get('/')->assertSee('Storico Giri');
    }

    public function test_giro_passato_non_modificabile_ne_eliminabile_dall_organizzatore(): void
    {
        $organizer = User::factory()->create();
        $ride = $this->giroPassato($organizer);

        $this->actingAs($organizer)->get(route('rides.edit', $ride))->assertForbidden();

        Livewire::actingAs($organizer)->test(RideDetail::class, ['ride' => $ride])->call('deleteRide')->assertForbidden();
        $this->assertDatabaseHas('rides', ['id' => $ride->id]);
    }

    public function test_giro_concluso_non_accetta_modifiche_di_partecipanti_e_salvataggio(): void
    {
        $organizer = User::factory()->create();
        $ride = $this->giroPassato($organizer);
        $socio = User::factory()->create();

        Livewire::actingAs($organizer)->test(RideDetail::class, ['ride' => $ride])
            ->set('newParticipantId', (string) $socio->id)->call('addParticipant')->assertForbidden();
        $this->assertDatabaseMissing('ride_user', ['ride_id' => $ride->id, 'user_id' => $socio->id]);

        // Giro concluso mentre il form di modifica era aperto
        $aperto = $this->giro($organizer);
        $componente = Livewire::actingAs($organizer)->test(CreateRide::class, ['ride' => $aperto]);
        $aperto->update(['starts_at' => now()->subDay(), 'ends_at' => now()->subHour()]);
        $componente->set('name', 'Nuovo nome')->call('save')->assertForbidden();
    }

    private function conRuolo(string $role): User
    {
        Role::findOrCreate($role);

        return tap(User::factory()->create(), fn (User $user) => $user->assignRole($role));
    }

    public function test_moderatore_modifica_giro_e_partecipanti_ma_non_lo_elimina(): void
    {
        $ride = $this->giro(User::factory()->create());
        $moderatore = $this->conRuolo('moderatore');
        $socio = User::factory()->create();

        $this->actingAs($moderatore)->get(route('rides.edit', $ride))->assertOk();

        Livewire::actingAs($moderatore)->test(RideDetail::class, ['ride' => $ride])
            ->set('newParticipantId', (string) $socio->id)
            ->call('addParticipant');
        $this->assertTrue($ride->participants()->whereKey($socio->id)->exists());

        Livewire::actingAs($moderatore)->test(RideDetail::class, ['ride' => $ride])
            ->call('removeParticipant', $socio->id)
            ->call('deleteRide')->assertForbidden();
        $this->assertFalse($ride->participants()->whereKey($socio->id)->exists());
        $this->assertDatabaseHas('rides', ['id' => $ride->id]);
    }

    public function test_moderatore_non_modifica_giri_passati(): void
    {
        $ride = $this->giroPassato(User::factory()->create());

        $this->actingAs($this->conRuolo('moderatore'))->get(route('rides.edit', $ride))->assertForbidden();
    }

    public function test_socio_non_gestisce_i_giri_degli_altri(): void
    {
        $ride = $this->giro(User::factory()->create());
        $socio = $this->conRuolo('socio');

        $this->actingAs($socio)->get(route('rides.edit', $ride))->assertForbidden();
        Livewire::actingAs($socio)->test(RideDetail::class, ['ride' => $ride])->call('removeParticipant', 1)->assertForbidden();
    }

    public function test_admin_modifica_ed_elimina_anche_giri_altrui_e_passati(): void
    {
        $admin = $this->conRuolo('admin');
        $passato = $this->giroPassato(User::factory()->create());
        $futuro = $this->giro(User::factory()->create());

        $this->actingAs($admin)->get(route('rides.edit', $passato))->assertOk();

        Livewire::actingAs($admin)->test(RideDetail::class, ['ride' => $passato])->call('deleteRide');
        Livewire::actingAs($admin)->test(RideDetail::class, ['ride' => $futuro])->call('deleteRide');

        $this->assertDatabaseCount('rides', 0);
    }

    public function test_organizzatore_modifica_il_giro(): void
    {
        $organizer = User::factory()->create();
        $ride = $this->giro($organizer);

        Livewire::actingAs($organizer)->test(CreateRide::class, ['ride' => $ride])
            ->assertSet('name', $ride->name)
            ->assertSet('meeting_lat', (float) $ride->meeting_lat)
            ->set('name', 'Nome nuovo')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('rides.show', $ride));

        $this->assertSame('Nome nuovo', $ride->fresh()->name);
    }

    public function test_solo_l_organizzatore_puo_modificare(): void
    {
        $ride = $this->giro(User::factory()->create());

        $this->actingAs(User::factory()->create())->get(route('rides.edit', $ride))->assertForbidden();
    }

    public function test_organizzatore_elimina_il_giro_senza_nuovo_organizzatore(): void
    {
        $organizer = User::factory()->create();
        $ride = $this->giro($organizer);
        $ride->participants()->attach(User::factory()->create()->id);

        Livewire::actingAs($organizer)->test(RideDetail::class, ['ride' => $ride])
            ->call('deleteRide')
            ->assertRedirect(route('home'));

        $this->assertDatabaseMissing('rides', ['id' => $ride->id]);
        $this->assertDatabaseCount('ride_user', 0);
    }

    public function test_organizzatore_passa_il_giro_a_un_altro_utente(): void
    {
        $organizer = User::factory()->create();
        $nuovo = User::factory()->create();
        $ride = $this->giro($organizer);
        $ride->participants()->attach($nuovo->id);

        Livewire::actingAs($organizer)->test(RideDetail::class, ['ride' => $ride])
            ->set('newOrganizerId', (string) $nuovo->id)
            ->call('deleteRide')
            ->assertRedirect(route('home'));

        $this->assertDatabaseHas('rides', ['id' => $ride->id, 'user_id' => $nuovo->id]);
        $this->assertFalse($ride->participants()->whereKey($nuovo->id)->exists());
    }

    public function test_solo_l_organizzatore_puo_eliminare(): void
    {
        $ride = $this->giro(User::factory()->create());

        Livewire::actingAs(User::factory()->create())->test(RideDetail::class, ['ride' => $ride])
            ->call('deleteRide')
            ->assertForbidden();

        $this->assertDatabaseHas('rides', ['id' => $ride->id]);
    }

    public function test_partecipa_e_toglie_la_partecipazione(): void
    {
        $organizer = User::factory()->create();
        $user = User::factory()->create(['name' => 'Mario Rossi']);
        $ride = $this->giro($organizer);

        $component = Livewire::actingAs($user)->test(RideList::class)
            ->call('toggleParticipation', $ride->id)
            ->assertSee('Mario Rossi');
        $this->assertTrue($ride->participants()->whereKey($user->id)->exists());

        $component->call('toggleParticipation', $ride->id);
        $this->assertFalse($ride->participants()->whereKey($user->id)->exists());
    }

    public function test_nuovo_giro_avvisa_i_soci_attivi_ma_non_l_organizzatore(): void
    {
        Notification::fake();
        $organizer = User::factory()->create();
        $socio = User::factory()->create();
        $inAttesa = User::factory()->create(['approved_at' => null]);

        Livewire::actingAs($organizer)->test(CreateRide::class)
            ->set('name', 'Giro a Posillipo')
            ->set('starts_at', now()->addDays(2)->format('Y-m-d\TH:i'))
            ->set('ends_at', now()->addDays(2)->addHours(3)->format('Y-m-d\TH:i'))
            ->set('difficulty', 'medio')
            ->set('meeting_lat', 40.8)
            ->set('meeting_lng', 14.2)
            ->call('save');

        Notification::assertSentTo($socio, NewRideCreated::class);
        Notification::assertNotSentTo([$organizer, $inAttesa], NewRideCreated::class);
    }

    public function test_iscrizione_avvisa_l_organizzatore_solo_quando_ci_si_iscrive(): void
    {
        Notification::fake();
        $organizer = User::factory()->create();
        $user = User::factory()->create();
        $ride = $this->giro($organizer);

        $component = Livewire::actingAs($user)->test(RideList::class)->call('toggleParticipation', $ride->id);
        Notification::assertSentToTimes($organizer, RideParticipantJoined::class, 1);

        $component->call('toggleParticipation', $ride->id);
        Notification::assertSentToTimes($organizer, RideParticipantJoined::class, 1);
    }

    public function test_organizzatore_non_partecipa_al_proprio_giro(): void
    {
        $organizer = User::factory()->create();
        $ride = $this->giro($organizer);

        Livewire::actingAs($organizer)->test(RideList::class)->call('toggleParticipation', $ride->id);

        $this->assertSame(0, $ride->participants()->count());
    }

    public function test_utente_non_approvato_non_partecipa(): void
    {
        $ride = $this->giro(User::factory()->create());
        $pending = User::factory()->create(['approved_at' => null]);

        Livewire::actingAs($pending)->test(RideList::class)->call('toggleParticipation', $ride->id)->assertForbidden();
    }
}
