@extends('layouts.app')

@section('title', __('ui.meta.home_title'))
@section('meta_description', __('ui.meta.home_description'))
@section('og_title', __('ui.meta.home_title'))
@section('og_description', __('ui.meta.home_og'))

@section('content')
@php($portfolioConfig = app()->getLocale() === 'en' ? config('portfolio_en') : config('portfolio'))
@php($projects = collect($portfolioConfig['projects'] ?? []))
@php($alsoBuilt = $portfolioConfig['other_projects'] ?? [])
@php($services = app()->getLocale() === 'en' ? config('services_en') : config('services'))
@php($projectsBySlug = $projects->keyBy('slug'))
@php($professional = config('professional_profile.'.app()->getLocale(), config('professional_profile.es')))
@php($cvPath = trim((string) config('profile.cv.path', ''), '/'))
@php($cvAvailable = $cvPath !== '' && is_file(public_path($cvPath)))
@php($whatsapp = config('profile.contact.whatsapp'))
@php($email = config('profile.contact.email'))
@php($home = __('ui.home'))
@php($projectRoute = app()->getLocale() === 'en' ? 'en.projects.show' : 'projects.show')
@php($quoteUrl = app()->getLocale() === 'en' ? route('en.quote', [], false) : route('quote', [], false))
@php($robotsSlug = app()->getLocale() === 'en' ? 'whatsapp-robots' : 'robots-whatsapp')
@php($indexSlugs = ['citas-crit', 'doctotal', 'baseball-app', 'digital-persona-schoolbio', 'acadcontrol', 'urpe-gestion-clinica', 'thomas-williams', 'valvit-jewelry', 'partyx', $robotsSlug])
@php($allProjects = $projects->concat(collect($alsoBuilt)))
@php($indexProjects = collect($indexSlugs)->map(fn ($slug) => $allProjects->firstWhere('slug', $slug))->filter())
@php($indexMeta = __('ui.index.items'))
@php($indexCategories = ['citas-crit' => 'health', 'doctotal' => 'health', 'baseball-app' => 'apps', 'digital-persona-schoolbio' => 'education', 'acadcontrol' => 'education', 'urpe-gestion-clinica' => 'health', 'thomas-williams' => 'web', 'valvit-jewelry' => 'web', 'partyx' => 'apps', 'robots-whatsapp' => 'business', 'whatsapp-robots' => 'business'])
@php($captureProjects = ['doctotal' => 'media/projects/doctotal/home.jpg', 'urpe-gestion-clinica' => 'media/projects/urpe/home.jpg', 'digital-persona-schoolbio' => 'media/projects/schoolbio/dashboard.jpg', 'thomas-williams' => 'media/projects/thomas-williams/home.jpg', 'valvit-jewelry' => 'media/projects/valvit-jewelry/home.jpg'])

<section class="hero" aria-labelledby="hero-title">
    <div class="hero-copy">
        <p class="hero-kicker intro-item" style="--intro-delay:.55s"><span class="status-dot" aria-hidden="true"></span>{{ $home['hero']['kicker'] }}</p>
        <h1 id="hero-title" class="intro-item" style="--intro-delay:.65s">{{ $home['hero']['title_lead'] }} <span class="accent">{{ $home['hero']['title_accent'] }}</span><span class="sr-only"> — {{ $home['hero']['role'] }}</span></h1>
        <p class="hero-support intro-item" style="--intro-delay:.78s">{{ $home['hero']['support'] }}</p>
        <p class="hero-tech intro-item" style="--intro-delay:.84s">{{ $home['hero']['tech'] }}</p>
        <div class="hero-actions intro-item" style="--intro-delay:.9s">
            <a class="button button-primary button-arrow" href="#contacto">{{ $home['hero']['hire'] }}</a>
            <a class="button button-secondary" href="{{ $quoteUrl }}" data-quote-link>{{ $home['hero']['project'] }}</a>
        </div>
    </div>
    <div class="hero-visual intro-visual" aria-hidden="true">
        <div class="hero-card hero-card-back">
            @include('partials.project-preview', ['project' => $projectsBySlug['doctotal'], 'eager' => true])
        </div>
        <div class="hero-card hero-card-front">
            @include('partials.project-preview', ['project' => $projectsBySlug['citas-crit'], 'eager' => true])
        </div>
        <div class="hero-card hero-card-side">
            @include('partials.project-preview', ['project' => $projectsBySlug['baseball-app'], 'eager' => true])
        </div>
    </div>
</section>

<section id="proyectos" class="section projects-section" aria-labelledby="projects-title">
    <div class="chapter-head" data-reveal>
        <p class="chapter-kicker"><span>01</span>{{ $home['projects']['title'] }}</p>
        <h2 id="projects-title" class="chapter-heading">{{ __('ui.index.heading') }}</h2>
        <p class="chapter-intro">{{ __('ui.index.intro') }}</p>
    </div>
    <div class="project-filters" role="group" aria-label="{{ __('ui.filters.label') }}" data-reveal>
        @foreach (['all', 'health', 'education', 'web', 'apps', 'business'] as $filter)
            <button type="button" class="project-filter{{ $filter === 'all' ? ' is-active' : '' }}"
                    data-index-filter="{{ $filter }}" aria-pressed="{{ $filter === 'all' ? 'true' : 'false' }}">{{ __('ui.filters.'.$filter) }}</button>
        @endforeach
    </div>
    <div class="project-index" data-project-index>
        <ol class="project-index-list" aria-label="{{ __('ui.index.list_label') }}" data-reveal>
            @foreach ($indexProjects as $index => $project)
                @php($meta = $indexMeta[$project['slug']])
                @php($caseUrl = $project['slug'] === 'partyx' ? $quoteUrl : route($projectRoute, $project['slug'], false))
                <li class="project-index-row{{ $index === 0 ? ' is-active' : '' }}" data-index-row="{{ $project['slug'] }}" data-category="{{ $indexCategories[$project['slug']] }}">
                    <button type="button" class="project-index-button" data-index-button="{{ $project['slug'] }}"
                            aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                            aria-controls="preview-{{ $project['slug'] }}">
                        <span class="project-index-num" aria-hidden="true">{{ sprintf('%02d', $index + 1) }}</span>
                        <span class="project-index-main">
                            <span class="project-index-name">{{ $meta['name'] }}</span>
                            <span class="project-index-desc">{{ $meta['desc'] }}</span>
                        </span>
                    </button>
                    <span class="project-index-meta">
                        <span>{{ $meta['sector'] }}</span>
                        <span class="project-index-stack">{{ $meta['stack'] }}</span>
                    </span>
                    <a class="project-index-case" href="{{ $caseUrl }}" @if ($project['slug'] === 'partyx') data-quote-link @endif
                       aria-label="{{ $project['slug'] === 'partyx' ? __('ui.index.want_similar') : $home['projects']['case_study'] }} — {{ $meta['name'] }}">
                        <span aria-hidden="true">↗</span>
                    </a>
                </li>
            @endforeach
        </ol>
        <aside class="project-index-preview" aria-label="{{ __('ui.index.preview_label') }}" data-reveal>
            @foreach ($indexProjects as $index => $project)
                @php($meta = $indexMeta[$project['slug']])
                <article class="project-index-panel" id="preview-{{ $project['slug'] }}"
                         data-index-panel="{{ $project['slug'] }}" @if ($index !== 0) hidden @endif>
                    <div class="project-index-frame">
                        @if (isset($captureProjects[$project['slug']]))
                            <img src="{{ '/'.ltrim($captureProjects[$project['slug']], '/') }}" width="1100" height="688"
                                 alt="{{ $meta['name'] }} — {{ $project['slug'] === 'digital-persona-schoolbio' ? __('ui.index.real_example') : __('ui.index.real_capture') }}"
                                 loading="lazy" decoding="async">
                        @elseif ($project['slug'] === 'baseball-app')
                            <div class="project-index-phone">
                                <img src="/media/projects/baseball-app/en-vivo.jpg" width="560" height="841"
                                     alt="{{ $meta['name'] }} — {{ __('ui.index.real_screen') }}"
                                     loading="lazy" decoding="async">
                            </div>
                        @else
                            @include('partials.project-preview', ['project' => $project])
                        @endif
                    </div>
                    <div class="project-index-copy">
                        <p class="project-index-category">{{ $meta['sector'] }} · {{ $meta['stack'] }}</p>
                        <h3>{{ $meta['name'] }}</h3>
                        <p class="project-index-summary">{{ $project['summary'] }}</p>
                        <p class="project-index-caption">{{ $project['slug'] === 'digital-persona-schoolbio' ? __('ui.index.real_example') : (isset($captureProjects[$project['slug']]) ? __('ui.index.real_capture') : ($project['slug'] === 'baseball-app' ? __('ui.index.real_screen') : ($project['slug'] === 'acadcontrol' ? __('ui.index.recreated') : __('ui.index.illustrated')))) }}</p>
                        <div class="project-index-actions">
                            @if ($project['slug'] !== 'partyx')
                                <a class="button button-primary button-arrow" href="{{ route($projectRoute, $project['slug'], false) }}">{{ $home['projects']['case_study'] }}</a>
                            @endif
                            <a class="button {{ $project['slug'] === 'partyx' ? 'button-primary button-arrow' : 'button-secondary' }}" href="{{ $quoteUrl }}" data-quote-link>{{ __('ui.index.want_similar') }}</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </aside>
    </div>
</section>

<section id="servicios" class="section chapter" aria-labelledby="services-title">
    <div class="chapter-head" data-reveal>
        <p class="chapter-kicker"><span>02</span>{{ $services['title'] }}</p>
        <h2 id="services-title" class="chapter-heading">{{ __('ui.chapters.services_heading') }}</h2>
        <p class="chapter-intro">{{ __('ui.chapters.services_intro') }}</p>
    </div>
    <ol class="service-index" data-reveal>
        @foreach ($services['cards'] as $index => $service)
            <li class="service-row">
                <span class="project-index-num" aria-hidden="true">{{ sprintf('%02d', $index + 1) }}</span>
                <span class="service-main">
                    <a class="service-name" href="{{ $quoteUrl }}?type={{ $service['quote_type'] }}" data-quote-link>{{ $service['title'] }}</a>
                    <span class="project-index-desc">{{ $service['text'] }}</span>
                    <span class="service-proof">
                        <span>{{ $services['proof'] }}</span>
                        @foreach ($service['projects'] as $slug)
                            @if ($projectsBySlug->has($slug))
                                <a href="{{ route($projectRoute, $slug, false) }}">{{ $projectsBySlug[$slug]['name'] }}</a>
                            @endif
                        @endforeach
                    </span>
                </span>
                <span class="project-index-meta"><span>{{ $service['meta'] }}</span></span>
                <a class="project-index-case" href="{{ $quoteUrl }}?type={{ $service['quote_type'] }}" data-quote-link
                   aria-label="{{ $home['hero']['project'] }} — {{ $service['title'] }}">
                    <span aria-hidden="true">↗</span>
                </a>
            </li>
        @endforeach
    </ol>
    <div class="process" data-reveal>
        <h3 class="process-title">{{ __('ui.chapters.process_title') }}</h3>
        <ol class="process-steps">
            @foreach (__('ui.chapters.process_steps') as $index => $step)
                <li class="process-step">
                    <span class="project-index-num" aria-hidden="true">{{ sprintf('%02d', $index + 1) }}</span>
                    <span><strong>{{ $step['title'] }}</strong><span class="project-index-desc">{{ $step['text'] }}</span></span>
                </li>
            @endforeach
        </ol>
    </div>
</section>

<section id="sobre-mi" class="section chapter" aria-labelledby="about-title">
    <div class="chapter-head" data-reveal>
        <p class="chapter-kicker"><span>03</span>{{ $home['about']['title'] }}</p>
        <h2 id="about-title" class="chapter-heading">{{ __('ui.chapters.about_heading') }}</h2>
    </div>
    <div class="about-spread" data-reveal>
        <div class="about-monogram" aria-hidden="true">
            <span class="about-monogram-window">
                <span class="about-window-bar"><i></i><i></i><i></i></span>
                <span class="about-window-body">
                    <span class="about-window-side"><i></i><i></i><i></i><i></i></span>
                    <span class="about-window-main">
                        <span class="about-window-cards"><i></i><i></i><i></i></span>
                        <span class="about-window-chart"><i></i></span>
                        <span class="about-window-code"><i></i><i></i><i></i><i></i></span>
                    </span>
                </span>
            </span>
            <span class="about-monogram-letter wax-seal">a</span>
            <span class="about-monogram-name">Alejandro Rueda</span>
            <span class="about-monogram-place">{{ __('ui.chapters.about_place') }}</span>
            <span class="about-acrostic">@foreach (__('ui.brand.acrostic') as $line)<span><b>{{ mb_substr($line, 0, 1) }}</b>{{ mb_substr($line, 1) }}</span>@endforeach</span>
        </div>
        <div class="about-copy-block">
            <p class="about-lead">{{ $professional['title'] }}</p>
            <p class="about-copy">{{ $professional['intro'] }}</p>
            <p class="about-copy">{{ $home['about']['p1'] }}</p>
            <p class="about-stack">Laravel · Flutter · C#/.NET · MySQL</p>
            <p class="about-evidence"><span>{{ $professional['evidence_title'] }}:</span> {{ implode(' · ', $professional['evidence']) }}</p>
            @if ($cvAvailable)
                <p><a class="text-link" href="{{ '/'.ltrim($cvPath, '/') }}" download>{{ $professional['cv'] }} <span aria-hidden="true">↓</span></a></p>
            @endif
        </div>
    </div>
</section>

<section id="contacto" class="section chapter" aria-labelledby="contact-title">
    <div class="chapter-head" data-reveal>
        <p class="chapter-kicker"><span>04</span>{{ $home['contact']['title'] }}</p>
        <h2 id="contact-title" class="chapter-heading">{{ __('ui.chapters.contact_heading') }}</h2>
        <p class="chapter-intro">{{ __('ui.chapters.contact_intro') }}</p>
    </div>
    <div class="contact-sheet" data-reveal>
        <p class="contact-availability"><span class="status-dot" aria-hidden="true"></span>{{ $home['hero']['kicker'] }}</p>
        <div class="contact-paths">
            <article class="contact-path">
                <h3>{{ $home['contact']['hire_title'] }}</h3>
                <p>{{ $home['contact']['hire_text'] }}</p>
                <div class="contact-path-actions">
                    @if ($email)<a class="button button-primary" href="mailto:{{ $email }}">{{ $home['contact']['email'] }}</a>@endif
                    <a class="button button-secondary" href="{{ config('seo.same_as.0') }}" rel="noopener noreferrer" target="_blank">{{ __('ui.chapters.linkedin') }}</a>
                    @if ($whatsapp)<a class="button button-secondary" href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsapp) }}?text={{ urlencode(__('ui.mobile.whatsapp_text')) }}" rel="noopener noreferrer" target="_blank">{{ $home['contact']['whatsapp'] }}</a>@endif
                </div>
            </article>
            <article class="contact-path">
                <h3>{{ $home['contact']['project_title'] }}</h3>
                <p>{{ $home['contact']['project_text'] }}</p>
                <div class="contact-path-actions">
                    <a class="button button-primary button-arrow" href="{{ $quoteUrl }}" data-quote-link>{{ $home['hero']['project'] }}</a>
                    @if ($whatsapp)<a class="button button-secondary" href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsapp) }}?text={{ urlencode(__('ui.mobile.whatsapp_text')) }}" rel="noopener noreferrer" target="_blank">{{ $home['contact']['whatsapp'] }}</a>@endif
                </div>
            </article>
        </div>
        <div class="contact-save">
            <span class="contact-save-seal wax-seal" aria-hidden="true">a</span>
            <div class="contact-save-card">
                <img class="contact-qr" src="{{ app()->getLocale() === 'en' ? route('en.contact.qr', [], false) : route('contact.qr', [], false) }}" width="112" height="112"
                     alt="{{ __('ui.chapters.scan_qr') }}" loading="lazy" decoding="async">
                <div class="contact-save-actions">
                    <p>{{ __('ui.chapters.scan_qr') }}</p>
                    <a class="button button-secondary" href="{{ app()->getLocale() === 'en' ? route('en.contact.vcf', [], false) : route('contact.vcf', [], false) }}" download="alejandro-rueda.vcf">{{ __('ui.chapters.save_contact') }} ↓</a>
                    @if ($whatsapp)<p class="contact-tel"><a href="tel:+{{ preg_replace('/\D+/', '', $whatsapp) }}">{{ config('profile.contact.whatsapp_display') }}</a></p>@endif
                    @if ($email)
                        <p class="footer-email contact-email"><a href="mailto:{{ $email }}">{{ $email }}</a><button class="copy-email" type="button" data-copy-email="{{ $email }}" data-copied-label="{{ $home['contact']['copied'] }} ✓" aria-label="{{ $home['contact']['copy_email_label'] }}" aria-live="polite">{{ $home['contact']['copy_email'] }}</button></p>
                    @else
                        <p class="contact-pending"><small>{{ $home['contact']['pending'] }}</small></p>
                    @endif
                </div>
            </div>
            <div class="contact-channels">
                <p class="contact-channels-title">{{ __('ui.chapters.channels_title') }}</p>
                <p class="contact-channels-availability"><span class="status-dot" aria-hidden="true"></span>{{ $home['hero']['kicker'] }} · {{ __('ui.chapters.about_place') }}</p>
                <nav class="contact-channel-list" aria-label="{{ __('ui.chapters.channels_title') }}">
                    @if ($whatsapp)<a class="contact-channel" href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsapp) }}?text={{ urlencode(__('ui.mobile.whatsapp_text')) }}" rel="noopener noreferrer" target="_blank"><span><strong>{{ __('ui.chapters.channel_whatsapp') }}</strong><small>{{ __('ui.chapters.channel_whatsapp_text') }}</small></span><span aria-hidden="true">→</span></a>@endif
                    @if ($email)<a class="contact-channel" href="mailto:{{ $email }}"><span><strong>{{ __('ui.chapters.channel_email') }}</strong><small>{{ __('ui.chapters.channel_email_text') }}</small></span><span aria-hidden="true">→</span></a>@endif
                    <a class="contact-channel" href="{{ config('seo.same_as.0') }}" rel="noopener noreferrer" target="_blank"><span><strong>{{ __('ui.chapters.channel_linkedin') }}</strong><small>{{ __('ui.chapters.channel_linkedin_text') }}</small></span><span aria-hidden="true">→</span></a>
                </nav>
                <p class="contact-channels-acrostic" aria-hidden="true">@foreach (__('ui.brand.acrostic') as $line)<span><b>{{ mb_substr($line, 0, 1) }}</b>{{ mb_substr($line, 1) }}</span>@endforeach</p>
            </div>
        </div>
        <div class="faq">
            <h3 class="process-title">{{ __('ui.chapters.faq_title') }}</h3>
            <div class="faq-list">
                @foreach (__('ui.chapters.faq') as $item)
                    <details class="faq-item">
                        <summary>{{ $item['q'] }}<span aria-hidden="true">+</span></summary>
                        <p>{{ $item['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</section>
@php($faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect(__('ui.chapters.faq'))->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()])
<script type="application/ld+json">@json($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>

<footer class="site-footer">
    <div class="footer-brand">
        <span class="footer-seal wax-seal" aria-hidden="true">a</span>
        <div class="footer-brand-text">
        <p class="footer-acrostic">@foreach (__('ui.brand.acrostic') as $line)<span><b>{{ mb_substr($line, 0, 1) }}</b>{{ mb_substr($line, 1) }}</span>@endforeach</p>
        <p>Alejandro Fedle Rueda Jiménez</p>
        </div>
    </div>
    <p class="footer-stack"><strong>Laravel · Flutter · C#/.NET · MySQL</strong></p>
    <p><a href="{{ config('seo.same_as.0') }}" rel="noopener noreferrer" target="_blank">{{ __('ui.chapters.linkedin') }}</a></p>
</footer>
@endsection
