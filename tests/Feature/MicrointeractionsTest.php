<?php

namespace Tests\Feature;

use Tests\TestCase;

class MicrointeractionsTest extends TestCase
{
    public function test_home_has_living_cards_cta_arrow_and_sliding_locale_switch(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('button button-primary button-arrow', false)
            ->assertSee('project-card-cta', false)
            ->assertSee('locale-switch', false)
            ->assertSee('data-active="es"', false)
            ->assertSee('>ES</a>', false)
            ->assertSee('>EN</a>', false)
            ->assertSee('aria-current="true"', false);

        $this->get('/en')
            ->assertOk()
            ->assertSee('data-active="en"', false)
            ->assertSee('View case study', false);
    }

    public function test_copy_email_control_renders_only_with_configured_email(): void
    {
        config()->set('profile.contact.email', 'me@alecz.dev');

        $this->get('/')
            ->assertOk()
            ->assertSee('data-copy-email="me@alecz.dev"', false)
            ->assertSee('data-copied-label="Copiado ✓"', false)
            ->assertSee('href="mailto:me@alecz.dev"', false);

        $this->get('/en')
            ->assertOk()
            ->assertSee('data-copied-label="Copied ✓"', false);

        config()->set('profile.contact.email', null);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-copy-email', false);
    }

    public function test_chat_copy_includes_sending_and_sent_states(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Enviando', false)
            ->assertSee('"sent":"Enviado', false);

        $this->get('/en')
            ->assertOk()
            ->assertSee('Sending', false)
            ->assertSee('"sent":"Sent', false);
    }

    public function test_microinteraction_assets_respect_reduced_motion_and_palette(): void
    {
        $css = file_get_contents(resource_path('css/microinteractions.css'));
        $js = file_get_contents(resource_path('js/microinteractions.js'));
        $appJs = file_get_contents(resource_path('js/app.js'));

        $this->assertStringContainsString('@media (prefers-reduced-motion: reduce)', $css);
        $this->assertStringContainsString('@media (hover: none)', $css);
        $this->assertStringContainsString('.locale-thumb', $css);
        $this->assertStringContainsString('var(--accent)', $css);
        $this->assertDoesNotMatchRegularExpression('/#[0-9a-f]{6}\b/i', $css);

        $this->assertStringContainsString('navigator.clipboard.writeText', $js);
        $this->assertStringContainsString('execCommand', $js);
        $this->assertStringContainsString('is-sending', $appJs);
        $this->assertStringContainsString('is-sent', $appJs);
    }
}
