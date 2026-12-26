<?php

namespace Tests\Feature;

use Tests\TestCase;

class HybridMockupsTest extends TestCase
{
    public function test_home_shows_real_screenshots_in_device_frames(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('device device-phone', false)
            ->assertSee('device device-browser', false)
            ->assertSee('media/projects/baseball-app/en-vivo.jpg', false)
            ->assertSee('Pantalla real de Baseball App', false)
            ->assertSee('media/projects/schoolbio/dashboard.jpg', false)
            ->assertSee('Captura real con datos de ejemplo')
            ->assertSee('media/projects/thomas-williams/home.jpg', false)
            ->assertSee('media/projects/valvit-jewelry/home.jpg', false)
            ->assertSee('width="560" height="841"', false);

        $this->get('/en')
            ->assertOk()
            ->assertSee('Real Baseball App screen', false)
            ->assertSee('Real SchoolBio dashboard with example data', false)
            ->assertSee('Real screenshot with example data');
    }

    public function test_illustrated_mockups_mirror_real_product_interfaces(): void
    {
        $this->get('/')
            ->assertOk()
            // Mi Agenda AR (citaCcrit): blue app, PDF agenda button, appointment cards.
            ->assertSee('Cargar nueva agenda PDF', false)
            ->assertSee('Próximas citas', false)
            // DocTotal: sidebar + welcome + priority appointment.
            ->assertSee('resumen de tu consultorio para hoy', false)
            ->assertSee('SIGUIENTE CITA', false)
            // URPE: dashboard title, badge and stat cards.
            ->assertSee('Hoy en URPE', false)
            ->assertSee('Cada paso cuenta', false)
            // PartyX: welcome, countdown and RSVP.
            ->assertSee('Confirmar asistencia', false)
            // AcadControl: recreated panel, everything changed to example data.
            ->assertSee('Panel de control académico', false)
            ->assertSee('Qué revisar hoy', false)
            ->assertSee('Alumno A', false)
            ->assertSee('REF-001', false)
            ->assertSee('Interfaz ilustrada recreada, datos de ejemplo');
    }

    public function test_schoolbio_thomas_and_valvit_showcase_and_detail_pages(): void
    {
        foreach (['/', '/en'] as $home) {
            $this->get($home)->assertOk()
                ->assertSee('data-showcase-tab="digital-persona-schoolbio"', false)
                ->assertSee('data-showcase-tab="thomas-williams"', false)
                ->assertSee('data-showcase-tab="valvit-jewelry"', false);
        }
        $this->get('/proyectos/thomas-williams')->assertOk()
            ->assertSee('Thomas Williams, CPA, PLLC')
            ->assertSee('media/projects/thomas-williams/home.jpg', false);
        $this->get('/en/projects/thomas-williams')->assertOk()
            ->assertSee('Custom bilingual WordPress theme');
        $this->get('/proyectos/valvit-jewelry')->assertOk()
            ->assertSee('Valvit Jewelry')
            ->assertSee('media/projects/valvit-jewelry/home.jpg', false);
        $this->get('/en/projects/valvit-jewelry')->assertOk()
            ->assertSee('WooCommerce cart and checkout');
        $this->get('/proyectos/digital-persona-schoolbio')->assertOk()
            ->assertSee('media/projects/schoolbio/dashboard.jpg', false)
            ->assertSee('datos de ejemplo');
        $this->get('/sitemap.xml')->assertOk()
            ->assertSee('http://localhost/proyectos/thomas-williams</loc>', false)
            ->assertSee('http://localhost/en/projects/valvit-jewelry</loc>', false);
        foreach (['schoolbio/dashboard.jpg', 'thomas-williams/home.jpg', 'valvit-jewelry/home.jpg'] as $asset) {
            $path = public_path('media/projects/'.$asset);
            $this->assertFileExists($path);
            $this->assertLessThan(160 * 1024, filesize($path));
        }
    }

    public function test_baseball_screenshot_asset_exists_and_is_light(): void
    {
        $path = public_path('media/projects/baseball-app/en-vivo.jpg');

        $this->assertFileExists($path);
        $this->assertLessThan(120 * 1024, filesize($path));
    }
}
