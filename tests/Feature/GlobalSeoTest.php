<?php

namespace Tests\Feature;

use Tests\TestCase;

class GlobalSeoTest extends TestCase
{
    public function test_english_home_positions_remote_laravel_and_flutter_work(): void
    {
        $this->get('/en')
            ->assertOk()
            ->assertSee('<title>Alecz · Remote Laravel &amp; Flutter Product Developer</title>', false)
            ->assertSee('<meta name="description" content="Remote Laravel &amp; Flutter developer building complete digital products worldwide', false)
            ->assertSee('Remote Laravel &amp; Flutter Product Developer', false)
            ->assertSee('Available for remote roles and freelance projects worldwide')
            ->assertSee('Hire me')
            ->assertSee('Start a project')
            ->assertSee('Hire Alecz for a remote role')
            ->assertSee('Start a project with Alecz')
            ->assertSee('Two ways to work with me')
            ->assertSee('"jobTitle":"Remote Laravel & Flutter Product Developer"', false)
            ->assertSee('"sameAs":["https://www.linkedin.com/in/aleczrueda"]', false)
            ->assertDontSee('github.com/alecz2303', false)
            ->assertSee('"addressCountry":"MX"', false)
            ->assertSee('Remote Laravel / Flutter developer role')
            ->assertSee('Freelance product development project')
            ->assertSee('I work remotely with teams and clients worldwide.')
            ->assertDontSee('href="https://github.com/alecz2303"', false)
            ->assertDontSee('href="https://www.linkedin.com/in/aleczrueda"', false);
    }

    public function test_spanish_home_keeps_the_same_facts_in_spanish(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>Alecz · Desarrollador Remoto de Producto con Laravel y Flutter</title>', false)
            ->assertSee('<meta name="description" content="Desarrollador remoto con Laravel y Flutter', false)
            ->assertSee('Desarrollador Remoto de Producto · Laravel &amp; Flutter', false)
            ->assertSee('Disponible para empleo remoto y proyectos freelance en todo el mundo')
            ->assertSee('Contrátame')
            ->assertSee('Iniciar un proyecto')
            ->assertSee('Contrata a Alecz para un puesto remoto')
            ->assertSee('Inicia un proyecto con Alecz')
            ->assertSee('Dos formas de trabajar conmigo')
            ->assertSee('"jobTitle":"Desarrollador Remoto de Producto · Laravel & Flutter"', false)
            ->assertSee('Puesto remoto de desarrollo Laravel / Flutter')
            ->assertSee('Proyecto freelance de desarrollo de producto')
            ->assertSee('Trabajo a distancia con equipos y clientes de todo el mundo.')
            ->assertDontSee('github.com/alecz2303', false)
            ->assertDontSee('href="https://github.com/alecz2303"', false)
            ->assertDontSee('href="https://www.linkedin.com/in/aleczrueda"', false);
    }

    public function test_both_contact_paths_lead_to_the_existing_channels(): void
    {
        config()->set('profile.contact.whatsapp', '529611120913');
        config()->set('profile.contact.email', 'me@alecz.dev');

        foreach (['/', '/en'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('https://wa.me/529611120913', false)
                ->assertSee('mailto:me@alecz.dev', false);
        }
    }
}
