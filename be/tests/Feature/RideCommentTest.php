<?php

namespace Tests\Feature;

use App\Livewire\Rides\RideComments;
use App\Models\Ride;
use App\Models\RideComment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RideCommentTest extends TestCase
{
    use RefreshDatabase;

    private function giro(): Ride
    {
        return User::factory()->create()->organizedRides()->create([
            'name' => 'Giro', 'starts_at' => now()->addDay(), 'ends_at' => now()->addDay()->addHours(2),
            'difficulty' => 'facile', 'meeting_lat' => 40.83, 'meeting_lng' => 14.25,
        ]);
    }

    private function utente(?string $ruolo = null): User
    {
        $user = User::factory()->create();

        if ($ruolo) {
            Role::findOrCreate($ruolo, 'web');
            $user->assignRole($ruolo);
        }

        return $user;
    }

    public function test_socio_commenta_e_risponde(): void
    {
        $ride = $this->giro();
        $user = $this->utente();

        Livewire::actingAs($user)->test(RideComments::class, ['ride' => $ride])
            ->set('body', 'Bel giro')
            ->call('addComment')
            ->assertHasNoErrors();

        $primo = $ride->comments()->first();
        $this->assertNull($primo->parent_id);

        Livewire::actingAs($this->utente())->test(RideComments::class, ['ride' => $ride])
            ->call('startReply', $primo->id)
            ->set('replyBody', 'Concordo')
            ->call('addReply');

        $this->assertDatabaseHas('ride_comments', ['body' => 'Concordo', 'parent_id' => $primo->id]);
    }

    public function test_commento_conserva_le_emoji(): void
    {
        $ride = $this->giro();

        Livewire::actingAs($this->utente())->test(RideComments::class, ['ride' => $ride])
            ->set('body', 'Che bel giro 🚴🔥❤️')
            ->call('addComment')
            ->assertSee('Che bel giro 🚴🔥❤️');

        $this->assertSame('Che bel giro 🚴🔥❤️', $ride->comments()->first()->body);
    }

    public function test_link_vietati_in_commenti_e_giri(): void
    {
        $ride = $this->giro();
        $user = $this->utente();

        foreach (['vedi https://example.org', 'vai su www.sito.it', 'scrivi a pippo.com', 'sito.xx/pagina'] as $testo) {
            Livewire::actingAs($user)->test(RideComments::class, ['ride' => $ride])
                ->set('body', $testo)->call('addComment')->assertHasErrors('body');
        }

        Livewire::actingAs($user)->test(RideComments::class, ['ride' => $ride])
            ->set('body', 'Ci vediamo alle 9.30, che bello!')->call('addComment')->assertHasNoErrors();

        Livewire::actingAs($user)->test(\App\Livewire\Rides\CreateRide::class)
            ->set('name', 'Giro www.spam.it')->set('description', 'http://x.it')
            ->call('save')->assertHasErrors(['name', 'description']);
    }

    public function test_commento_vuoto_o_utente_non_approvato(): void
    {
        $ride = $this->giro();

        Livewire::actingAs($this->utente())->test(RideComments::class, ['ride' => $ride])
            ->call('addComment')->assertHasErrors('body');

        Livewire::actingAs(User::factory()->create(['approved_at' => null]))->test(RideComments::class, ['ride' => $ride])
            ->set('body', 'x')->call('addComment')->assertForbidden();
    }

    public function test_autore_modifica_ed_elimina_entro_5_minuti(): void
    {
        $ride = $this->giro();
        $user = $this->utente();
        $c = $ride->comments()->create(['user_id' => $user->id, 'body' => 'a']);

        Livewire::actingAs($user)->test(RideComments::class, ['ride' => $ride])
            ->call('startEdit', $c->id)->set('editBody', 'b')->call('saveEdit');
        $this->assertSame('b', $c->fresh()->body);

        Livewire::actingAs($user)->test(RideComments::class, ['ride' => $ride])
            ->call('deleteComment', $c->id);
        $this->assertModelMissing($c);
    }

    public function test_commento_congelato_dopo_5_minuti_o_con_risposte(): void
    {
        $ride = $this->giro();
        $user = $this->utente();

        $vecchio = $ride->comments()->create(['user_id' => $user->id, 'body' => 'a']);
        $vecchio->forceFill(['created_at' => now()->subMinutes(6)])->save();

        $risposto = $ride->comments()->create(['user_id' => $user->id, 'body' => 'b']);
        $ride->comments()->create(['user_id' => $this->utente()->id, 'parent_id' => $risposto->id, 'body' => 'r']);

        foreach ([$vecchio, $risposto] as $c) {
            Livewire::actingAs($user)->test(RideComments::class, ['ride' => $ride])
                ->call('startEdit', $c->id)->assertForbidden();
            Livewire::actingAs($user)->test(RideComments::class, ['ride' => $ride])
                ->call('deleteComment', $c->id)->assertForbidden();
        }
    }

    public function test_moderatore_e_admin_gestiscono_commenti_congelati(): void
    {
        $ride = $this->giro();
        $autore = $this->utente();
        $c = $ride->comments()->create(['user_id' => $autore->id, 'body' => 'a']);
        $c->forceFill(['created_at' => now()->subHour()])->save();

        Livewire::actingAs($this->utente('moderatore'))->test(RideComments::class, ['ride' => $ride])
            ->call('startEdit', $c->id)->set('editBody', 'mod')->call('saveEdit');
        $this->assertSame('mod', $c->fresh()->body);

        Livewire::actingAs($this->utente('admin'))->test(RideComments::class, ['ride' => $ride])
            ->call('deleteComment', $c->id);
        $this->assertModelMissing($c);
    }

    public function test_altro_socio_non_gestisce_commento_altrui(): void
    {
        $ride = $this->giro();
        $c = $ride->comments()->create(['user_id' => $this->utente()->id, 'body' => 'a']);

        Livewire::actingAs($this->utente())->test(RideComments::class, ['ride' => $ride])
            ->call('deleteComment', $c->id)->assertForbidden();
    }
}
