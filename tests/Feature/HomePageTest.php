<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_is_available_with_editorial_hero(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Disponible para trabajo remoto')
            ->assertSee('Construyo productos que la gente')
            ->assertSee('sí usa.')
            ->assertSee('Soy Alejandro Rueda, desarrollador Laravel y Flutter en México')
            ->assertSee('Contrátame')
            ->assertSee('Iniciar un proyecto')
            ->assertDontSee('alecz@dev:~$')
            ->assertDontSee('~/projects');

        $this->get('/en')
            ->assertOk()
            ->assertSee('Available for remote work')
            ->assertSee('I build products people')
            ->assertSee('actually use.')
            ->assertSee("I'm Alejandro Rueda, a Laravel & Flutter developer in Mexico")
            ->assertSee('Hire me')
            ->assertSee('Start a project');
    }

    public function test_selected_work_is_a_clean_list_with_mi_agenda_ar_first(): void
    {
        $response = $this->get('/')->assertOk();
        $response
            ->assertSee('Proyectos selectos')
            ->assertSee('Mi Agenda AR')
            ->assertSee('Flutter · Android')
            ->assertSee('DocTotal')
            ->assertSee('Laravel · SaaS')
            ->assertSee('Baseball App')
            ->assertSee('Flutter · Play Store')
            ->assertSee('AcadControl')
            ->assertSee('PHP · MySQL')
            ->assertSee('/proyectos/citas-crit')
            ->assertSee('/proyectos/doctotal')
            ->assertSee('/proyectos/baseball-app')
            ->assertSee('/proyectos/acadcontrol')
            ->assertDontSee('Citas CRIT')
            ->assertDontSee('PROBLEMA');

        $response->assertSee('project-visual theme-citas-crit', false)
            ->assertSee('media/projects/doctotal/home.jpg', false)
            ->assertSee('media/projects/baseball-app/en-vivo.jpg', false)
            ->assertSee('project-visual theme-acadcontrol', false)
            ->assertSee('data-showcase', false);

        $content = $response->getContent();
        $this->assertLessThan(strpos($content, 'id="doctotal"'), strpos($content, 'id="citas-crit"'));
        $this->assertLessThan(strpos($content, 'id="baseball-app"'), strpos($content, 'id="doctotal"'));
        $this->assertLessThan(strpos($content, 'id="acadcontrol"'), strpos($content, 'id="baseball-app"'));
    }

    public function test_secondary_projects_remain_linked_below_selected_work(): void
    {
        $response = $this->get('/')->assertOk();
        $response
            ->assertSee('También he construido:')
            ->assertSee('Digital Persona SchoolBio')
            ->assertSee('/proyectos/digital-persona-schoolbio')
            ->assertSee('URPE Gestión Clínica')
            ->assertSee('/proyectos/urpe-gestion-clinica')
            ->assertSee('project-visual theme-digital-persona-schoolbio', false)
            ->assertSee('project-visual theme-urpe-gestion-clinica', false)
            ->assertSee('project-visual theme-partyx', false)
            ->assertSee('PartyX');
        $content = $response->getContent();
        $this->assertLessThan(strpos($content, 'PartyX'), strpos($content, 'AcadControl'));
    }

    public function test_services_are_three_short_bilingual_blocks(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Qué puedo construir contigo')
            ->assertSee('Plataformas web y SaaS')
            ->assertSee('Aplicaciones móviles')
            ->assertSee('Integraciones')
            ->assertDontSee('precio desde');

        $this->get('/en')
            ->assertOk()
            ->assertSee('What I can build with you')
            ->assertSee('Web platforms &amp; SaaS', false)
            ->assertSee('Mobile apps')
            ->assertSee('Integrations');
    }

    public function test_no_command_dock_or_terminal_labels_remain(): void
    {
        foreach (['/', '/en', '/proyectos/citas-crit', '/en/projects/citas-crit'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertDontSee('data-command-dock', false)
                ->assertDontSee('~/projects')
                ->assertDontSee('~/services')
                ->assertDontSee('↑ root');
        }
    }

    public function test_about_and_stack_line_are_rendered(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Sobre mí')
            ->assertSee('Alejandro Fedle Rueda Jiménez')
            ->assertSee('Laravel · Flutter · C#/.NET · MySQL')
            ->assertDontSee('GitHub · CI · Jira');
    }

    public function test_contact_and_home_seo_are_rendered(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Dos formas de trabajar conmigo')
            ->assertDontSee('Abrir asistente')
            ->assertDontSee('Hablar con el asistente')
            ->assertSee('href="http://localhost/cotizar"', false)
            ->assertDontSee('href="https://github.com/alecz2303"', false)
            ->assertSee('<meta name="description" content="Desarrollador remoto con Laravel y Flutter', false)
            ->assertSee('<meta property="og:title"', false)
            ->assertSee('<link rel="canonical" href="http://localhost">', false)
            ->assertSee('hreflang="en" href="http://localhost/en"', false);
    }
}
