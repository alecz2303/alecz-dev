<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    @php($isEnglish = app()->getLocale() === 'en')
    @php($slug = request()->route('slug'))
    @php($isQuote = request()->routeIs('quote', 'en.quote'))
    @php($spanishUrl = $slug ? route('projects.show', $slug) : ($isQuote ? route('quote') : route('home')))
    @php($englishUrl = $slug ? route('en.projects.show', $slug) : ($isQuote ? route('en.quote') : route('en.home')))
    @php($homeUrl = $isEnglish ? route('en.home') : route('home'))
    @php($quoteUrl = $isEnglish ? route('en.quote') : route('quote'))
    @php($sectionHref = fn (string $fragment) => ($slug || $isQuote) ? $homeUrl.'#'.$fragment : '#'.$fragment)
    @php($seoImage = asset(config('seo.social.image')))
    @php($seoImageAlt = config('seo.social.alt.'.app()->getLocale(), config('seo.social.alt.es')))
    @php($seoImageWidth = config('seo.social.width', 1200))
    @php($seoImageHeight = config('seo.social.height', 630))
    @php($structuredData = $slug && isset($project) ? [
        '@context' => 'https://schema.org',
        '@type' => 'CreativeWork',
        '@id' => url()->current().'#case-study',
        'name' => $project['name'].' · Case Study',
        'description' => $project['summary'],
        'url' => url()->current(),
        'inLanguage' => $isEnglish ? 'en' : 'es',
        'image' => $seoImage,
        'keywords' => implode(', ', $project['stack'] ?? []),
        'author' => [
            '@type' => 'Person',
            '@id' => route('home').'#person',
            'name' => config('profile.name'),
            'alternateName' => config('profile.brand'),
        ],
    ] : [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebSite',
                '@id' => route('home').'#website',
                'url' => route('home'),
                'name' => 'Alecz',
                'inLanguage' => ['es', 'en'],
            ],
            [
                '@type' => 'ProfilePage',
                '@id' => url()->current().'#profile',
                'url' => url()->current(),
                'name' => $isEnglish ? 'Alecz · Professional Portfolio' : 'Alecz · Portafolio profesional',
                'description' => __('ui.meta.home_description'),
                'inLanguage' => $isEnglish ? 'en' : 'es',
                'image' => $seoImage,
                'mainEntity' => [
                    '@type' => 'Person',
                    '@id' => route('home').'#person',
                    'name' => config('profile.name'),
                    'alternateName' => config('profile.brand'),
                    'jobTitle' => config('seo.job_title.'.app()->getLocale(), config('seo.job_title.en')),
                    'description' => __('ui.meta.home_description'),
                    'url' => route('home'),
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
    <meta property="og:type" content="{{ $slug ? 'article' : 'website' }}"><meta property="og:site_name" content="Alecz"><meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title', 'Alecz · Remote Laravel & Flutter Product Developer')))"><meta property="og:description" content="@yield('og_description', trim($__env->yieldContent('meta_description', __('ui.meta.short_description'))))"><meta property="og:url" content="{{ url()->current() }}"><meta property="og:locale" content="{{ $isEnglish ? 'en_US' : 'es_MX' }}"><meta property="og:image" content="{{ $seoImage }}"><meta property="og:image:width" content="{{ $seoImageWidth }}"><meta property="og:image:height" content="{{ $seoImageHeight }}"><meta property="og:image:alt" content="{{ $seoImageAlt }}">
    <meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="@yield('og_title', trim($__env->yieldContent('title', 'Alecz · Remote Laravel & Flutter Product Developer')))"><meta name="twitter:description" content="@yield('og_description', trim($__env->yieldContent('meta_description', __('ui.meta.short_description'))))"><meta name="twitter:image" content="{{ $seoImage }}"><meta name="twitter:image:alt" content="{{ $seoImageAlt }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="es" href="{{ $spanishUrl }}"><link rel="alternate" hreflang="en" href="{{ $englishUrl }}"><link rel="alternate" hreflang="x-default" href="{{ $spanishUrl }}"><link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml"><meta name="theme-color" content="#faf8f4">
    <script type="application/ld+json">@json($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
    <title>@yield('title', 'Alecz · Remote Laravel & Flutter Product Developer')</title>
    @vite(['resources/css/app.css','resources/css/projects.css','resources/css/services.css','resources/css/chatbot.css','resources/css/case-media.css','resources/css/localization.css','resources/css/microinteractions.css','resources/css/mockups.css','resources/css/kolt.css','resources/js/app.js','resources/js/services.js','resources/js/contact-handoff.js','resources/js/microinteractions.js','resources/js/kolt.js'])
</head>
<body>
<a class="skip-link" href="#contenido">{{ __('ui.nav.skip') }}</a>
<div class="site-shell"><header class="site-header" data-site-header><div class="nav-pill"><a class="brand" href="{{ $homeUrl }}" aria-label="{{ __('ui.nav.home') }}">alecz</a><nav class="site-nav" id="primary-navigation" aria-label="{{ __('ui.nav.label') }}" data-nav><a href="{{ $sectionHref('proyectos') }}">{{ __('ui.nav.projects') }}</a><a href="{{ $sectionHref('servicios') }}">{{ __('ui.nav.services') }}</a><a href="{{ $sectionHref('sobre-mi') }}">{{ __('ui.nav.about') }}</a><a href="{{ $sectionHref('contacto') }}">{{ __('ui.nav.contact') }}</a><a class="nav-quote-mobile" href="{{ $quoteUrl }}" data-quote-link>{{ __('ui.nav.quote') }}</a></nav><div class="header-actions"><div class="locale-switch" role="group" aria-label="{{ __('ui.nav.language_label') }}" data-active="{{ $isEnglish ? 'en' : 'es' }}"><span class="locale-thumb" aria-hidden="true"></span><a href="{{ $spanishUrl }}" hreflang="es" data-locale="es" @if (!$isEnglish) aria-current="true" @endif>ES</a><a href="{{ $englishUrl }}" hreflang="en" data-locale="en" @if ($isEnglish) aria-current="true" @endif>EN</a></div><a class="nav-quote" href="{{ $quoteUrl }}" data-quote-link>{{ __('ui.nav.quote') }}</a><button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="{{ __('ui.nav.menu') }}" data-nav-toggle><span class="nav-toggle-label">{{ __('ui.nav.menu') }}</span><span class="nav-toggle-dots" aria-hidden="true"><i></i><i></i></span></button></div></div></header><main id="contenido">@yield('content')</main></div>
@php($whatsapp = config('profile.contact.whatsapp')) @php($email = config('profile.contact.email')) @php($portfolioConfig = $isEnglish ? config('portfolio_en') : config('portfolio')) @php($projectRoute = $isEnglish ? 'en.projects.show' : 'projects.show') @php($chatProjects = collect($portfolioConfig['projects'] ?? [])->map(fn ($project) => ['name'=>$project['name'],'slug'=>$project['slug'],'type'=>$project['type'],'summary'=>$project['summary'],'stack'=>$project['stack'],'signal'=>$project['signal'],'capabilities'=>$project['capabilities'] ?? [],'url'=>route($projectRoute, $project['slug'])])->values())
<script type="application/json" data-chat-knowledge>@json($chatProjects)</script><script type="application/json" data-chat-copy>@json(__('ui.chat'))</script>
<aside class="portfolio-chat" data-chat data-chat-endpoint="{{ route($isEnglish ? 'en.chat' : 'chat') }}" data-services-url="{{ $homeUrl.'#servicios' }}" data-services-label="{{ $isEnglish ? 'Explore services' : 'Explorar servicios' }}" data-whatsapp="{{ $whatsapp ? preg_replace('/\D+/', '', $whatsapp) : '' }}" data-email="{{ $email ?? '' }}"><button class="chat-launcher" type="button" aria-expanded="false" aria-controls="portfolio-chat-panel" data-chat-toggle><span class="status-dot" aria-hidden="true"></span><span>{{ __('ui.chat.launcher') }}</span></button><section class="chat-panel" id="portfolio-chat-panel" aria-label="{{ __('ui.chat.panel_label') }}" aria-hidden="true" data-chat-panel><header class="chat-header"><div><span class="status-dot" aria-hidden="true"></span><strong>{{ __('ui.chat.title') }}</strong></div><button type="button" aria-label="{{ __('ui.chat.close') }}" data-chat-close>×</button></header><div class="chat-messages" aria-live="polite" aria-atomic="false" data-chat-messages><div class="chat-message is-bot">{{ __('ui.chat.welcome') }}</div></div><div class="chat-options" id="portfolio-chat-options" data-chat-options>@foreach (__('ui.chat.topics') as $topic => $label)<button type="button" data-chat-topic="{{ $topic }}">{{ $label }}</button>@endforeach</div><div class="chat-options-toolbar"><button class="chat-options-toggle" type="button" aria-expanded="false" aria-controls="portfolio-chat-options" data-chat-options-toggle hidden>{{ __('ui.chat.options') }}</button></div><form class="chat-form" data-chat-form><label class="sr-only" for="portfolio-chat-input">{{ __('ui.chat.input_label') }}</label><input id="portfolio-chat-input" type="text" autocomplete="off" maxlength="500" placeholder="{{ __('ui.chat.placeholder') }}" data-chat-input><button type="submit" data-chat-submit>{{ __('ui.chat.send') }}</button></form><p class="chat-privacy">{{ __('ui.chat.privacy') }}</p></section></aside>
</body></html>