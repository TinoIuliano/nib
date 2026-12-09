<?php

namespace Tests\Feature;

use App\Filament\Resources\AuditLogs\Pages\ListAuditLogs;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\AuditLog;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }

    public function test_approvazione_e_revoca_fatte_da_un_admin_sono_registrate(): void
    {
        $admin = $this->admin();
        $utente = User::factory()->create(['approved_at' => null]);

        $this->actingAs($admin);
        $utente->approve();
        $utente->revokeApproval();

        $this->assertSame(['user.approved', 'user.approval_revoked'], AuditLog::orderBy('id')->pluck('action')->all());
        $this->assertSame($admin->id, AuditLog::first()->user_id);
    }

    public function test_i_valori_dei_campi_non_finiscono_nel_registro(): void
    {
        $this->actingAs($this->admin());
        $utente = User::factory()->create();

        AuditLog::query()->delete();
        $utente->update(['phone' => '+39 333 1234567', 'password' => 'Segreta#12345']);

        $log = AuditLog::sole();
        $this->assertSame('user.updated', $log->action);
        $this->assertSame(['campi' => ['phone']], $log->details);
    }

    public function test_le_azioni_di_chi_non_e_admin_e_le_proprie_modifiche_non_sono_registrate(): void
    {
        $socio = User::factory()->create();
        $socio->assignRole('socio');
        $this->actingAs($socio);
        $socio->update(['phone' => '+39 333 1234567']);
        Page::create(['title' => 'Prova', 'slug' => 'prova', 'position' => 1]);

        $admin = $this->admin();
        $this->actingAs($admin);
        AuditLog::query()->delete();
        $admin->update(['phone' => '+39 333 7654321']);

        $this->assertSame(0, AuditLog::count());
    }

    public function test_cambio_ruolo_dal_pannello_e_registrato(): void
    {
        $this->actingAs($this->admin());
        $utente = User::factory()->create();
        $utente->assignRole('socio');

        Livewire::test(EditUser::class, ['record' => $utente->getRouteKey()])
            ->fillForm(['roles' => ['moderatore']])
            ->call('save');

        $this->assertTrue(AuditLog::where('action', 'user.roles_changed')->exists());
    }

    public function test_solo_l_admin_vede_il_registro(): void
    {
        $this->actingAs($this->admin());
        Livewire::test(ListAuditLogs::class)->assertSuccessful();

        $socio = User::factory()->create();
        $socio->assignRole('socio');
        $this->actingAs($socio);
        $this->get('/admin/audit-logs')->assertForbidden();
    }
}
