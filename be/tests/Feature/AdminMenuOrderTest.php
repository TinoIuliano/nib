<?php

namespace Tests\Feature;

use App\Filament\Pages\OrdineMenu;
use App\Models\AuditLog;
use App\Models\User;
use App\Support\MenuAdmin;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminMenuOrderTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return tap(User::factory()->create(), fn (User $u) => $u->assignRole('admin'));
    }

    private function chiaviMenu(): array
    {
        return array_keys(app(OrdineMenu::class)->voci());
    }

    public function test_l_admin_sposta_una_voce_e_il_menu_segue_l_ordine_salvato(): void
    {
        $this->actingAs($this->admin());
        Filament::setCurrentPanel('admin');
        $prima = $this->chiaviMenu();
        $ultima = end($prima);

        Livewire::test(OrdineMenu::class)->call('riordina', [$ultima, ...array_slice($prima, 0, -1)]);

        $this->assertSame($ultima, MenuAdmin::ordine()[0]);
        $this->assertSame($ultima, $this->chiaviMenu()[0]);
        $this->assertTrue(AuditLog::where('action', 'menu.reordered')->exists());
    }

    public function test_il_ripristino_riporta_l_ordine_predefinito(): void
    {
        $this->actingAs($this->admin());
        Filament::setCurrentPanel('admin');
        $prima = $this->chiaviMenu();

        Livewire::test(OrdineMenu::class)->call('riordina', [end($prima), ...array_slice($prima, 0, -1)])->callAction('ripristina');

        $this->assertSame([], MenuAdmin::ordine());
    }

    public function test_un_non_admin_non_accede_alla_pagina(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/ordine-menu')->assertForbidden();
    }
}
