<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MailTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_mail_ha_logo_footer_e_testi_in_italiano(): void
    {
        $user = User::factory()->create();
        $html = (string) (new VerifyEmail)->toMail($user)->render();

        $this->assertStringContainsString('images/logo.png', $html);
        $this->assertStringContainsString('Tutti i diritti riservati.', $html);
        $this->assertStringContainsString('Cordiali saluti', $html);
        $this->assertStringNotContainsString('Regards', $html);
        $this->assertStringNotContainsString("having trouble", $html);
        $this->assertStringContainsString('Verifica email', $html);
    }

    public function test_il_testo_modificato_dall_admin_ha_la_precedenza_e_i_valori_sono_escapati(): void
    {
        \App\Models\MailTemplate::create(['key' => 'verify_email', 'subject' => 'Oggetto {nome}', 'body' => '<p>Ciao {nome}!</p>', 'action_label' => 'Vai']);
        $user = User::factory()->create(['name' => 'Mario <b>X</b>']);

        $message = (new VerifyEmail)->toMail($user);

        $this->assertSame('Oggetto Mario <b>X</b>', $message->subject);
        $this->assertStringContainsString('Ciao Mario &lt;b&gt;X&lt;/b&gt;!', (string) $message->render());
    }

    public function test_template_disattivato_blocca_l_invio(): void
    {
        \App\Support\MailTemplates::ensureAll();
        \App\Models\MailTemplate::where('key', 'account_approved')->update(['active' => false]);

        $user = User::factory()->create();
        $user->notify(new \App\Notifications\UserApproved);
        $user->sendEmailVerificationNotification();

        $inviate = app('mailer')->getSymfonyTransport()->messages();
        $this->assertCount(1, $inviate);
        $this->assertStringContainsString('Verifica il tuo indirizzo email', $inviate[0]->getOriginalMessage()->getSubject());
        $this->assertFalse(\App\Support\MailTemplates::isActive('account_approved'));
        $this->assertTrue(\App\Support\MailTemplates::isActive('verify_email'));
    }

    public function test_solo_l_admin_gestisce_i_messaggi_email(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/mail-templates')->assertForbidden();

        $admin = User::factory()->create()->assignRole('admin');
        $this->actingAs($admin)->get('/admin/mail-templates')->assertOk()->assertSee('Account approvato');
        $this->assertSame(3, \App\Models\MailTemplate::count());
    }
}