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
            ->assertSee('media/projects/schoolbio/registro-biometrico.webp', false)
            ->assertSee('width="560" height="841"', false);

        $this->get('/en')
            ->assertOk()
            ->assertSee('Real Baseball App screen', false)
            ->assertSee('Real SchoolBio screen', false);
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
            // AcadControl: generic students only, never real names.
            ->assertSee('Alumno A', false)
            ->assertSee('✓ Pagado', false);
    }

    public function test_baseball_screenshot_asset_exists_and_is_light(): void
    {
        $path = public_path('media/projects/baseball-app/en-vivo.jpg');

        $this->assertFileExists($path);
        $this->assertLessThan(120 * 1024, filesize($path));
    }
}
