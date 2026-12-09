<?php

namespace Tests\Feature;

use App\Filament\Pages\RegistroConsensi;
use App\Models\ConsentLog;
use App\Models\LegalDocumentSnapshot;
use App\Models\Page;
use App\Models\User;
use App\Support\ConsentLogger;
use App\Support\ConsentReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ConsensiTest extends TestCase
{
    use RefreshDatabase;

    public function test_ip_troncato(): void
    {
        $this->assertSame('203.0.113.0', ConsentLogger::truncateIp('203.0.113.77'));
        $this->assertSame('2001:db8:1::', ConsentLogger::truncateIp('2001:db8:1:5:a:b:c:d'));
        $this->assertNull(ConsentLogger::truncateIp('non-un-ip'));
    }

    public function test_registrazione_registra_la_prova_con_copia_dei_testi(): void
    {
        Page::updateOrCreate(['slug' => 'privacy'], ['title' => 'Privacy', 'content' => '<p>Testo</p>', 'is_visible' => true]);
        $user = User::factory()->create(['email' => 'Socio@Example.com']);

        $log = ConsentLogger::record('terms_acceptance', true, $user, 'registrazione');

        $this->assertSame(ConsentLog::hashEmail('socio@example.com'), $log->subject_email_hash);
        $this->assertNull($log->retain_until);
        $this->assertSame(1, LegalDocumentSnapshot::where('hash', $log->document_hash)->count());

        ConsentLogger::record('terms_acceptance', true, $user, 'registrazione');
        $this->assertSame(1, LegalDocumentSnapshot::count());
    }

    public function test_cancellando_l_account_la_prova_resta_con_scadenza_e_poi_si_elimina(): void
    {
        $user = User::factory()->create();
        ConsentLogger::record('terms_acceptance', true, $user, 'registrazione');

        $user->delete();

        $log = ConsentLog::first();
        $this->assertNull($log->user_id);
        $this->assertTrue($log->retain_until->isFuture());

        $this->assertSame(0, ConsentLogger::purgeExpired()[0]);
        $log->forceFill(['retain_until' => now()->subDay()])->save();
        $this->assertSame(1, ConsentLogger::purgeExpired()[0]);
        $this->assertSame(0, LegalDocumentSnapshot::count());
    }

    public function test_csv_neutralizza_le_formule(): void
    {
        $user = User::factory()->create();
        ConsentLogger::record('terms_acceptance', true, $user, '=cmd');

        $csv = ConsentReport::csv(ConsentReport::rows($user->email));

        $this->assertStringContainsString("'=cmd", $csv);
    }

    public function test_pagina_solo_admin_e_ricerca_tracciata(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/registro-consensi')->assertForbidden();

        Role::findOrCreate('admin');
        $this->actingAs(User::factory()->create()->assignRole('admin'));

        Livewire::test(RegistroConsensi::class)
            ->set('email', 'socio@example.com')
            ->call('cerca')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('audit_logs', ['action' => 'consent.searched']);
    }
}
