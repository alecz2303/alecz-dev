<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProfessionalProfileTest extends TestCase
{
    public function test_professional_profile_is_bilingual_and_factual(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Sobre mí')
            ->assertSee('Alejandro Fedle Rueda Jiménez')
            ->assertSee('Experiencia demostrada en productos reales')
            ->assertSee('Mi Agenda AR')
            ->assertSee('Digital Persona SchoolBio')
            ->assertSee('Baseball App')
            ->assertSee('DocTotal')
            ->assertSee('URPE Gestión Clínica')
            ->assertSee('AcadControl');

        $this->get('/en')
            ->assertOk()
            ->assertSee('About')
            ->assertSee('Experience demonstrated through real products');
    }

    public function test_cv_link_is_hidden_until_an_approved_public_file_exists(): void
    {
        config()->set('profile.cv.path', null);
        $this->get('/')->assertOk()->assertDontSee('Descargar CV');

        config()->set('profile.cv.path', 'cv/not-present.pdf');
        $this->get('/en')->assertOk()->assertDontSee('Download CV');
    }

    public function test_professional_profile_is_not_injected_into_case_studies(): void
    {
        $this->get('/proyectos/citas-crit')
            ->assertOk()
            ->assertDontSee('id="perfil"', false)
            ->assertDontSee('Experiencia demostrada en productos reales');
    }
}
