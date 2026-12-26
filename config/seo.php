<?php

return [
    // Canonical public origin for SEO metadata (canonical, og:url,
    // hreflang, schema, sitemap). Internal links and assets stay
    // host-relative so the site works via Laragon or an ngrok
    // tunnel, while search engines always see production.
    'canonical_url' => env('CANONICAL_URL', 'https://alecz.dev'),
    'social' => [
        'image' => 'media/social/alecz-social-card-v2.png',
        'width' => 1200,
        'height' => 630,
        'type' => 'image/png',
        'alt' => [
            'es' => 'Alecz — Desarrollador Remoto de Producto con Laravel y Flutter. Portafolio de productos digitales reales.',
            'en' => 'Alecz — Remote Laravel & Flutter Product Developer. Portfolio of real digital products.',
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
