<?php

use App\Http\Controllers\PortfolioChatController;
use App\Http\Controllers\QuoteController;
use Illuminate\Support\Facades\Route;

$projectPage = function (string $slug, string $locale = 'es') {
    app()->setLocale($locale);

    $config = $locale === 'en' ? 'portfolio_en' : 'portfolio';
    $projects = collect(config("{$config}.projects", []));
    $project = $projects->firstWhere('slug', $slug);

    abort_unless($project, 404);

    $currentIndex = $projects->search(fn (array $item) => $item['slug'] === $slug);
    $previous = $currentIndex > 0 ? $projects->get($currentIndex - 1) : null;
    $next = $currentIndex < $projects->count() - 1 ? $projects->get($currentIndex + 1) : null;

    return view('projects.show', compact('project', 'previous', 'next'));
};

Route::get('/', function () {
    app()->setLocale('es');

    return view('home');
})->name('home');

Route::get('/en', function () {
    app()->setLocale('en');

    return view('home');
})->name('en.home');

Route::post('/chat', PortfolioChatController::class)
    ->defaults('locale', 'es')
    ->middleware('throttle:30,1')
    ->name('chat');

Route::post('/en/chat', PortfolioChatController::class)
    ->defaults('locale', 'en')
    ->middleware('throttle:30,1')
    ->name('en.chat');

Route::get('/cotizar', fn () => app(QuoteController::class)->show('es'))->name('quote');
Route::post('/cotizar', fn (\Illuminate\Http\Request $request) => app(QuoteController::class)->store($request, 'es'))
    ->middleware('throttle:5,1')->name('quote.store');
Route::get('/en/quote', fn () => app(QuoteController::class)->show('en'))->name('en.quote');
Route::post('/en/quote', fn (\Illuminate\Http\Request $request) => app(QuoteController::class)->store($request, 'en'))
    ->middleware('throttle:5,1')->name('en.quote.store');

Route::get('/proyectos/{slug}', fn (string $slug) => $projectPage($slug, 'es'))
    ->name('projects.show');

Route::get('/en/projects/{slug}', fn (string $slug) => $projectPage($slug, 'en'))
    ->name('en.projects.show');

Route::get('/robots.txt', function () {
    $lines = app()->environment('production')
        ? ['User-agent: *', 'Allow: /', 'Sitemap: '.rtrim(config('seo.canonical_url'), '/').'/sitemap.xml']
        : ['User-agent: *', 'Disallow: /'];

    return response(implode("\n", $lines)."\n", 200)
        ->header('Content-Type', 'text/plain; charset=UTF-8');
})->name('robots');

Route::get('/sitemap.xml', function () {
    $spanishProjects = collect(config('portfolio.projects', []));
    $englishProjects = collect(config('portfolio_en.projects', []));

    // Sitemap URLs are pinned to the canonical production origin,
    // never to the host serving the request (Laragon/ngrok).
    $base = rtrim(config('seo.canonical_url'), '/');
    $paths = collect([route('home', [], false), route('en.home', [], false), route('quote', [], false), route('en.quote', [], false)])
        ->merge($spanishProjects->map(fn (array $project) => route('projects.show', $project['slug'], false)))
        ->merge($englishProjects->map(fn (array $project) => route('en.projects.show', $project['slug'], false)));
    $urls = $paths->map(fn (string $path) => $path === '/' ? $base : $base.$path);

    $xml = view('sitemap', compact('urls'))->render();

    return response($xml, 200)
        ->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

$vcard = function () {
    $lines = [
        'BEGIN:VCARD',
        'VERSION:3.0',
        'FN:Alejandro Rueda',
        'N:Rueda;Alejandro;;;',
        'TITLE:Laravel & Flutter Developer',
        'URL:https://alecz.dev',
        'URL;type=LinkedIn:https://www.linkedin.com/in/aleczrueda',
        'ADR;type=HOME:;;;;;;Mexico',
    ];
    if ($whatsapp = config('profile.contact.whatsapp')) {
        $lines[] = 'TEL;TYPE=CELL:+'.preg_replace('/\D+/', '', $whatsapp);
    }
    if ($email = config('profile.contact.email')) {
        $lines[] = 'EMAIL;type=INTERNET:'.$email;
    }
    $lines[] = 'END:VCARD';

    return response(implode("\r\n", $lines)."\r\n", 200)
        ->header('Content-Type', 'text/vcard; charset=UTF-8')
        ->header('Content-Disposition', 'attachment; filename="alejandro-rueda.vcf"');
};
Route::get('/contacto.vcf', $vcard)->name('contact.vcf');
Route::get('/en/contact.vcf', $vcard)->name('en.contact.vcf');

// QR generated per request host so it points at the vCard on the
// same host serving the page (Laragon locally, alecz.dev in
// production) instead of a static image baked for production.
$contactQr = function (string $vcardRoute) {
    $url = route($vcardRoute);

    $svg = \Illuminate\Support\Facades\Cache::rememberForever(
        'contact-qr:'.sha1($url),
        function () use ($url) {
            $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                new \BaconQrCode\Renderer\RendererStyle\RendererStyle(
                    224,
                    2,
                    null,
                    null,
                    \BaconQrCode\Renderer\RendererStyle\Fill::uniformColor(
                        new \BaconQrCode\Renderer\Color\Rgb(250, 248, 244),
                        new \BaconQrCode\Renderer\Color\Rgb(26, 24, 21)
                    )
                ),
                new \BaconQrCode\Renderer\Image\SvgImageBackEnd
            );

            return (new \BaconQrCode\Writer($renderer))->writeString($url);
        }
    );

    return response($svg, 200)
        ->header('Content-Type', 'image/svg+xml')
        ->header('Cache-Control', 'public, max-age=86400');
};
Route::get('/contacto-qr.svg', fn () => $contactQr('contact.vcf'))->name('contact.qr');
Route::get('/en/contact-qr.svg', fn () => $contactQr('en.contact.vcf'))->name('en.contact.qr');
