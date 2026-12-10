<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private function compila(array $extra = []): array
    {
        return $extra + [
            'name' => 'Anna Verdi',
            'email' => 'anna@example.test',
            'subject' => 'sponsor',
            'message' => 'Vorrei sostenere il progetto.',
            'accept_privacy' => true,
        ];
    }

    public function test_il_messaggio_viene_archiviato_e_inviato_alla_redazione(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)->set($this->compila())->call('send')->assertHasNoErrors()->assertSet('sent', true);

        $this->assertDatabaseHas('contact_messages', ['email' => 'anna@example.test', 'subject' => 'sponsor']);
        Mail::assertSent(ContactMessageReceived::class, fn ($mail) => $mail->hasTo('info@napoliinbike.it') && $mail->hasReplyTo('anna@example.test'));
    }

    public function test_servono_privacy_e_dati_validi(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set($this->compila(['accept_privacy' => false, 'message' => 'corto', 'subject' => 'xx']))
            ->call('send')
            ->assertHasErrors(['accept_privacy', 'message', 'subject']);

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_il_campo_trappola_non_salva_nulla(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)->set($this->compila(['website' => 'spam']))->call('send');

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_admin_vede_e_legge_i_messaggi_ricevuti(): void
    {
        \Spatie\Permission\Models\Role::findOrCreate('admin');
        $admin = \App\Models\User::factory()->create()->assignRole('admin');
        $messaggio = ContactMessage::create(['name' => 'Anna Verdi', 'email' => 'anna@example.test', 'subject' => 'sponsor', 'message' => 'Vorrei sostenere il progetto.']);

        $this->actingAs($admin)->get('/admin/contact-messages')->assertOk()->assertSee('Anna Verdi');

        \Filament\Facades\Filament::setCurrentPanel('admin');
        Livewire::actingAs($admin)->test(\App\Filament\Resources\ContactMessages\Pages\ListContactMessages::class)
            ->mountTableAction('leggi', $messaggio);

        $this->assertNotNull($messaggio->fresh()->read_at);
    }

    public function test_oggetto_precompilato_dal_richiamo_sponsor(): void
    {
        $this->get('/sponsor')->assertOk()->assertSee('oggetto=sponsor', false);
        $this->get('/contattaci?oggetto=sponsor')->assertOk();
        Livewire::withQueryParams(['oggetto' => 'sponsor'])->test(ContactForm::class)->assertSet('subject', 'sponsor');
    }

    public function test_dopo_tre_invii_dallo_stesso_ip_scatta_il_limite(): void
    {
        Mail::fake();

        for ($i = 0; $i < 3; $i++) {
            Livewire::test(ContactForm::class)->set($this->compila())->call('send')->assertHasNoErrors();
        }

        Livewire::test(ContactForm::class)->set($this->compila())->call('send')->assertHasErrors('message');
    }
}
