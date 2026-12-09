<?php

namespace Tests\Feature;

use App\Filament\Pages\InviaMail;
use App\Livewire\Account\Profile;
use App\Mail\CampaignMessage;
use App\Models\ConsentLog;
use App\Models\MailCampaign;
use App\Models\User;
use App\Support\Newsletter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MailCampaignTest extends TestCase
{
    use RefreshDatabase;

    private function socio(bool $consenso, array $extra = []): User
    {
        Role::findOrCreate('socio');

        return User::factory()->create($extra + [
            'approved_at' => now(),
            'marketing_consent_at' => $consenso ? now() : null,
        ])->assignRole('socio');
    }

    public function test_destinatari_solo_approvati_verificati_e_con_consenso(): void
    {
        $ok = $this->socio(true);
        $this->socio(false);
        $this->socio(true, ['approved_at' => null]);
        $this->socio(true, ['email_verified_at' => null]);

        $this->assertSame([$ok->id], Newsletter::recipients(['socio'])->pluck('id')->all());
    }

    public function test_profilo_registra_consenso_e_revoca(): void
    {
        $user = $this->socio(false);
        $this->actingAs($user);

        Livewire::test(Profile::class)->set('accept_marketing', true)->call('save');
        $this->assertNotNull($user->fresh()->marketing_consent_at);

        Livewire::test(Profile::class)->set('accept_marketing', false)->call('save')->assertHasNoErrors();
        $this->assertNull($user->fresh()->marketing_consent_at);

        $this->assertSame([true, false], ConsentLog::where('type', 'marketing')->orderBy('id')->pluck('granted')->all());
    }

    public function test_link_di_disiscrizione_firmato_revoca_il_consenso(): void
    {
        $user = $this->socio(true);
        $url = Newsletter::unsubscribeUrl($user);

        $this->get($url.'x')->assertForbidden();

        $this->get($url)->assertRedirect('/');
        $this->assertNull($user->fresh()->marketing_consent_at);
        $this->assertDatabaseHas('consent_logs', ['user_id' => $user->id, 'type' => 'marketing', 'granted' => false]);
    }

    public function test_invio_in_coda_solo_ai_consenzienti_con_link_di_disiscrizione(): void
    {
        Mail::fake();
        $ok = $this->socio(true);
        $this->socio(false);
        Role::findOrCreate('admin');
        $this->actingAs(User::factory()->create()->assignRole('admin'));

        Livewire::test(InviaMail::class)
            ->fillForm(['roles' => ['socio'], 'subject' => 'Novità', 'body' => '<p>Ciao {nome}</p>'])
            ->call('invia');

        Mail::assertQueued(CampaignMessage::class, 1);
        Mail::assertQueued(CampaignMessage::class, fn (CampaignMessage $m) => $m->hasTo($ok->email));
        $this->assertSame(1, MailCampaign::first()->recipients_count);
        $this->assertDatabaseHas('audit_logs', ['action' => 'campaign.sent']);

        $rendered = CampaignMessage::compose('S', '<p>Ciao</p>', $ok);
        $this->assertStringContainsString('comunicazioni/disiscrizione/'.$ok->id, $rendered['html']);
    }

    public function test_pagina_solo_admin(): void
    {
        $this->actingAs($this->socio(true))->get('/admin/invia-mail')->assertForbidden();
    }
}
