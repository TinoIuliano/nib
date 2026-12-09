<?php

namespace Tests\Feature;

use App\Filament\Resources\Rides\Pages\EditRide;
use App\Filament\Resources\Rides\RelationManagers\CommentsRelationManager;
use App\Filament\Resources\Rides\RelationManagers\ParticipantsRelationManager;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\RideComment;
use App\Models\RidePhoto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        Role::findOrCreate('admin');
        Role::findOrCreate('socio');

        return tap(User::factory()->create(), fn (User $user) => $user->assignRole('admin'));
    }

    public function test_admin_modifica_tutti_i_dati_di_un_utente(): void
    {
        $this->actingAs($this->admin());
        $utente = User::factory()->create(['approved_at' => null, 'email_verified_at' => null]);
        $utente->assignRole('socio');

        Livewire::test(EditUser::class, ['record' => $utente->getRouteKey()])
            ->fillForm([
                'name' => 'Mario Rossi',
                'first_name' => 'Mario',
                'last_name' => 'Rossi',
                'birth_date' => now()->subYears(41)->subDay()->toDateString(),
                'weight' => 72.5,
                'phone' => '+39 333 1234567',
                'strava_url' => 'https://strava.app.link/abc123',
                'password' => 'NuovaPassword#99',
                'approved_at' => '2026-12-01 10:00:00',
                'email_verified_at' => '2026-12-01 10:00:00',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $utente->refresh();
        $this->assertSame('Mario', $utente->first_name);
        $this->assertSame(41, $utente->age);
        $this->assertSame(72.5, $utente->weight);
        $this->assertSame('https://strava.app.link/abc123', $utente->strava_url);
        $this->assertTrue(Hash::check('NuovaPassword#99', $utente->password));
        $this->assertTrue($utente->isApproved());
        $this->assertTrue($utente->hasVerifiedEmail());
    }

    public function test_password_vuota_non_cambia_la_password(): void
    {
        $this->actingAs($this->admin());
        $utente = User::factory()->create(['password' => 'Password#12345']);
        $utente->assignRole('socio');

        Livewire::test(EditUser::class, ['record' => $utente->getRouteKey()])
            ->fillForm(['name' => 'Altro Nome', 'password' => ''])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue(Hash::check('Password#12345', $utente->fresh()->password));
    }

    public function test_admin_gestisce_partecipanti_e_commenti_del_giro(): void
    {
        $this->actingAs($this->admin());
        $organizzatore = User::factory()->create();
        $socio = User::factory()->create();
        $ride = $organizzatore->organizedRides()->create(['name' => 'Giro', 'starts_at' => now()->addDay(), 'ends_at' => now()->addDays(2), 'difficulty' => 'facile', 'meeting_lat' => 40.8, 'meeting_lng' => 14.2]);
        $ride->participants()->attach($socio);
        $comment = RideComment::create(['ride_id' => $ride->id, 'user_id' => $socio->id, 'body' => 'Ciao']);

        Livewire::test(ParticipantsRelationManager::class, ['ownerRecord' => $ride, 'pageClass' => EditRide::class])
            ->assertCanSeeTableRecords([$socio])
            ->callTableAction('detach', $socio);
        $this->assertSame(0, $ride->participants()->count());

        Livewire::test(CommentsRelationManager::class, ['ownerRecord' => $ride, 'pageClass' => EditRide::class])
            ->callTableAction('edit', $comment, ['body' => 'Corretto'])
            ->assertHasNoTableActionErrors();
        $this->assertSame('Corretto', $comment->fresh()->body);
    }

    public function test_admin_cambia_e_rimuove_la_foto_profilo(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $utente = User::factory()->create();
        $utente->assignRole('socio');

        Livewire::test(EditUser::class, ['record' => $utente->getRouteKey()])
            ->fillForm(['avatar_path' => UploadedFile::fake()->image('a.jpg', 300, 300)])
            ->call('save')
            ->assertHasNoFormErrors();

        $first = $utente->fresh()->avatar_path;
        $this->assertStringStartsWith('avatars/'.$utente->id.'/', $first);
        Storage::disk('public')->assertExists($first);

        Livewire::test(EditUser::class, ['record' => $utente->getRouteKey()])
            ->fillForm(['avatar_path' => [UploadedFile::fake()->image('b.png', 300, 300)]])
            ->call('save');

        $second = $utente->fresh()->avatar_path;
        $this->assertNotSame($first, $second);
        Storage::disk('public')->assertMissing($first);

        Livewire::test(EditUser::class, ['record' => $utente->getRouteKey()])
            ->fillForm(['avatar_path' => null])
            ->call('save');

        $this->assertNull($utente->fresh()->avatar_path);
        Storage::disk('public')->assertMissing($second);
    }

    public function test_admin_assegna_piu_ruoli_a_un_utente(): void
    {
        $this->actingAs($this->admin());
        Role::findOrCreate('consigliere');
        Role::findOrCreate('moderatore');
        $utente = User::factory()->create();
        $utente->assignRole('socio');

        Livewire::test(EditUser::class, ['record' => $utente->getRouteKey()])
            ->fillForm(['roles' => ['socio', 'consigliere', 'moderatore']])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEqualsCanonicalizing(['socio', 'consigliere', 'moderatore'], $utente->fresh()->getRoleNames()->all());
    }

    public function test_admin_aggiunge_consigliere_a_se_stesso_senza_perdere_admin(): void
    {
        $admin = $this->admin();
        Role::findOrCreate('consigliere');
        $admin->update(['first_name' => 'Tino', 'last_name' => 'Admin', 'approved_at' => now(), 'email_verified_at' => now()]);

        Livewire::actingAs($admin)->test(EditUser::class, ['record' => $admin->getRouteKey()])
            ->fillForm(['roles' => ['consigliere']])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEqualsCanonicalizing(['admin', 'consigliere'], $admin->fresh()->getRoleNames()->all());
        $this->get(route('pages.show', 'societa'))->assertSee('Tino Admin');
    }

    public function test_eliminando_un_utente_si_eliminano_i_file_delle_sue_foto(): void
    {
        Storage::fake('public');
        $organizzatore = User::factory()->create();
        $utente = User::factory()->create();
        $ride = $organizzatore->organizedRides()->create(['name' => 'Giro', 'starts_at' => now()->addDay(), 'ends_at' => now()->addDays(2), 'difficulty' => 'facile', 'meeting_lat' => 40.8, 'meeting_lng' => 14.2]);
        Storage::disk('public')->put('ride-photos/1/a.webp', 'x');
        RidePhoto::create(['ride_id' => $ride->id, 'user_id' => $utente->id, 'path' => 'ride-photos/1/a.webp']);

        $utente->delete();

        Storage::disk('public')->assertMissing('ride-photos/1/a.webp');
    }
}
