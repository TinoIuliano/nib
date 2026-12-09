<?php

namespace Tests\Feature;

use App\Filament\Pages\AvvisiEDati;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\SiteNotice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AvvisiTest extends TestCase
{
    use RefreshDatabase;

    private function attiva(array $extra = []): void
    {
        SiteSetting::set(SiteSetting::NOTICE_ENABLED, '1');
        SiteSetting::set(SiteSetting::NOTICE_TEXT, 'Chiusura <b>estiva</b>');
        foreach ($extra as $chiave => $valore) {
            SiteSetting::set($chiave, $valore);
        }
    }

    public function test_avviso_non_attivo_o_senza_testo_non_compare(): void
    {
        $this->assertNull(SiteNotice::current());
        SiteSetting::set(SiteSetting::NOTICE_ENABLED, '1');
        $this->assertNull(SiteNotice::current());
    }

    public function test_periodo_giorni_e_fascia_oraria(): void
    {
        $lunedi = Carbon::parse('2026-12-14 10:00');
        $this->attiva([
            SiteSetting::NOTICE_FROM => '2026-12-01 00:00',
            SiteSetting::NOTICE_UNTIL => '2026-12-31 23:59',
            SiteSetting::NOTICE_WEEKDAYS => json_encode([1]),
            SiteSetting::NOTICE_START_TIME => '09:00',
            SiteSetting::NOTICE_END_TIME => '12:00',
        ]);

        $this->assertNotNull(SiteNotice::current($lunedi));
        $this->assertNull(SiteNotice::current($lunedi->copy()->addDay()));
        $this->assertNull(SiteNotice::current($lunedi->copy()->setTime(13, 0)));
        $this->assertNull(SiteNotice::current($lunedi->copy()->subMonth()));
    }

    public function test_avviso_mostrato_ed_escapato_nel_layout(): void
    {
        $this->attiva();

        $this->get('/')->assertSee('special-notice', false)->assertSee('&lt;b&gt;estiva&lt;/b&gt;', false);
    }

    public function test_export_dati_disattivato_da_404_e_attivo_scarica_zip(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/area-personale/scarica-dati')->assertNotFound();

        SiteSetting::set(SiteSetting::DATA_EXPORT_ENABLED, '1');
        $this->actingAs($user)->get('/area-personale/scarica-dati')->assertOk()->assertHeader('content-disposition');
        $this->assertDatabaseHas('audit_logs', ['action' => 'member.data_exported']);
    }

    public function test_pagina_admin_solo_per_admin(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/avvisi-e-dati')->assertForbidden();

        Role::findOrCreate('admin');
        $admin = User::factory()->create()->assignRole('admin');
        $this->actingAs($admin);

        Livewire::test(AvvisiEDati::class)
            ->fillForm(['avviso_attivo' => true, 'avviso_tipo' => 'urgent', 'avviso_testo' => 'Test', 'export_attivo' => true])
            ->call('salva')
            ->assertHasNoFormErrors();

        $this->assertSame('Test', SiteSetting::get(SiteSetting::NOTICE_TEXT));
        $this->assertTrue(SiteSetting::dataExportEnabled());
    }
}
