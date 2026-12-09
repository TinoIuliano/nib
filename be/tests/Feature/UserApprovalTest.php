<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Livewire\Auth\Login;
use App\Models\User;
use App\Notifications\NewUserToApprove;
use App\Notifications\UserApproved;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserApprovalTest extends TestCase
{
    use RefreshDatabase;

    private function utenteInAttesa(): User
    {
        return User::factory()->create(['password' => 'Password#12345', 'approved_at' => null]);
    }

    public function test_admin_assegna_il_ruolo_a_un_utente(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $utente = User::factory()->create();
        $utente->assignRole('socio');

        $this->actingAs($admin);

        Livewire::test(EditUser::class, ['record' => $utente->getRouteKey()])
            ->fillForm(['roles' => ['moderatore']])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($utente->fresh()->hasRole('moderatore'));
        $this->assertFalse($utente->fresh()->hasRole('socio'));
    }

    public function test_utente_non_approvato_non_puo_accedere(): void
    {
        $user = $this->utenteInAttesa();

        Livewire::test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'Password#12345')
            ->call('login')
            ->assertHasErrors('email');

        $this->assertGuest();
    }

    public function test_utente_approvato_accede(): void
    {
        $user = $this->utenteInAttesa();
        $user->forceFill(['approved_at' => now()])->save();

        Livewire::test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'Password#12345')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('account.home'));
    }

    public function test_verifica_email_avvisa_gli_admin_solo_se_utente_non_approvato(): void
    {
        Notification::fake();
        Role::findOrCreate('admin');
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $nuovo = $this->utenteInAttesa();
        $approvato = User::factory()->create(['approved_at' => now()]);

        event(new Verified($nuovo));
        event(new Verified($approvato));

        Notification::assertSentTo($admin, NewUserToApprove::class, fn ($n) => $n->newUser->is($nuovo));
        Notification::assertCount(1);
    }

    public function test_utente_sospeso_non_accede_e_se_connesso_viene_disconnesso(): void
    {
        $user = User::factory()->create(['password' => 'Password#12345', 'approved_at' => now()]);

        $this->actingAs($user)->get('/area-personale')->assertOk();

        $user->suspend();

        $this->get('/area-personale')->assertRedirect(route('login'));
        $this->assertGuest();

        Livewire::test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'Password#12345')
            ->call('login')
            ->assertHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_sospende_e_riattiva_utente_che_sparisce_da_squadra(): void
    {
        Role::findOrCreate('admin');
        $admin = User::factory()->create(['approved_at' => now()]);
        $admin->assignRole('admin');
        $user = User::factory()->create(['approved_at' => now()]);

        $this->actingAs($admin);

        Livewire::test(ListUsers::class)->filterTable('approved_at', true)->callTableAction('sospendi', $user);
        $this->assertTrue($user->fresh()->isSuspended());
        $this->assertFalse(User::active()->whereKey($user->id)->exists());

        Livewire::test(ListUsers::class)->filterTable('approved_at', true)->callTableAction('riattiva', $user);
        $this->assertFalse($user->fresh()->isSuspended());
        $this->assertTrue(User::active()->whereKey($user->id)->exists());
    }

    public function test_utente_eliminato_perde_subito_la_sessione(): void
    {
        $user = User::factory()->create(['approved_at' => now()]);

        $this->actingAs($user)->get('/area-personale')->assertOk();

        $user->delete();
        $this->app['auth']->forgetGuards();

        $this->get('/area-personale')->assertRedirect(route('login'));
    }

    public function test_admin_approva_utente_dal_pannello_e_lo_avvisa(): void
    {
        Notification::fake();
        Role::findOrCreate('admin');
        $admin = User::factory()->create(['approved_at' => now()]);
        $admin->assignRole('admin');
        $user = $this->utenteInAttesa();

        $this->actingAs($admin);

        Livewire::test(ListUsers::class)
            ->callTableAction('approva', $user);

        $this->assertTrue($user->fresh()->isApproved());
        Notification::assertSentTo($user, UserApproved::class);
    }
}
