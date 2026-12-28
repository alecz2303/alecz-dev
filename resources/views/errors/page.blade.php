{{-- Standalone error sheet: inline styles only, no Vite/JS, so it
     still renders if the asset build or most of the app is down.
     Locale comes from the URL path because error rendering may happen
     before any route set the app locale. --}}
@php
    $code = (int) ($code ?? 500);
    $isEnglish = request()->is('en') || request()->is('en/*');
    $copy = [
        'es' => [
            'kicker' => 'Hoja fuera de lugar',
            'home' => 'Volver al inicio',
            'projects' => 'Ver proyectos',
            'quote' => 'Cotizar un proyecto',
            'retry' => 'Intentar de nuevo',
            'whatsapp' => 'Escribir por WhatsApp',
            'acrostic' => ['Alecz', 'Laravel', 'Apps', 'Nativas y web'],
            'pages' => [
                401 => ['Esta hoja pide llave.', 'Necesitas iniciar sesión para ver esta página.'],
                403 => ['Esta hoja no se abre desde aquí.', 'No tienes permiso para entrar a esta parte del sitio.'],
                404 => ['Esta hoja no está en el libro.', 'La página que buscas no existe o se movió de capítulo.'],
                419 => ['La hoja se quedó abierta demasiado tiempo.', 'Tu sesión expiró por seguridad. Recarga la página e inténtalo de nuevo.'],
                429 => ['Pasaste las hojas muy rápido.', 'Hubo demasiadas peticiones seguidas. Espera un momento y vuelve a intentarlo.'],
                500 => ['Se nos cayó una hoja.', 'Algo falló de nuestro lado, no del tuyo. Ya quedó registrado para revisarlo.'],
                503 => ['Estamos reacomodando el libro.', 'El sitio está en mantenimiento breve. Vuelve en unos minutos.'],
            ],
        ],
        'en' => [
            'kicker' => 'A page out of place',
            'home' => 'Back to home',
            'projects' => 'View projects',
            'quote' => 'Quote a project',
            'retry' => 'Try again',
            'whatsapp' => 'Message on WhatsApp',
            'acrostic' => ['Alecz', 'Laravel', 'Apps', 'Native & web'],
            'pages' => [
                401 => ['This page needs a key.', 'You need to sign in to view this page.'],
                403 => ['This page does not open from here.', 'You do not have permission to enter this part of the site.'],
                404 => ['This page is not in the book.', 'The page you are looking for does not exist or moved to another chapter.'],
                419 => ['This page sat open too long.', 'Your session expired for security. Reload the page and try again.'],
                429 => ['You flipped the pages too fast.', 'There were too many requests in a row. Wait a moment and try again.'],
                500 => ['We dropped a page.', 'Something failed on our side, not yours. It has been logged for review.'],
                503 => ['We are reshelving the book.', 'The site is briefly under maintenance. Please come back in a few minutes.'],
            ],
        ],
    ];
    $t = $copy[$isEnglish ? 'en' : 'es'];
    [$title, $text] = $t['pages'][$code] ?? $t['pages'][500];
    $homeUrl = $isEnglish ? '/en' : '/';
    $projectsUrl = $homeUrl.'#proyectos';
    $quoteUrl = $isEnglish ? '/en/quote' : '/cotizar';
    $whatsappText = $isEnglish
        ? 'Hi Alejandro, alecz.dev showed me an error and I wanted to reach you'
        : 'Hola Alejandro, alecz.dev me mostró un error y quería contactarte';
@endphp
<!DOCTYPE html>
<html lang="{{ $isEnglish ? 'en' : 'es' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<meta name="theme-color" content="#faf8f4">
<title>{{ $code }} · {{ $title }} · Alecz</title>
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<style>
    *{box-sizing:border-box;margin:0}
    body{background:#faf8f4;color:#1a1815;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;min-height:100svh;display:grid;place-items:center;padding:24px 18px}
    .sheet{background:#fffdf8;border:1px solid #e7e1d6;border-radius:8px 22px 22px 8px;box-shadow:0 30px 60px rgba(60,40,20,.16),inset 16px 0 26px -18px rgba(60,40,20,.35);max-width:620px;width:100%;padding:38px 40px 32px;animation:rise 1.1s cubic-bezier(.45,.1,.25,1) both}
    @keyframes rise{from{opacity:0;transform:translateY(56px) scale(.985)}to{opacity:1;transform:none}}
    @media (prefers-reduced-motion:reduce){.sheet{animation:none}}
    .brand{display:flex;align-items:center;gap:11px;text-decoration:none;color:inherit;margin-bottom:30px}
    .seal{width:46px;height:44px;border-radius:58% 42% 50% 50%/45% 58% 42% 55%;background:radial-gradient(circle at 32% 26%,#ef966f,#c7502b 48%,#7e2c14 88%);color:#f3d9c8;display:grid;place-items:center;font-family:Georgia,"Times New Roman",serif;font-size:27px;font-style:italic;line-height:1;text-shadow:0 3px 3px rgba(60,15,0,.7),0 -1px 1px rgba(255,225,205,.65);rotate:-8deg;box-shadow:inset 0 5px 12px rgba(255,215,195,.55),inset 0 -12px 20px rgba(60,15,0,.55),0 14px 26px rgba(126,44,20,.38)}
    .brand b{font-family:Georgia,"Times New Roman",serif;font-size:24px;font-weight:500;display:block;line-height:1}
    .brand small{font-size:9.5px;letter-spacing:.18em;text-transform:uppercase;color:#8a7f70}
    .kicker{font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:#c7502b;font-weight:700}
    .code{font-family:Georgia,"Times New Roman",serif;font-size:clamp(84px,18vw,132px);line-height:.95;font-weight:500;color:#c7502b;margin:8px 0 4px}
    h1{font-family:Georgia,"Times New Roman",serif;font-size:clamp(27px,6vw,38px);font-weight:500;line-height:1.12;margin-bottom:12px}
    p{font-size:15.5px;line-height:1.6;color:#4c463e;max-width:46ch}
    .actions{display:flex;flex-wrap:wrap;gap:10px;margin-top:28px}
    .btn{display:inline-block;padding:12px 18px;border-radius:999px;font-size:14px;font-weight:700;text-decoration:none;border:1px solid #e7e1d6;color:#1a1815;background:#faf8f4}
    .btn:hover{border-color:#c7502b;color:#c7502b}
    .btn-primary{background:#c7502b;border-color:#c7502b;color:#fff}
    .btn-primary:hover{color:#fff;opacity:.92}
    .btn:focus-visible,.brand:focus-visible{outline:3px solid rgba(199,80,43,.45);outline-offset:3px}
    .foot{margin-top:34px;padding-top:18px;border-top:1px solid #e7e1d6;font-family:Georgia,"Times New Roman",serif;font-size:14.5px;color:#6f675c;display:flex;flex-wrap:wrap;gap:6px 16px}
    .foot b{color:#c7502b}
    @media (max-width:560px){.sheet{padding:30px 24px 26px}.actions .btn{flex:1 1 auto;text-align:center}}
</style>
</head>
<body>
<main class="sheet">
    <a class="brand" href="{{ $homeUrl }}" aria-label="Alecz">
        <span class="seal" aria-hidden="true">a</span>
        <span><b>alecz</b><small>Laravel · Flutter</small></span>
    </a>
    <div class="kicker">{{ $t['kicker'] }}</div>
    <div class="code" aria-hidden="true">{{ $code }}</div>
    <h1>{{ $title }}</h1>
    <p>{{ $text }}</p>
    <div class="actions">
        @if ($code === 419)
            <a class="btn btn-primary" href="{{ $homeUrl }}" onclick="history.back();return false">{{ $t['retry'] }}</a>
        @endif
        <a class="btn {{ $code === 419 ? '' : 'btn-primary' }}" href="{{ $homeUrl }}">{{ $t['home'] }}</a>
        <a class="btn" href="{{ $projectsUrl }}">{{ $t['projects'] }}</a>
        <a class="btn" href="{{ $quoteUrl }}" data-quote-link>{{ $t['quote'] }}</a>
        @if (in_array($code, [500, 503], true))
            <a class="btn" href="https://wa.me/529611120913?text={{ urlencode($whatsappText) }}" rel="noopener noreferrer" target="_blank">{{ $t['whatsapp'] }}</a>
        @endif
    </div>
    <div class="foot" aria-hidden="true">
        @foreach ($t['acrostic'] as $line)
            <span><b>{{ mb_substr($line, 0, 1) }}</b>{{ mb_substr($line, 1) }}</span>
        @endforeach
    </div>
</main>
</body>
</html>
