<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Render the branded error sheets instead of the debug page.
        config(['app.debug' => false]);

        // Test-only routes that force each error; nothing like this is
        // registered in routes/web.php for production.
        Route::get('/__error/{code}', fn (int $code) => abort($code));
        Route::get('/en/__error/{code}', fn (int $code) => abort($code));
    }

    public function test_each_error_code_renders_the_branded_sheet_in_spanish(): void
    {
        $titles = [
            401 => 'Esta hoja pide llave.',
            403 => 'Esta hoja no se abre desde aquí.',
            404 => 'Esta hoja no está en el libro.',
            419 => 'La hoja se quedó abierta demasiado tiempo.',
            429 => 'Pasaste las hojas muy rápido.',
            500 => 'Se nos cayó una hoja.',
            503 => 'Estamos reacomodando el libro.',
        ];

        foreach ($titles as $code => $title) {
            $this->get("/__error/{$code}")
                ->assertStatus($code)
                ->assertSee($title)
                ->assertSee('Hoja fuera de lugar')
                ->assertSee('noindex,nofollow', false)
                ->assertSee('Volver al inicio')
                ->assertSee('Ver proyectos')
                ->assertSee('Cotizar un proyecto')
                ->assertSee('href="/cotizar"', false)
                ->assertSee('ativas y web')
                ->assertDontSee('Stack trace')
                ->assertDontSee('alecz@dev:~$');
        }
    }

    public function test_error_pages_are_english_under_the_en_path(): void
    {
        $this->get('/en/__error/404')
            ->assertStatus(404)
            ->assertSee('This page is not in the book.')
            ->assertSee('Back to home')
            ->assertSee('View projects')
            ->assertSee('href="/en/quote"', false)
            ->assertSee('ative &amp; web', false);

        $this->get('/en/__error/500')
            ->assertStatus(500)
            ->assertSee('We dropped a page.')
            ->assertSee('Message on WhatsApp');
    }

    public function test_unknown_urls_use_the_branded_404_in_both_languages(): void
    {
        $this->get('/esta-pagina-no-existe')
            ->assertStatus(404)
            ->assertSee('Esta hoja no está en el libro.');

        $this->get('/en/this-page-does-not-exist')
            ->assertStatus(404)
            ->assertSee('This page is not in the book.');
    }

    public function test_server_errors_offer_whatsapp_and_419_offers_retry(): void
    {
        foreach ([500, 503] as $code) {
            $this->get("/__error/{$code}")
                ->assertStatus($code)
                ->assertSee('https://wa.me/529611120913', false)
                ->assertSee('Escribir por WhatsApp');
        }

        $this->get('/__error/419')
            ->assertStatus(419)
            ->assertSee('Intentar de nuevo')
            ->assertSee('Tu sesión expiró por seguridad.');

        $this->get('/__error/404')
            ->assertStatus(404)
            ->assertDontSee('wa.me');
    }
}
