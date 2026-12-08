<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_is_available(): void
    {
        $this->get('/')->assertOk()->assertSee('Alecz')->assertSee('Alejandro Fedle Rueda Jiménez')->assertSee('Software Developer')->assertSee('Product Builder')->assertSee('Convierto problemas reales en software que funciona.')->assertSee('Ver proyectos')->assertSee('Contrátame')->assertSee('Iniciar un proyecto')->assertSee('alecz@dev:~$');
    }

    public function test_featured_projects_are_rendered(): void
    {
        $this->get('/')->assertOk()->assertSee('~/projects')->assertSee('Trabajo real. Productos en funcionamiento.')->assertSee('Citas CRIT')->assertSee('Digital Persona SchoolBio')->assertSee('Baseball App')->assertSee('DocTotal')->assertSee('URPE Gestión Clínica')->assertSee('AcadControl')->assertSee('AcadNotify')->assertSee('ChamiloBridge')->assertSee('PROBLEMA')->assertSee('SOLUCIÓN')->assertSee('Ver case study')->assertSee('/proyectos/citas-crit')->assertSee('/proyectos/digital-persona-schoolbio')->assertSee('/proyectos/baseball-app');
    }

    public function test_secondary_projects_are_rendered_below_featured_work(): void
    {
        $response = $this->get('/')->assertOk();
        $response->assertSee('~/more')->assertSee('También he construido.')->assertSee('PartyX')->assertSee('RSVP + panel de invitados');
        $content = $response->getContent();
        $this->assertLessThan(strpos($content, 'PartyX'), strpos($content, 'AcadControl'));
    }

    public function test_services_are_commercial_bilingual_and_backed_by_real_projects(): void
    {
        $this->get('/')->assertOk()->assertSee('~/servicios')->assertSee('~/services')->assertSee('¿Qué puedo construir contigo?')->assertSee('Plataformas web y productos SaaS')->assertSee('Aplicaciones móviles')->assertSee('Sistemas especializados de gestión')->assertSee('Integraciones y automatización')->assertSee('Software conectado con hardware')->assertSee('Productos digitales a medida')->assertSee('DocTotal')->assertSee('Citas CRIT')->assertSee('Digital Persona SchoolBio')->assertSee('Cuéntame tu proyecto')->assertDontSee('precio desde');
        $this->get('/en')->assertOk()->assertSee('~/services')->assertSee('What can I build with you?')->assertSee('Web platforms and SaaS products')->assertSee('Mobile applications')->assertSee('Specialized management systems')->assertSee('Integrations and automation')->assertSee('Software connected to hardware')->assertSee('Tailored digital products')->assertSee('Tell me about your project')->assertSee('data-services-label="Explore services"', false);
    }

    public function test_command_dock_is_persistent_bilingual_and_accessible(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-command-dock', false)
            ->assertSee('data-dock-context="home"', false)
            ->assertSee('href="#proyectos"', false)
            ->assertSee('href="#servicios"', false)
            ->assertSee('data-dock-section="sobre-mi"', false)
            ->assertSee('data-dock-section="contacto"', false)
            ->assertSee('↑ root')
            ->assertSee('aria-label="Volver arriba"', false);

        $this->get('/en')
            ->assertOk()
            ->assertSee('data-command-dock', false)
            ->assertSee('data-dock-context="home"', false)
            ->assertSee('↑ root')
            ->assertSee('aria-label="Back to top"', false);

        $this->get('/proyectos/citas-crit')
            ->assertOk()
            ->assertSee('data-command-dock', false)
            ->assertSee('data-dock-context="internal"', false)
            ->assertSee('href="http://localhost#proyectos"', false)
            ->assertSee('href="http://localhost#servicios"', false)
            ->assertSee('href="http://localhost#sobre-mi"', false)
            ->assertSee('href="http://localhost#contacto"', false)
            ->assertSee('aria-label="Volver arriba"', false);

        $this->get('/en/projects/citas-crit')
            ->assertOk()
            ->assertSee('data-command-dock', false)
            ->assertSee('data-dock-context="internal"', false)
            ->assertSee('href="http://localhost/en#proyectos"', false)
            ->assertSee('href="http://localhost/en#servicios"', false)
            ->assertSee('href="http://localhost/en#sobre-mi"', false)
            ->assertSee('href="http://localhost/en#contacto"', false)
            ->assertSee('aria-label="Back to top"', false);

        $javascript = file_get_contents(resource_path('js/command-dock.js'));
        $this->assertStringContainsString("dock.dataset.dockContext === 'home'", $javascript);
        $this->assertStringContainsString("links.forEach((link) => link.removeAttribute('aria-current'))", $javascript);
        $this->assertStringContainsString("window.scrollTo({ top: 0", $javascript);
    }

    public function test_about_stack_and_experience_sections_are_rendered(): void
    {
        $this->get('/')->assertOk()->assertSee('~/about')->assertSee('Código con contexto de negocio.')->assertSee('Producto antes que código')->assertSee('~/stack')->assertSee('Laravel · PHP · Blade')->assertSee('Flutter · Dart')->assertSee('C# · .NET · Biometría')->assertSee('GitHub · CI · Jira')->assertSee('~/experience')->assertSee('Construir. Aprender. Repetir.')->assertSee('De necesidades reales a software utilizable')->assertSee('Proceso técnico verificable');
    }

    public function test_contact_and_home_seo_are_rendered(): void
    {
        $this->get('/')->assertOk()->assertSee('~/contact')->assertSee('Dos formas de trabajar conmigo')->assertDontSee('valga la pena resolver')->assertSee('Abrir asistente')->assertSee('Asistente de Alecz')->assertSee('English')->assertDontSee('href="https://github.com/alecz2303"', false)->assertSee('<meta name="description" content="Desarrollador remoto con Laravel y Flutter', false)->assertSee('<meta property="og:title"', false)->assertSee('<link rel="canonical" href="http://localhost">', false)->assertSee('hreflang="en" href="http://localhost/en"', false);
    }
}
