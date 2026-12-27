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
            ->assertSee('Soy Alejandro Rueda. Hago apps y sistemas')
            ->assertSee('Contrátame')
            ->assertSee('Iniciar un proyecto')
            ->assertDontSee('alecz@dev:~$')
            ->assertDontSee('~/projects');

        $this->get('/en')
            ->assertOk()
            ->assertSee('Available for remote work')
            ->assertSee('I build products people')
            ->assertSee('actually use.')
            ->assertSee("I'm Alejandro Rueda. I build apps and systems")
            ->assertSee('Hire me')
            ->assertSee('Start a project');
    }

    public function test_selected_work_is_an_editorial_index_with_mi_agenda_ar_first(): void
    {
        $response = $this->get('/')->assertOk();
        $response
            ->assertSee('Proyectos selectos')
            ->assertSee('Todo el trabajo, de un vistazo.')
            ->assertSee('data-project-index', false)
            ->assertSee('Mi Agenda AR')
            ->assertSee('Citas de terapia claras para familias del CRIT.')
            ->assertSee('DocTotal')
            ->assertSee('Agenda, pacientes y expediente para clínicas.')
            ->assertSee('Baseball App')
            ->assertSee('AcadControl')
            ->assertSee('/proyectos/citas-crit')
            ->assertSee('/proyectos/doctotal')
            ->assertSee('/proyectos/baseball-app')
            ->assertSee('/proyectos/acadcontrol')
            ->assertDontSee('Citas CRIT')
            ->assertDontSee('PROBLEMA')
            ->assertDontSee('data-showcase', false)
            ->assertDontSee('role="tablist"', false)
            ->assertDontSee('also-built', false);

        $response->assertSee('project-visual theme-citas-crit', false)
            ->assertSee('media/projects/doctotal/home.jpg', false)
            ->assertSee('media/projects/baseball-app/en-vivo.jpg', false)
            ->assertSee('project-visual theme-acadcontrol', false);

        // Index order: Mi Agenda AR, DocTotal, Baseball App, SchoolBio,
        // AcadControl, URPE, Thomas Williams, Valvit Jewelry, PartyX.
        $content = $response->getContent();
        $slugs = ['citas-crit', 'doctotal', 'baseball-app', 'digital-persona-schoolbio', 'acadcontrol', 'urpe-gestion-clinica', 'thomas-williams', 'valvit-jewelry', 'partyx', 'robots-whatsapp'];
        foreach ($slugs as $i => $slug) {
            $response->assertSee('data-index-button="'.$slug.'"', false)
                ->assertSee('id="preview-'.$slug.'"', false)
                ->assertSee(sprintf('%02d', $i + 1));
            if ($i > 0) {
                $this->assertLessThan(
                    strpos($content, 'data-index-button="'.$slug.'"'),
                    strpos($content, 'data-index-button="'.$slugs[$i - 1].'"')
                );
            }
        }
        // First row starts pressed/active; the rest do not.
        $this->assertSame(2, substr_count($content, 'aria-pressed="true"')); // first row + "Todos" filter
        $this->assertSame(14, substr_count($content, 'aria-pressed="false"'));
    }

    public function test_index_covers_all_ten_projects_in_both_languages(): void
    {
        $this->get('/')->assertOk()
            ->assertDontSee('También he construido:')
            ->assertSee('SchoolBio')
            ->assertSee('Asistencia escolar con huella digital.')
            ->assertSee('/proyectos/digital-persona-schoolbio')
            ->assertSee('URPE')
            ->assertSee('/proyectos/urpe-gestion-clinica')
            ->assertSee('media/projects/urpe/home.jpg', false)
            ->assertSee('Thomas Williams')
            ->assertSee('/proyectos/thomas-williams')
            ->assertSee('Valvit Jewelry')
            ->assertSee('/proyectos/valvit-jewelry')
            ->assertSee('project-visual theme-partyx', false)
            ->assertSee('PartyX')
            ->assertSee('Invitaciones digitales con confirmación de asistencia.')
            ->assertSee('Diez productos reales')
            ->assertSee('Robots de WhatsApp')
            ->assertSee('Responden, cotizan y pasan a una persona cuando hace falta.')
            ->assertSee('/proyectos/robots-whatsapp')
            ->assertSee('Negocio Ejemplo')
            ->assertSee('data-category="business"', false)
            ->assertSee('Captura real de la página pública')
            ->assertSee('Captura real con datos de ejemplo')
            ->assertSee('Interfaz ilustrada recreada, datos de ejemplo')
            ->assertSee('Quiero algo así');

        $this->get('/en')->assertOk()
            ->assertSee('All the work, at a glance.')
            ->assertSee('Clear therapy appointments for CRIT families.')
            ->assertSee('School attendance by fingerprint.')
            ->assertSee('Digital invitations with RSVP.')
            ->assertSee('Ten real products')
            ->assertSee('WhatsApp Robots')
            ->assertSee('/en/projects/whatsapp-robots')
            ->assertSee('Example Business')
            ->assertSee('/en/projects/digital-persona-schoolbio')
            ->assertSee('/en/projects/thomas-williams')
            ->assertSee('Real screenshot of the public homepage')
            ->assertSee('I want something like this')
            ->assertDontSee('Also built:');
    }

    public function test_services_are_index_rows_in_chapter_two(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Qué puedo construir contigo')
            ->assertSee('Eso que viste, puedo construirlo contigo.')
            ->assertSee('service-index', false)
            ->assertSee('/cotizar?type=web', false)
            ->assertSee('/cotizar?type=mobile', false)
            ->assertSee('/cotizar?type=integrations', false)
            ->assertSee('Sistemas en línea para tu negocio')
            ->assertSee('En tecnología: plataforma web o SaaS.')
            ->assertSee('Aplicaciones móviles')
            ->assertSee('Conectar tus herramientas')
            ->assertSee('para no capturar lo mismo dos veces')
            ->assertDontSee('precio desde');

        $this->get('/en')
            ->assertOk()
            ->assertSee('What I can build with you')
            ->assertSee('What you just saw, I can build with you.')
            ->assertSee('/en/quote?type=web', false)
            ->assertSee('Online systems for your business')
            ->assertSee('In tech terms: a web platform or SaaS.')
            ->assertSee('Mobile apps')
            ->assertSee('Connect your tools');
    }

    public function test_hero_speaks_plain_language_before_technology(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Hago apps y sistemas para clínicas, escuelas y negocios')
            ->assertSee('Tú me cuentas el problema; yo me encargo de la tecnología.')
            ->assertSee('en husos horarios de EE. UU.')
            ->assertSee('construyo con Laravel y Flutter, la tecnología detrás de estos productos');

        $this->get('/en')
            ->assertOk()
            ->assertSee('I build apps and systems for clinics, schools and businesses')
            ->assertSee('You tell me the problem; I take care of the technology.')
            ->assertSee('I build with Laravel and Flutter, the technology behind these products');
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

    public function test_about_chapter_and_stack_line_are_rendered(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Sobre mí')
            ->assertSee('Detrás del índice hay una sola persona.')
            ->assertSee('about-monogram', false)
            ->assertSee('about-monogram-window', false)
            ->assertSee('Alejandro Fedle Rueda Jiménez')
            ->assertSee('Laravel · Flutter · C#/.NET · MySQL')
            ->assertDontSee('GitHub · CI · Jira');
    }

    public function test_contact_and_home_seo_are_rendered(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Dos formas de trabajar conmigo')
            ->assertSee('La última hoja es tuya.')
            ->assertSee('Guardar contacto')
            ->assertSee('Escanea para guardar mi contacto')
            ->assertSee('/contacto-qr.svg', false)
            ->assertSee('/contacto.vcf', false)
            ->assertDontSee('Abrir asistente')
            ->assertDontSee('Hablar con el asistente')
            ->assertSee('href="/cotizar"', false)
            ->assertDontSee('href="https://github.com/alecz2303"', false)
            ->assertSee('<meta name="description" content="Desarrollador remoto con Laravel y Flutter', false)
            ->assertSee('<meta property="og:title"', false)
            ->assertSee('<link rel="canonical" href="https://alecz.dev">', false)
            ->assertSee('hreflang="en" href="https://alecz.dev/en"', false);
    }

    public function test_chapters_filters_menu_and_mobile_bar_are_rendered(): void
    {
        $response = $this->get('/')->assertOk();
        foreach (['01', '02', '03', '04'] as $chapter) {
            $response->assertSee('chapter-kicker', false);
        }
        $content = $response->getContent();
        $this->assertSame(4, substr_count($content, 'chapter-kicker'));
        foreach (['proyectos', 'servicios', 'sobre-mi', 'contacto'] as $anchor) {
            $response->assertSee('id="'.$anchor.'"', false)
                ->assertSee('data-chapter-link="'.$anchor.'"', false)
                ->assertSee('href="#'.$anchor.'"', false);
        }
        $response->assertSee('data-reading-progress', false)
            ->assertSee('data-back-to-top', false)
            ->assertSee('aria-label="Volver arriba"', false)
            ->assertSee('mobile-action-bar', false)
            ->assertSee('>Cotizar</a>', false)
            ->assertSee('https://wa.me/529611120913?text=', false)
            ->assertSee('href="tel:+529611120913"', false)
            ->assertSee('961 112 0913');
        // Category counts: Salud 3, Educación 2, Web 2, Apps 2, Negocios 1.
        foreach (['health' => 3, 'education' => 2, 'web' => 2, 'apps' => 2, 'business' => 1] as $cat => $count) {
            $this->assertSame($count, substr_count($content, 'data-category="'.$cat.'"'), $cat);
            $response->assertSee('data-index-filter="'.$cat.'"', false);
        }
        $response->assertSee('data-index-filter="all"', false)
            ->assertSee('>Todos</button>', false)
            ->assertSee('>Salud</button>', false)
            ->assertSee('>Educación</button>', false)
            ->assertSee('>Apps</button>', false)
            ->assertSee('>Negocios</button>', false);

        $this->get('/en')->assertOk()
            ->assertSee('>All</button>', false)
            ->assertSee('>Health</button>', false)
            ->assertSee('>Education</button>', false)
            ->assertSee('Save contact')
            ->assertSee('Scan to save my contact')
            ->assertSee('/en/contact.vcf', false)
            ->assertSee('/en/contact-qr.svg', false)
            ->assertSee('aria-label="Back to top"', false)
            ->assertSee('>Get a quote</a>', false);

        // Mobile bar hides on the quote page so it never competes
        // with the step navigation.
        $this->get('/cotizar')->assertOk()->assertDontSee('mobile-action-bar', false)
            ->assertDontSee('data-back-to-top', false);
        $this->get('/en/quote')->assertOk()->assertDontSee('mobile-action-bar', false)
            ->assertDontSee('data-back-to-top', false);
        // Detail pages mark Proyectos active in the pill menu.
        $this->get('/proyectos/doctotal')->assertOk()
            ->assertSee('data-chapter-link="proyectos" class="is-active"', false);
    }

    public function test_mobile_bar_uses_configured_channels_only(): void
    {
        config()->set('profile.contact.email', 'hola@example.com');
        config()->set('profile.contact.whatsapp', null);
        $this->get('/')->assertOk()
            ->assertSee('href="mailto:hola@example.com"', false)
            ->assertSee('>Correo</a>', false)
            ->assertSee('>LinkedIn</a>', false);

        config()->set('profile.contact.whatsapp', '+52 961 000 0000');
        $this->get('/')->assertOk()
            ->assertSee('https://wa.me/529610000000', false)
            ->assertSee('>WhatsApp</a>', false);
    }

    public function test_vcard_download_has_only_public_data(): void
    {
        config()->set('profile.contact.email', null);
        $response = $this->get('/contacto.vcf')->assertOk();
        $response->assertHeader('Content-Type', 'text/vcard; charset=UTF-8');
        $this->assertStringContainsString('attachment; filename="alejandro-rueda.vcf"',
            $response->headers->get('Content-Disposition'));
        $body = $response->getContent();
        foreach (['BEGIN:VCARD', 'FN:Alejandro Rueda', 'TITLE:Laravel & Flutter Developer',
                  'URL:https://alecz.dev', 'https://www.linkedin.com/in/aleczrueda', 'END:VCARD'] as $line) {
            $this->assertStringContainsString($line, $body);
        }
        $this->assertStringContainsString('TEL;TYPE=CELL:+529611120913', $body);
        $this->assertStringNotContainsString('EMAIL', $body);

        config()->set('profile.contact.email', 'hola@example.com');
        $this->assertStringContainsString('EMAIL;type=INTERNET:hola@example.com',
            $this->get('/en/contact.vcf')->assertOk()->getContent());
    }

    public function test_contact_qr_is_generated_for_the_current_host(): void
    {
        $local = $this->call('GET', 'http://alecz.test/contacto-qr.svg')->assertOk();
        $local->assertHeader('Content-Type', 'image/svg+xml');
        $this->assertStringContainsString('<svg', $local->getContent());

        $production = $this->call('GET', 'https://alecz.dev/contacto-qr.svg')->assertOk();
        // Different hosts encode different vCard URLs, so the QR
        // artwork must differ; a static production QR would not.
        $this->assertNotSame($local->getContent(), $production->getContent());

        $english = $this->call('GET', 'http://alecz.test/en/contact-qr.svg')->assertOk();
        $this->assertNotSame($local->getContent(), $english->getContent());

        // The vCard the local QR points at answers on that host.
        $this->call('GET', 'http://alecz.test/contacto.vcf')->assertOk()
            ->assertSee('BEGIN:VCARD', false);
    }

    public function test_quote_type_can_be_preselected_from_services(): void
    {
        $this->get('/cotizar?type=mobile')->assertOk()
            ->assertSee('value="mobile" checked', false);
        $this->get('/en/quote?type=integrations')->assertOk()
            ->assertSee('value="integrations" checked', false);
        $this->get('/cotizar?type=nope')->assertOk()
            ->assertDontSee('checked', false);
    }

    public function test_brand_seal_and_alan_acrostic_are_rendered(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('brand-seal', false)
            ->assertSee('brand-acrostic', false)
            ->assertSee('footer-acrostic', false)
            ->assertSee('about-acrostic', false)
            ->assertSee('<b>A</b>lecz', false)
            ->assertSee('<b>L</b>aravel', false)
            ->assertSee('<b>A</b>pps', false)
            ->assertSee('<b>N</b>ativas y web', false)
            ->assertSee('href="/" aria-label="Alecz, inicio"', false);
        $this->get('/en')->assertOk()
            ->assertSee('<b>N</b>ative &amp; web', false)
            ->assertSee('href="/en" aria-label="Alecz, home"', false);
        $favicon = file_get_contents(public_path('favicon.svg'));
        $this->assertStringContainsString('circle', $favicon);
        $this->assertStringContainsString('#c7502b', $favicon);
        $this->assertStringContainsString('italic', $favicon);
    }

    public function test_home_shows_compact_process_and_faq_in_both_languages(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Cómo trabajo')
            ->assertSee('Cuéntame el problema')
            ->assertSee('Propuesta clara antes de empezar')
            ->assertSee('Avances visibles hasta publicar')
            ->assertSee('Preguntas frecuentes')
            ->assertSee('¿Cuánto cuesta?')
            ->assertSee('¿Necesito saber de tecnología?')
            ->assertSee('¿Trabajas con clientes fuera de México?')
            ->assertSee('"@type":"FAQPage"', false)
            ->assertDontSee('$499');

        $this->get('/en')
            ->assertOk()
            ->assertSee('How I work')
            ->assertSee('Tell me the problem')
            ->assertSee('Frequently asked questions')
            ->assertSee('How much does it cost?')
            ->assertSee('Do I need to know about technology?')
            ->assertSee('"@type":"FAQPage"', false);
    }
}
