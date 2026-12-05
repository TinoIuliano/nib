<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Livewire\Auth\Login;
use App\Models\User;
use App\Notifications\UserApproved;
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
