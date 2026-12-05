<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_entra_nel_pannello(): void
    {
        Filament::setCurrentPanel('admin');
        $admin = User::factory()->create(['password' => 'Segreta#2026ok']);
        $admin->assignRole(Role::findOrCreate('admin'));

        Livewire::test(Login::class)
            ->fillForm(['email' => $admin->email, 'password' => 'Segreta#2026ok'])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($admin);
    }
}
