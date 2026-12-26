<?php

namespace Tests\Feature;

use Tests\TestCase;

class ChatbotExperienceTest extends TestCase
{
    public function test_assistant_widget_is_not_rendered_and_quote_cta_is_present_in_both_languages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Hablar con el asistente')
            ->assertDontSee('Abrir asistente')
            ->assertDontSee('data-chat', false)
            ->assertDontSee('portfolio-chat', false)
            ->assertSee('href="http://localhost/cotizar"', false)
            ->assertSee('Iniciar un proyecto');

        $this->get('/en')
            ->assertOk()
            ->assertDontSee('Talk to the assistant')
            ->assertDontSee('Open assistant')
            ->assertDontSee('data-chat', false)
            ->assertDontSee('portfolio-chat', false)
            ->assertSee('href="http://localhost/en/quote"', false)
            ->assertSee('Start a project');
    }

    public function test_assistant_widget_is_absent_from_project_and_quote_pages(): void
    {
        foreach (['/proyectos/doctotal', '/cotizar'] as $uri) {
            $this->get($uri)->assertOk()
                ->assertDontSee('Hablar con el asistente')
                ->assertDontSee('data-chat', false);
        }
        foreach (['/en/projects/doctotal', '/en/quote'] as $uri) {
            $this->get($uri)->assertOk()
                ->assertDontSee('Talk to the assistant')
                ->assertDontSee('data-chat', false);
        }
    }

    public function test_home_does_not_publish_visible_repository_links(): void
    {
        // AL-30: LinkedIn exists only as Schema.org sameAs in JSON-LD,
        // never as a visible link on the page. GitHub was removed from
        // sameAs 2026-12-07 at Alecz's request.
        $this->get('/')->assertOk()
            ->assertDontSee('href="https://github.com/alecz2303"', false)
            ->assertDontSee('github.com/alecz2303', false)
            ->assertSee('"sameAs":["https://www.linkedin.com/in/aleczrueda"]', false);
    }

    public function test_contact_channels_remain_environment_driven(): void
    {
        config()->set('profile.contact.whatsapp', '529611234567');
        config()->set('profile.contact.email', 'contacto@example.test');

        $this->get('/')
            ->assertOk()
            ->assertSee('https://wa.me/529611234567', false)
            ->assertSee('mailto:contacto@example.test', false);
    }

    public function test_unconfigured_channels_do_not_create_broken_direct_links(): void
    {
        config()->set('profile.contact.whatsapp', null);
        config()->set('profile.contact.email', null);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('https://wa.me/', false)
            ->assertDontSee('mailto:', false)
            ->assertSee('puedes cotizar tu proyecto en cinco pasos')
            ->assertSee('href="http://localhost/cotizar"', false);
    }
}
