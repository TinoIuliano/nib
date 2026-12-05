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
    }
}