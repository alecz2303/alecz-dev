<?php

namespace Tests\Feature;

use App\Mail\QuoteRequestMail;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class KoltPackageTest extends TestCase
{
    public function test_pill_menu_reveals_and_showcase_with_real_captures_are_rendered(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('nav-pill', false)
            ->assertSee('data-quote-link', false)
            ->assertSee('href="http://localhost/cotizar"', false)
            ->assertSee('data-showcase', false)
            ->assertSee('role="tablist"', false)
            ->assertSee('media/projects/doctotal/home.jpg', false)
            ->assertSee('media/projects/urpe/home.jpg', false)
            ->assertSee('Captura real de la página pública')
            ->assertSee('Quiero algo así');

        $this->get('/en')
            ->assertOk()
            ->assertSee('href="http://localhost/en/quote"', false)
            ->assertSee('Real screenshot of the public homepage')
            ->assertSee('I want something like this');
    }

    public function test_quote_pages_render_five_steps_in_both_languages(): void
    {
        $this->get('/cotizar')
            ->assertOk()
            ->assertSee('Cuéntame tu proyecto')
            ->assertSee('Plataforma web / SaaS')
            ->assertSee('Todavía no sé')
            ->assertSee('Revisa y envía')
            ->assertSee('name="website"', false);

        $this->get('/en/quote')
            ->assertOk()
            ->assertSee('Tell me about your project')
            ->assertSee('Web platform / SaaS')
            ->assertSee('Review and send');
    }

    public function test_quote_submission_sends_mail_to_configured_inbox(): void
    {
        Mail::fake();
        Config::set('profile.contact.email', 'hola@example.com');

        $this->post('/cotizar', [
            'type' => 'web',
            'goal' => 'operations',
            'description' => 'Sistema de citas para mi clínica.',
            'name' => 'Ana Prueba',
            'email' => 'ana@example.com',
            'whatsapp' => '+52 961 000 0000',
        ])->assertRedirect('/cotizar')->assertSessionHas('quote_sent', true);

        Mail::assertSent(QuoteRequestMail::class, function (QuoteRequestMail $mail) {
            return $mail->hasTo('hola@example.com')
                && $mail->data['name'] === 'Ana Prueba'
                && $mail->data['type'] === 'web';
        });
    }

    public function test_quote_validation_and_honeypot(): void
    {
        Mail::fake();
        Config::set('profile.contact.email', 'hola@example.com');

        $this->post('/cotizar', ['type' => 'nope', 'email' => 'bad'])
            ->assertSessionHasErrors(['type', 'goal', 'name', 'email']);

        $this->post('/cotizar', [
            'type' => 'web', 'goal' => 'clients', 'name' => 'Bot',
            'email' => 'bot@example.com', 'website' => 'https://spam.example',
        ])->assertSessionHas('quote_sent', true);

        Mail::assertNothingSent();
    }

    public function test_quote_without_configured_inbox_keeps_input_and_explains(): void
    {
        Mail::fake();
        Config::set('profile.contact.email', null);

        $this->post('/en/quote', [
            'type' => 'mobile', 'goal' => 'clients',
            'name' => 'Ana', 'email' => 'ana@example.com',
        ])->assertSessionHasErrors('email')->assertSessionHasInput('name', 'Ana');

        Mail::assertNothingSent();
    }

    public function test_sitemap_includes_quote_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('http://localhost/cotizar</loc>', false)
            ->assertSee('http://localhost/en/quote</loc>', false);
    }
}
