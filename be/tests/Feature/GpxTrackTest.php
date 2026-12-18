<?php

namespace Tests\Feature;

use App\Livewire\Account\GpxTracks;
use App\Livewire\Rides\CreateRide;
use App\Models\GpxTrack;
use App\Models\User;
use App\Services\GpxParser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class GpxTrackTest extends TestCase
{
    use RefreshDatabase;

    private const GPX = '<?xml version="1.0"?><gpx version="1.1" xmlns="http://www.topografix.com/GPX/1/1"><trk><trkseg>'
        .'<trkpt lat="40.8000" lon="14.2000"><ele>10</ele></trkpt>'
        .'<trkpt lat="40.8100" lon="14.2100"><ele>30</ele></trkpt>'
        .'<trkpt lat="40.8200" lon="14.2200"><ele>20</ele></trkpt>'
        .'</trkseg></trk></gpx>';

    private function traccia(User $user, string $nome = 'Posillipo'): GpxTrack
    {
        Storage::disk('local')->put('gpx-tracks/t.gpx', self::GPX);

        return $user->gpxTracks()->create([
            'name' => $nome, 'path' => 'gpx-tracks/t.gpx', 'route' => [[40.8, 14.2], [40.82, 14.22]], 'distance_m' => 5000, 'ascent_m' => 20,
        ]);
    }

    public function test_parser_calcola_punti_distanza_e_dislivello(): void
    {
        $result = (new GpxParser)->parse(self::GPX);

        $this->assertCount(3, $result['points']);
        $this->assertEqualsWithDelta(3000, $result['distance_m'], 300);
        $this->assertSame(20, $result['ascent_m']);
    }

    public function test_parser_rifiuta_xml_con_entita_e_file_non_gpx(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new GpxParser)->parse('<?xml version="1.0"?><!DOCTYPE gpx [<!ENTITY x SYSTEM "file:///etc/passwd">]><gpx>&x;</gpx>');
    }

    public function test_parser_rifiuta_coordinate_non_valide(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new GpxParser)->parse('<gpx><trk><trkseg><trkpt lat="100" lon="14"/><trkpt lat="41" lon="14"/></trkseg></trk></gpx>');
    }

    public function test_socio_carica_rinomina_ed_elimina_la_traccia(): void
    {
        Storage::fake('local');
        $socio = User::factory()->create();

        $this->actingAs($socio)->get(route('account.home'))->assertSee('data-tour="btn-tracce-gpx"', false);

        $file = UploadedFile::fake()->createWithContent('percorso.gpx', self::GPX);
        Livewire::actingAs($socio)->test(GpxTracks::class)
            ->set('name', 'Lungomare')
            ->set('file', $file)
            ->call('save')
            ->assertHasNoErrors();

        $track = $socio->gpxTracks()->firstOrFail();
        Storage::disk('local')->assertExists($track->path);
        $this->assertSame(3, count($track->route));

        Livewire::actingAs($socio)->test(GpxTracks::class)
            ->call('edit', $track->id)
            ->set('editingName', 'Nuovo nome')
            ->call('rename')
            ->call('delete', $track->id);

        Storage::disk('local')->assertMissing($track->path);
        $this->assertDatabaseCount('gpx_tracks', 0);
    }

    public function test_file_non_valido_o_nome_mancante_viene_rifiutato(): void
    {
        Storage::fake('local');

        $component = Livewire::actingAs(User::factory()->create())->test(GpxTracks::class)
            ->call('save')
            ->assertHasErrors(['name', 'file']);

        $component->set('name', 'Giro')
            ->set('file', UploadedFile::fake()->createWithContent('x.gpx', 'non xml'))
            ->call('save')
            ->assertHasErrors(['file']);
    }

    public function test_un_socio_non_gestisce_ne_scarica_le_tracce_altrui(): void
    {
        Storage::fake('local');
        $altro = User::factory()->create();
        $track = $this->traccia($altro);
        $socio = User::factory()->create();

        $this->actingAs($socio)->get(route('gpx-tracks.download', $track))->assertForbidden();
        Livewire::actingAs($socio)->test(GpxTracks::class)->call('delete', $track->id)->assertNotFound();
        $this->actingAs($altro)->get(route('gpx-tracks.download', $track))->assertOk();
    }

    public function test_il_giro_usa_la_traccia_del_creatore_e_la_mostra_nel_dettaglio(): void
    {
        Storage::fake('local');
        $creatore = User::factory()->create();
        $track = $this->traccia($creatore);

        $component = Livewire::actingAs($creatore)->test(CreateRide::class)
            ->set('name', 'Giro con traccia')
            ->set('starts_at', now()->addDays(2)->format('Y-m-d\TH:i'))
            ->set('ends_at', now()->addDays(2)->addHours(3)->format('Y-m-d\TH:i'))
            ->set('difficulty', 'medio')
            ->set('meeting_lat', 40.8)
            ->set('meeting_lng', 14.2)
            ->set('gpx_track_id', (string) $track->id)
            ->assertDispatched('route-updated')
            ->call('save')
            ->assertHasNoErrors();

        $ride = $creatore->organizedRides()->firstOrFail();
        $this->assertSame($track->id, $ride->gpx_track_id);

        $socio = User::factory()->create();
        $this->actingAs($socio)->get(route('rides.show', $ride))->assertSee('Scarica GPX')->assertSee('Posillipo');
        $this->actingAs($socio)->get(route('rides.gpx', $ride))->assertOk();

        $track->delete();
        $this->assertNull($ride->fresh()->gpx_track_id);
    }

    public function test_non_si_puo_usare_la_traccia_di_un_altro_socio(): void
    {
        Storage::fake('local');
        $track = $this->traccia(User::factory()->create());

        Livewire::actingAs(User::factory()->create())->test(CreateRide::class)
            ->set('name', 'Giro')
            ->set('starts_at', now()->addDays(2)->format('Y-m-d\TH:i'))
            ->set('ends_at', now()->addDays(2)->addHours(3)->format('Y-m-d\TH:i'))
            ->set('difficulty', 'medio')
            ->set('meeting_lat', 40.8)
            ->set('meeting_lng', 14.2)
            ->set('gpx_track_id', (string) $track->id)
            ->call('save')
            ->assertHasErrors(['gpx_track_id']);
    }
}
