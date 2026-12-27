<?php

return [
    // Canonical public origin for SEO metadata (canonical, og:url,
    // hreflang, schema, sitemap). Internal links and assets stay
    // host-relative so the site works via Laragon or an ngrok
    // tunnel, while search engines always see production.
    'canonical_url' => env('CANONICAL_URL', 'https://alecz.dev'),
    'social' => [
        'image' => [
            'es' => 'media/social/alecz-social-card-v3.png',
            'en' => 'media/social/alecz-social-card-v3-en.png',
        ],
        'width' => 1200,
        'height' => 630,
        'type' => 'image/png',
        'alt' => [
            'es' => 'Alecz — Construyo productos que la gente sí usa. Apps y sistemas para clínicas, escuelas y negocios.',
            'en' => 'Alecz — I build products people actually use. Apps and systems for clinics, schools and businesses.',
        ],
    ],
    'job_title' => [
        'es' => 'Desarrollador Remoto de Producto · Laravel & Flutter',
        'en' => 'Remote Laravel & Flutter Product Developer',
    ],
    // Public identity link for Schema.org sameAs, also rendered as
    // the LinkedIn link in the contact chapter. GitHub was removed
    // from sameAs 2026-12-07 at Alecz's request and stays unlinked.
    'same_as' => [
        'https://www.linkedin.com/in/aleczrueda',
    ],
    'knows_about' => [
        'Laravel',
        'PHP',
        'Flutter',
        'Dart',
        'C#',
        '.NET',
        'REST APIs',
        'SaaS products',
        'Mobile applications',
        'Biometric software',
        'Software integrations',
        'Remote software development',
        'Product development',
    ],
];
