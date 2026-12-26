<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProjectCaseStudyTest extends TestCase
{
    public function test_each_featured_project_has_a_case_study_page(): void
    {
        $projects = config('portfolio.projects', []);
        $this->assertCount(9, $projects);
        foreach ($projects as $project) {
            $this->get(route('projects.show', $project['slug']))->assertOk()->assertSee($project['name'])->assertSee($project['summary'])->assertSee('Lo que ya existe')->assertSee('El contexto.')->assertSee('El problema.')->assertSee('La solución.')->assertSee('Qué resuelve.')->assertSee('Cómo está construido.')->assertSee('Stack.')->assertSee('<title>'.$project['name'].' · Case Study · Alecz</title>', false);
        }
    }

    public function test_case_studies_offer_a_bilingual_quote_next_step(): void
    {
        $this->get('/proyectos/doctotal')
            ->assertOk()
            ->assertSee('¿Necesitas resolver algo parecido?')
            ->assertSee('Cuéntame tu proyecto ↗')
            ->assertSee('sin pedir datos sensibles')
            ->assertDontSee('data-chat', false)
            ->assertSee('href="/cotizar"', false);

        $this->get('/en/projects/doctotal')
            ->assertOk()
            ->assertSee('Do you need something similar?')
            ->assertSee('Tell me about your project ↗')
            ->assertSee('without asking for sensitive data')
            ->assertDontSee('data-chat', false)
            ->assertSee('href="/en/quote"', false);

        $this->get('/proyectos/robots-whatsapp')->assertOk()
            ->assertSee('Robots de WhatsApp')
            ->assertSee('Todo Artesanal')
            ->assertSee('piñatas pasan a una persona')
            ->assertSee('cotizo el robot a su medida')
            ->assertDontSee('$499')
            ->assertDontSee('primer mes gratis')
            ->assertDontSee('instalación gratis')
            ->assertSee('Negocio Ejemplo')
            ->assertSee('https://wa.me/529611120913?text=', false)
            ->assertSee('href="/cotizar"', false);
        $this->get('/en/projects/whatsapp-robots')->assertOk()
            ->assertSee('WhatsApp Robots')
            ->assertSee('quote a robot built around it')
            ->assertDontSee('$499')
            ->assertDontSee('first month free')
            ->assertDontSee('free setup')
            ->assertSee('Example Business')
            ->assertSee('href="/en/quote"', false);
        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('https://alecz.dev/proyectos/robots-whatsapp</loc>', false)
            ->assertSee('https://alecz.dev/en/projects/whatsapp-robots</loc>', false);
    }

    public function test_each_case_study_shows_its_mockup_prominently_and_truthfully_labeled(): void
    {
        $markers = [
            'citas-crit' => ['device device-phone', 'Cargar nueva agenda PDF'],
            'digital-persona-schoolbio' => ['device device-browser', 'media/projects/schoolbio/dashboard.jpg'],
            'baseball-app' => ['device device-phone', 'media/projects/baseball-app/en-vivo.jpg'],
            'doctotal' => ['device device-browser', 'SIGUIENTE CITA'],
            'urpe-gestion-clinica' => ['device device-browser', 'Hoy en URPE'],
            'acadcontrol' => ['device device-browser', 'Alumno A'],
        ];
        foreach ($markers as $slug => [$frame, $marker]) {
            $this->get('/proyectos/'.$slug)->assertOk()
                ->assertSee('case-visual is-mockup', false)
                ->assertSee('mockup-detail', false)
                ->assertSee($frame, false)
                ->assertSee($marker, false);
            $this->get('/en/projects/'.$slug)->assertOk()
                ->assertSee('case-visual is-mockup', false)
                ->assertSee($frame, false)
                ->assertSee($marker, false);
        }
        foreach (['citas-crit', 'doctotal', 'urpe-gestion-clinica'] as $slug) {
            $this->get('/proyectos/'.$slug)->assertSee('Interfaz ilustrada que reproduce la estructura y los colores reales del producto');
            $this->get('/en/projects/'.$slug)->assertSee('Illustrated interface mirroring the real product layout and colours');
        }
        $this->get('/proyectos/baseball-app')->assertSee('Pantalla real del producto');
        $this->get('/en/projects/baseball-app')->assertSee('Real product screen');
        $html = $this->get('/proyectos/digital-persona-schoolbio')->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'registro-biometrico.webp'));
    }

    public function test_visual_audit_registry_classifies_every_featured_project(): void
    {
        $audit = config('project_visuals');
        $this->assertSame('CODE-DERIVED PREVIEW', $audit['citas-crit']['classification']);
        $this->assertSame('CODE-DERIVED PREVIEW', $audit['baseball-app']['classification']);
        $this->assertSame('CODE-DERIVED PREVIEW', $audit['doctotal']['classification']);
        $this->assertSame('CODE-DERIVED PREVIEW', $audit['urpe-gestion-clinica']['classification']);
        $this->assertSame('RECREATED PREVIEW', $audit['acadcontrol']['classification']);
        $this->assertSame('REAL PUBLIC HOMEPAGE', $audit['thomas-williams']['classification']);
        $this->assertSame('REAL PUBLIC HOMEPAGE', $audit['valvit-jewelry']['classification']);
        $this->assertNotEmpty(config('project_media.digital-persona-schoolbio.es'));
    }

    public function test_schoolbio_uses_real_public_safe_media_in_spanish_and_english(): void
    {
        $this->get('/proyectos/digital-persona-schoolbio')->assertOk()->assertSee('media/projects/schoolbio/registro-biometrico.webp')->assertSee('Registro biométrico real de SchoolBio');
        $this->get('/en/projects/digital-persona-schoolbio')->assertOk()->assertSee('media/projects/schoolbio/registro-biometrico.webp')->assertSee('Real SchoolBio biometric enrollment');
    }

    public function test_acadcontrol_mockup_is_labeled_as_recreated_with_example_data(): void
    {
        $this->get('/proyectos/acadcontrol')->assertOk()
            ->assertSee('Alumno A')
            ->assertSee('Interfaz ilustrada recreada con datos de ejemplo');
        $this->get('/en/projects/acadcontrol')->assertOk()
            ->assertSee('Recreated illustrated interface with example data');
    }

    public function test_baseball_case_study_describes_product_depth(): void
    {
        $this->get('/proyectos/baseball-app')->assertOk()->assertSee('Scoring jugada a jugada')->assertSee('Estadísticas de pitcher')->assertSee('Exportación PDF y Excel')->assertSee('Google Drive')->assertSee('Free/Pro');
    }

    public function test_acadcontrol_case_study_keeps_suite_context(): void
    {
        $this->get('/proyectos/acadcontrol')->assertOk()->assertSee('AcadControl')->assertSee('AcadNotify')->assertSee('ChamiloBridge');
    }

    public function test_unknown_project_slug_returns_not_found(): void
    {
        $this->get('/proyectos/no-existe')->assertNotFound();
    }
}
