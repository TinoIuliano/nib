<?php

namespace Tests\Feature;

use App\Filament\Resources\MeetingPoints\Pages\CreateMeetingPoint;
use App\Livewire\Rides\CreateRide;
use App\Models\MeetingPoint;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MeetingPointTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_admin_crea_un_punto_di_incontro(): void
    {
        Role::findOrCreate('admin');
        $this->actingAs(tap(User::factory()->create(), fn (User $u) => $u->assignRole('admin')));
        Filament::setCurrentPanel('admin');

        Livewire::test(CreateMeetingPoint::class)
            ->fillForm(['name' => 'Rotonda Diaz', 'description' => 'davanti al bar', 'lat' => 40.835, 'lng' => 14.25])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('meeting_points', ['name' => 'Rotonda Diaz', 'is_active' => true]);
    }

    public function test_il_menu_compare_solo_se_esistono_punti_attivi(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)->test(CreateRide::class)->assertDontSee('Altro punto: lo scelgo sulla mappa');

        MeetingPoint::create(['name' => 'Rotonda Diaz', 'lat' => 40.835, 'lng' => 14.25]);
        MeetingPoint::create(['name' => 'Punto nascosto', 'lat' => 40.8, 'lng' => 14.2, 'is_active' => false]);

        Livewire::actingAs($user)->test(CreateRide::class)
            ->assertSee('Altro punto: lo scelgo sulla mappa')
            ->assertSee('Rotonda Diaz')
            ->assertDontSee('Punto nascosto');
    }

    public function test_scegliere_un_punto_predefinito_valorizza_le_coordinate(): void
    {
        $point = MeetingPoint::create(['name' => 'Rotonda Diaz', 'lat' => 40.835, 'lng' => 14.25]);

        Livewire::actingAs(User::factory()->create())->test(CreateRide::class)
            ->set('meeting_point_id', (string) $point->id)
            ->assertSet('meeting_lat', 40.835)
            ->assertSet('meeting_lng', 14.25)
            ->assertDispatched('meeting-point-selected');
    }
}
