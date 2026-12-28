<?php

namespace Tests\Feature;

use App\Mail\QuoteRequestMail;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class KoltPackageTest extends TestCase
{
    public function test_pill_menu_reveals_and_editorial_index_with_real_captures_are_rendered(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('nav-pill', false)
            ->assertSee('data-quote-link', false)
            ->assertSee('href="/cotizar"', false)
            ->assertSee('data-project-index', false)
            ->assertSee('project-index-list', false)
            ->assertDontSee('role="tablist"', false)
            ->assertSee('media/projects/doctotal/home.jpg', false)
            ->assertSee('media/projects/urpe/home.jpg', false)
            ->assertSee('Captura real de la página pública')
            ->assertSee('Quiero algo así');

        $this->get('/en')
            ->assertOk()
            ->assertSee('href="/en/quote"', false)
            ->assertSee('Real screenshot of the public homepage')
            ->assertSee('I want something like this');
    }

    public function test_editorial_page_loader_shows_on_every_load_and_never_blocks(): void
    {
        foreach (['/', '/en', '/cotizar', '/en/quote'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('data-page-loader', false)
                ->assertSee('page-loader-seal', false)
                ->assertSee('aria-hidden="true"', false);
        }

        $head = file_get_contents(resource_path('views/partials/page-loader-head.blade.php'));
        $loader = file_get_contents(resource_path('views/partials/page-loader.blade.php'));
        $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));
        // Paper sheet with terracotta stamp, word and fine progress line.
        $this->assertStringContainsString('page-loader-stamp', $head);
        $this->assertStringContainsString('page-loader-progress', $head);
        $this->assertStringContainsString('translateY(-102%)', $head);
        // Every load, no session gate (Alecz, 2026-12-28): a stale
        // session flag from the previous version hid it entirely.
        $this->assertStringNotContainsString('sessionStorage', $head.$loader);
        // Critical style/class script in <head> before Vite CSS, div
        // first in <body>: flagged and styled before first paint.
        $this->assertLessThan(strpos($layout, '@vite('), strpos($layout, "page-loader-head"));
        $this->assertLessThan(strpos($layout, 'skip-link'), strpos($layout, "partials.page-loader'"));
        $this->assertStringContainsString("classList.add('show-page-loader')", $head);
        // Back button (bfcache) never resurrects a stuck sheet.
        $this->assertStringContainsString("addEventListener('pagehide', removeLoader)", $loader);
        $this->assertStringContainsString('if (event.persisted) removeLoader();', $loader);
        // Visible time counts from the first real paint (double rAF),
        // never from navigation start.
        $this->assertStringContainsString('requestAnimationFrame', $loader);
        $this->assertStringContainsString('setTimeout(leave, 850)', $loader);
        $this->assertStringNotContainsString('timeOrigin', $loader);
        // No JS or reduced motion: no loader at all.
        $this->assertStringContainsString('<noscript>', $head);
        $this->assertStringContainsString('(prefers-reduced-motion: reduce)', $head);
        $this->assertStringContainsString('@media (prefers-reduced-motion:reduce)', $head);
    }

    public function test_marked_wax_seal_is_used_across_the_site(): void
    {
        // Lacre marcado (Alecz, 2026-12-28): one reusable .wax-seal
        // class in menu, about, contact, footer and back-to-top.
        $this->get('/')
            ->assertOk()
            ->assertSee('brand-seal wax-seal', false)
            ->assertSee('about-monogram-letter wax-seal', false)
            ->assertSee('contact-save-seal wax-seal', false)
            ->assertSee('footer-seal wax-seal', false)
            ->assertSee('back-to-top wax-seal', false)
            ->assertSee('page-loader-seal wax-seal', false);

        $css = file_get_contents(resource_path('css/kolt.css'));
        $this->assertStringContainsString('.wax-seal {', $css);
        // Organic irregular edge, wax shine, pressed-in letter.
        $this->assertStringContainsString('border-radius: 58% 42% 50% 50% / 45% 58% 42% 55%', $css);
        $this->assertStringContainsString('radial-gradient(circle at 32% 26%, #ef966f, #c7502b 48%, #7e2c14 88%)', $css);
        $this->assertStringContainsString('inset 0 -12px 20px rgba(60, 15, 0, .55)', $css);
        $this->assertStringContainsString('text-shadow: 0 3px 3px rgba(60, 15, 0, .7)', $css);

        // Loader critical CSS and standalone error pages carry the
        // same wax inline, since neither can rely on the Vite bundle.
        $head = file_get_contents(resource_path('views/partials/page-loader-head.blade.php'));
        $this->assertStringContainsString('border-radius:58% 42% 50% 50%/45% 58% 42% 55%', $head);
        $this->assertStringContainsString('radial-gradient(circle at 32% 26%,#ef966f,#c7502b 48%,#7e2c14 88%)', $head);
        $error = file_get_contents(resource_path('views/errors/page.blade.php'));
        $this->assertStringContainsString('radial-gradient(circle at 32% 26%,#ef966f,#c7502b 48%,#7e2c14 88%)', $error);
    }

    public function test_quote_pages_render_five_steps_in_both_languages(): void
    {
        $this->get('/cotizar')
            ->assertOk()
            ->assertSee('Cuéntame tu proyecto')
            ->assertSee('Sistema en línea para tu negocio')
            ->assertSee('Todavía no sé')
            ->assertSee('Revisa y envía')
            ->assertSee('name="website"', false);

        $this->get('/en/quote')
            ->assertOk()
            ->assertSee('Tell me about your project')
            ->assertSee('An online system for your business')
            ->assertSee('Review and send');
    }

    public function test_quote_submission_sends_mail_to_configured_inbox(): void
    {
        Mail::fake();
        Config::set('profile.contact.email', 'hola@example.com');

        $this->post('/cotizar', [
            'type' => 'web',
            'goal' => 'operations',
            'description' => 'Sistema de citas para mi clínica.',
            'name' => 'Ana Prueba',
            'email' => 'ana@example.com',
            'whatsapp' => '+52 961 000 0000',
        ])->assertRedirect('/cotizar')->assertSessionHas('quote_sent', true);

        Mail::assertSent(QuoteRequestMail::class, function (QuoteRequestMail $mail) {
            return $mail->hasTo('hola@example.com')
                && $mail->data['name'] === 'Ana Prueba'
                && $mail->data['type'] === 'web';
        });
    }

    public function test_quote_validation_and_honeypot(): void
    {
        Mail::fake();
        Config::set('profile.contact.email', 'hola@example.com');

        $this->post('/cotizar', ['type' => 'nope', 'email' => 'bad'])
            ->assertSessionHasErrors(['type', 'goal', 'name', 'email']);

        $this->post('/cotizar', [
            'type' => 'web', 'goal' => 'clients', 'name' => 'Bot',
            'email' => 'bot@example.com', 'website' => 'https://spam.example',
        ])->assertSessionHas('quote_sent', true);

        Mail::assertNothingSent();
    }

    public function test_quote_without_configured_inbox_keeps_input_and_explains(): void
    {
        Mail::fake();
        Config::set('profile.contact.email', null);

        $this->post('/en/quote', [
            'type' => 'mobile', 'goal' => 'clients',
            'name' => 'Ana', 'email' => 'ana@example.com',
        ])->assertSessionHasErrors('email')->assertSessionHasInput('name', 'Ana');

        Mail::assertNothingSent();
    }

    public function test_transition_fallback_and_visible_reveal_logic_are_present(): void
    {
        $css = file_get_contents(resource_path('css/kolt.css'));
        $js = file_get_contents(resource_path('js/kolt.js'));
        // Book-sheet sweep: 64px slow rise over 1.3s with slight scale and
        // a transient top shadow, staggered, delayed after the intro.
        $this->assertStringContainsString('translateY(64px) scale(.985)', $css);
        $this->assertStringContainsString('opacity 1.3s cubic-bezier(.45, .1, .25, 1)', $css);
        $this->assertStringContainsString('drop-shadow(0 -22px 28px', $css);
        $this->assertStringContainsString("rootMargin: '0px 0px 12% 0px'", $js);
        $this->assertStringContainsString('inFirstViewport ? 950 : 0', $js);
        $this->assertStringContainsString('Math.min(index, 5) * 170', $js);
        // Fast scroll settles passed content instantly; no invisible gaps.
        $this->assertStringContainsString('is-instant', $css);
        $this->assertStringContainsString('is-instant', $js);
        // Editorial index preview sweep (~.95s) and quote sheet (~1.08s).
        $this->assertStringContainsString('index-in .95s', $css);
        $this->assertStringContainsString('position: sticky', $css);
        $this->assertStringContainsString('data-index-button', $js);
        $this->assertStringContainsString('aria-pressed', $js);
        $this->assertStringContainsString('ArrowDown', $js);
        $this->assertStringNotContainsString('data-showcase', $js);
        $this->assertStringNotContainsString('.showcase-', $css);
        $this->assertStringContainsString('transition: transform 1.08s', $css);
        $this->assertStringContainsString('sheet-arrive 1.05s', $css);
        $this->assertStringContainsString('}, 1090);', $js);
        // Index preview sweep restart and Firefox-safe quote sheet overlay.
        $this->assertStringContainsString('is-entering', $css);
        $this->assertStringContainsString('is-entering', $js);
        $this->assertStringContainsString('quote-sheet-overlay', $css);
        $this->assertStringContainsString('quote-sheet-overlay', $js);
        $this->assertStringContainsString('sheet-arrive', $css);
        // Chapter menu, reading progress, kinetic type and filters.
        $this->assertStringContainsString('data-chapter-link', $js);
        $this->assertStringContainsString('--reading-progress', $js);
        $this->assertStringContainsString('--kinetic', $js);
        $this->assertStringContainsString('data-index-filter', $js);
        $this->assertStringContainsString('.chapter-kicker', $css);
        $this->assertStringContainsString('.mobile-action-bar', $css);
        $this->assertStringContainsString('safe-area-inset-bottom', $css);
        // Back-to-top seal: hidden until ~600px, above the mobile bar.
        $this->assertStringContainsString('.back-to-top.is-visible', $css);
        $this->assertStringContainsString('bottom: calc(6.1rem + env(safe-area-inset-bottom', $css);
        $this->assertStringContainsString('data-back-to-top', $js);
        $this->assertStringContainsString('window.scrollY > 600', $js);
        $this->assertStringContainsString("behavior: reduceMotion ? 'auto' : 'smooth'", $js);
        $this->assertStringContainsString('scaleX(calc(1 + var(--kinetic', $css);
        // Back-button bfcache restore must not resurrect the risen
        // paper sheet over a dimmed page (blank screen in Firefox).
        $this->assertStringContainsString("addEventListener('pageshow'", $js);
        $this->assertStringContainsString('cleanLeavingState(event.persisted)', $js);
        $this->assertStringContainsString("classList.remove('page-leaving')", $js);
        $this->assertStringNotContainsString('startViewTransition', $js);
        $this->assertStringNotContainsString('@view-transition', $css);
    }

    public function test_sitemap_includes_quote_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('https://alecz.dev/cotizar</loc>', false)
            ->assertSee('https://alecz.dev/en/quote</loc>', false);
    }
}
