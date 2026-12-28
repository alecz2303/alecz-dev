<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    @php($isEnglish = app()->getLocale() === 'en')
    @php($slug = request()->route('slug'))
    @php($isQuote = request()->routeIs('quote', 'en.quote'))
    {{-- Internal links are host-relative so Laragon/ngrok/production
         all work; SEO URLs below are pinned to the canonical origin. --}}
    @php($spanishPath = $slug ? route('projects.show', $slug, false) : ($isQuote ? route('quote', [], false) : route('home', [], false)))
    @php($englishPath = $slug ? route('en.projects.show', $slug, false) : ($isQuote ? route('en.quote', [], false) : route('en.home', [], false)))
    @php($canonicalBase = rtrim(config('seo.canonical_url'), '/'))
    @php($canonical = fn (string $path) => $path === '/' ? $canonicalBase : $canonicalBase.$path)
    @php($spanishUrl = $canonical($spanishPath))
    @php($englishUrl = $canonical($englishPath))
    @php($currentCanonical = $canonical(request()->getPathInfo()))
    @php($homeUrl = $isEnglish ? route('en.home', [], false) : route('home', [], false))
    @php($quoteUrl = $isEnglish ? route('en.quote', [], false) : route('quote', [], false))
    @php($sectionHref = fn (string $fragment) => ($slug || $isQuote) ? $homeUrl.'#'.$fragment : '#'.$fragment)
    @php($seoImage = $canonicalBase.'/'.ltrim(config('seo.social.image.'.app()->getLocale(), config('seo.social.image.es')), '/'))
    @php($seoImageAlt = config('seo.social.alt.'.app()->getLocale(), config('seo.social.alt.es')))
    @php($seoImageWidth = config('seo.social.width', 1200))
    @php($seoImageHeight = config('seo.social.height', 630))
    @php($structuredData = $slug && isset($project) ? [
        '@context' => 'https://schema.org',
        '@type' => 'CreativeWork',
        '@id' => $currentCanonical.'#case-study',
        'name' => $project['name'].' · Case Study',
        'description' => $project['summary'],
        'url' => $currentCanonical,
        'inLanguage' => $isEnglish ? 'en' : 'es',
        'image' => $seoImage,
        'keywords' => implode(', ', $project['stack'] ?? []),
        'author' => [
            '@type' => 'Person',
            '@id' => $canonicalBase.'#person',
            'name' => config('profile.name'),
            'alternateName' => config('profile.brand'),
        ],
    ] : [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => $canonicalBase.'#website',
                'url' => $canonicalBase,
                'name' => 'Alecz',
                'inLanguage' => ['es', 'en'],
            ],
            [
                '@type' => 'ProfilePage',
                '@id' => $currentCanonical.'#profile',
                'url' => $currentCanonical,
                'name' => $isEnglish ? 'Alecz · Professional Portfolio' : 'Alecz · Portafolio profesional',
                'description' => __('ui.meta.home_description'),
                'inLanguage' => $isEnglish ? 'en' : 'es',
                'image' => $seoImage,
                'mainEntity' => [
                    '@type' => 'Person',
                    '@id' => $canonicalBase.'#person',
                    'name' => config('profile.name'),
                    'alternateName' => config('profile.brand'),
                    'jobTitle' => config('seo.job_title.'.app()->getLocale(), config('seo.job_title.en')),
                    'description' => __('ui.meta.home_description'),
                    'url' => $canonicalBase,
                    'sameAs' => config('seo.same_as', []),
                    'homeLocation' => [
                        '@type' => 'Place',
                        'name' => 'Mexico',
                        'address' => [
                            '@type' => 'PostalAddress',
                            'addressCountry' => 'MX',
                        ],
                    ],
                    'seeks' => [
                        [
                            '@type' => 'Demand',
                            'name' => $isEnglish ? 'Remote Laravel / Flutter developer role' : 'Puesto remoto de desarrollo Laravel / Flutter',
                        ],
                        [
                            '@type' => 'Demand',
                            'name' => $isEnglish ? 'Freelance product development project' : 'Proyecto freelance de desarrollo de producto',
                        ],
                    ],
                    'knowsAbout' => config('seo.knows_about', []),
                ],
            ],
        ],
    ])
    <script>document.documentElement.classList.add('js')</script><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', __('ui.meta.default_description'))"><meta name="robots" content="@yield('robots', 'index,follow')">
    <meta property="og:type" content="{{ $slug ? 'article' : 'website' }}"><meta property="og:site_name" content="Alecz"><meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title', 'Alecz · Remote Laravel & Flutter Product Developer')))"><meta property="og:description" content="@yield('og_description', trim($__env->yieldContent('meta_description', __('ui.meta.short_description'))))"><meta property="og:url" content="{{ $currentCanonical }}"><meta property="og:locale" content="{{ $isEnglish ? 'en_US' : 'es_MX' }}"><meta property="og:image" content="{{ $seoImage }}"><meta property="og:image:width" content="{{ $seoImageWidth }}"><meta property="og:image:height" content="{{ $seoImageHeight }}"><meta property="og:image:alt" content="{{ $seoImageAlt }}">
    <meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="@yield('og_title', trim($__env->yieldContent('title', 'Alecz · Remote Laravel & Flutter Product Developer')))"><meta name="twitter:description" content="@yield('og_description', trim($__env->yieldContent('meta_description', __('ui.meta.short_description'))))"><meta name="twitter:image" content="{{ $seoImage }}"><meta name="twitter:image:alt" content="{{ $seoImageAlt }}">
    <link rel="canonical" href="{{ $currentCanonical }}">
    <link rel="alternate" hreflang="es" href="{{ $spanishUrl }}"><link rel="alternate" hreflang="en" href="{{ $englishUrl }}"><link rel="alternate" hreflang="x-default" href="{{ $spanishUrl }}"><link rel="icon" href="/favicon.svg" type="image/svg+xml"><meta name="theme-color" content="#faf8f4">
    <script type="application/ld+json">@json($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
    <title>@yield('title', 'Alecz · Remote Laravel & Flutter Product Developer')</title>
    @include('partials.page-loader-head')
    @vite(['resources/css/app.css','resources/css/projects.css','resources/css/services.css','resources/css/case-media.css','resources/css/localization.css','resources/css/microinteractions.css','resources/css/mockups.css','resources/css/kolt.css','resources/js/app.js','resources/js/microinteractions.js','resources/js/kolt.js'])
</head>
<body>
@include('partials.page-loader')
<a class="skip-link" href="#contenido">{{ __('ui.nav.skip') }}</a>
<div class="site-shell"><header class="site-header" data-site-header><div class="nav-pill"><a class="brand" href="{{ $homeUrl }}" aria-label="{{ __('ui.nav.home') }}">
<span class="brand-seal wax-seal" aria-hidden="true">a</span>
<span class="brand-word"><span class="brand-name">alecz</span><span class="brand-tagline">{{ __('ui.brand.tagline') }}</span></span>
<span class="brand-acrostic" aria-hidden="true">@foreach (__('ui.brand.acrostic') as $line)<span><b>{{ mb_substr($line, 0, 1) }}</b>{{ mb_substr($line, 1) }}</span>@endforeach</span>
</a><nav class="site-nav" id="primary-navigation" aria-label="{{ __('ui.nav.label') }}" data-nav><a href="{{ $sectionHref('proyectos') }}" data-chapter-link="proyectos"@if ($slug && 'proyectos' === 'proyectos') class="is-active" aria-current="true" @endif>{{ __('ui.nav.projects') }}</a><a href="{{ $sectionHref('servicios') }}" data-chapter-link="servicios"@if ($slug && 'servicios' === 'proyectos') class="is-active" aria-current="true" @endif>{{ __('ui.nav.services') }}</a><a href="{{ $sectionHref('sobre-mi') }}" data-chapter-link="sobre-mi"@if ($slug && 'sobre-mi' === 'proyectos') class="is-active" aria-current="true" @endif>{{ __('ui.nav.about') }}</a><a href="{{ $sectionHref('contacto') }}" data-chapter-link="contacto"@if ($slug && 'contacto' === 'proyectos') class="is-active" aria-current="true" @endif>{{ __('ui.nav.contact') }}</a><a class="nav-quote-mobile" href="{{ $quoteUrl }}" data-quote-link>{{ __('ui.nav.quote') }}</a></nav><span class="nav-progress" aria-hidden="true"><i data-reading-progress></i></span><div class="header-actions"><div class="locale-switch" role="group" aria-label="{{ __('ui.nav.language_label') }}" data-active="{{ $isEnglish ? 'en' : 'es' }}"><span class="locale-thumb" aria-hidden="true"></span><a href="{{ $spanishPath }}" hreflang="es" data-locale="es" @if (!$isEnglish) aria-current="true" @endif>ES</a><a href="{{ $englishPath }}" hreflang="en" data-locale="en" @if ($isEnglish) aria-current="true" @endif>EN</a></div><a class="nav-quote" href="{{ $quoteUrl }}" data-quote-link>{{ __('ui.nav.quote') }}</a><button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="{{ __('ui.nav.menu') }}" data-nav-toggle><span class="nav-toggle-label">{{ __('ui.nav.menu') }}</span><span class="nav-toggle-dots" aria-hidden="true"><i></i><i></i></span></button></div></div></header><main id="contenido">@yield('content')</main></div>
@unless ($isQuote)
<button class="back-to-top wax-seal" type="button" aria-label="{{ __('ui.mobile.back_to_top') }}" title="{{ __('ui.mobile.back_to_top') }}" data-back-to-top><span aria-hidden="true">↑</span></button>
<nav class="mobile-action-bar" aria-label="{{ __('ui.mobile.label') }}">
    <a class="mobile-action mobile-action-primary" href="{{ $quoteUrl }}" data-quote-link>{{ __('ui.mobile.quote') }}</a>
    @if (config('profile.contact.email'))
        <a class="mobile-action" href="mailto:{{ config('profile.contact.email') }}">{{ __('ui.mobile.email') }}</a>
    @endif
    @if (config('profile.contact.whatsapp'))
        <a class="mobile-action" href="https://wa.me/{{ preg_replace('/\D+/', '', config('profile.contact.whatsapp')) }}?text={{ urlencode(__('ui.mobile.whatsapp_text')) }}" rel="noopener noreferrer" target="_blank">{{ __('ui.mobile.whatsapp') }}</a>
    @else
        <a class="mobile-action" href="{{ config('seo.same_as.0') }}" rel="noopener noreferrer" target="_blank">{{ __('ui.mobile.linkedin') }}</a>
    @endif
</nav>
@endunless
</body></html>