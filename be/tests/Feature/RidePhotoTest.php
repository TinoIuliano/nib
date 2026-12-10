<?php

namespace Tests\Feature;

use App\Livewire\Rides\RidePhotos;
use App\Models\Ride;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RidePhotoTest extends TestCase
{
    use RefreshDatabase;

    private function giro(User $organizer): Ride
    {
        return $organizer->organizedRides()->create([
            'name' => 'Giro del lungomare',
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHours(2),
            'difficulty' => 'facile',
            'meeting_lat' => 40.83,
            'meeting_lng' => 14.25,
        ]);
    }

    public function test_dettaglio_mostra_condivisione_e_sezione_foto(): void
    {
        $ride = $this->giro(User::factory()->create());

        $this->actingAs(User::factory()->create())->get(route('rides.show', $ride))
            ->assertOk()
            ->assertSee('data-share', false)
            ->assertSee('data-share-dialog', false)
            ->assertSee('Foto (0)');
    }

    public function test_organizzatore_e_partecipante_caricano_foto_un_estraneo_no(): void
    {
        Storage::fake('public');
        $organizer = User::factory()->create();
        $ride = $this->giro($organizer);
        $participant = User::factory()->create();
        $ride->participants()->attach($participant);

        foreach ([$organizer, $participant] as $user) {
            Livewire::actingAs($user)->test(RidePhotos::class, ['ride' => $ride])
                ->set('uploads', [UploadedFile::fake()->image('a.jpg')])
                ->call('save')
                ->assertHasNoErrors();
        }

        $this->assertSame(2, $ride->photos()->count());
        Storage::disk('public')->assertExists($ride->photos()->first()->path);

        Livewire::actingAs(User::factory()->create())->test(RidePhotos::class, ['ride' => $ride])
            ->set('uploads', [UploadedFile::fake()->image('b.jpg')])
            ->call('save')
            ->assertForbidden();
    }

    public function test_file_non_immagine_e_troppo_grandi_sono_rifiutati(): void
    {
        Storage::fake('public');
        $organizer = User::factory()->create();
        $ride = $this->giro($organizer);

        Livewire::actingAs($organizer)->test(RidePhotos::class, ['ride' => $ride])
            ->set('uploads', [UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf')])
            ->call('save')
            ->assertHasErrors(['uploads.0']);

        Livewire::actingAs($organizer)->test(RidePhotos::class, ['ride' => $ride])
            ->set('uploads', [UploadedFile::fake()->image('grande.jpg')->size(11000)])
            ->call('save')
            ->assertHasErrors(['uploads.0']);

        $this->assertSame(0, $ride->photos()->count());
    }

    public function test_elimina_foto_autore_e_moderatore_si_altri_no_e_il_file_sparisce(): void
    {
        Storage::fake('public');
        $organizer = User::factory()->create();
        $ride = $this->giro($organizer);
        Role::findOrCreate('moderatore');
        $moderator = tap(User::factory()->create(), fn (User $u) => $u->assignRole('moderatore'));

        $add = function () use ($organizer, $ride) {
            Livewire::actingAs($organizer)->test(RidePhotos::class, ['ride' => $ride])
                ->set('uploads', [UploadedFile::fake()->image('a.jpg')])->call('save');

            return $ride->photos()->latest('id')->first();
        };

        $photo = $add();
        Livewire::actingAs(User::factory()->create())->test(RidePhotos::class, ['ride' => $ride])
            ->call('delete', $photo->id)->assertForbidden();

        Livewire::actingAs($moderator)->test(RidePhotos::class, ['ride' => $ride])->call('delete', $photo->id);
        Storage::disk('public')->assertMissing($photo->path);

        $photo = $add();
        Livewire::actingAs($organizer)->test(RidePhotos::class, ['ride' => $ride])->call('delete', $photo->id);
        $this->assertSame(0, $ride->photos()->count());

        $photo = $add();
        $ride->delete();
        Storage::disk('public')->assertMissing($photo->path);
    }
}
