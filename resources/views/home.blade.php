@extends('layouts.app')

@section('title', __('ui.meta.home_title'))
@section('meta_description', __('ui.meta.home_description'))
@section('og_title', __('ui.meta.home_title'))
@section('og_description', __('ui.meta.home_og'))

@section('content')
@php($portfolioConfig = app()->getLocale() === 'en' ? config('portfolio_en') : config('portfolio'))
@php($projects = collect($portfolioConfig['projects'] ?? []))
@php($selectedSlugs = ['citas-crit', 'doctotal', 'baseball-app', 'acadcontrol'])
@php($selectedProjects = collect($selectedSlugs)->map(fn ($slug) => $projects->firstWhere('slug', $slug))->filter())
@php($otherProjects = $projects->reject(fn ($project) => in_array($project['slug'], $selectedSlugs, true)))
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
@php($quoteUrl = app()->getLocale() === 'en' ? route('en.quote') : route('quote'))
@php($showcaseSlugs = ['citas-crit', 'doctotal', 'baseball-app', 'digital-persona-schoolbio', 'acadcontrol', 'urpe-gestion-clinica', 'thomas-williams', 'valvit-jewelry'])
@php($showcaseProjects = collect($showcaseSlugs)->map(fn ($slug) => $projects->firstWhere('slug', $slug))->filter())
@php($captureProjects = ['doctotal' => 'media/projects/doctotal/home.jpg', 'urpe-gestion-clinica' => 'media/projects/urpe/home.jpg', 'digital-persona-schoolbio' => 'media/projects/schoolbio/dashboard.jpg', 'thomas-williams' => 'media/projects/thomas-williams/home.jpg', 'valvit-jewelry' => 'media/projects/valvit-jewelry/home.jpg'])

<section class="hero" aria-labelledby="hero-title">
    <div class="hero-copy">
        <p class="hero-kicker intro-item" style="--intro-delay:.55s"><span class="status-dot" aria-hidden="true"></span>{{ $home['hero']['kicker'] }}</p>
        <h1 id="hero-title" class="intro-item" style="--intro-delay:.65s">{{ $home['hero']['title_lead'] }} <span class="accent">{{ $home['hero']['title_accent'] }}</span><span class="sr-only"> — {{ $home['hero']['role'] }}</span></h1>
        <p class="hero-support intro-item" style="--intro-delay:.78s">{{ $home['hero']['support'] }}</p>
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
    <h2 id="projects-title" class="section-label" data-reveal>{{ $home['projects']['title'] }}</h2>
    <div class="showcase" data-showcase data-reveal>
        <div class="showcase-tabs" role="tablist" aria-label="{{ __('ui.showcase.tabs_label') }}">
            @foreach ($showcaseProjects as $index => $project)
                <button type="button" role="tab" id="showcase-tab-{{ $project['slug'] }}"
                        aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                        aria-controls="{{ $project['slug'] }}"
                        tabindex="{{ $index === 0 ? '0' : '-1' }}"
                        data-showcase-tab="{{ $project['slug'] }}">{{ $project['name'] }}</button>
            @endforeach
        </div>
        @foreach ($showcaseProjects as $index => $project)
            <article class="showcase-panel{{ $index === 0 ? ' is-entering' : '' }}" role="tabpanel" id="{{ $project['slug'] }}"
                     aria-labelledby="showcase-tab-{{ $project['slug'] }}"
                     data-showcase-panel="{{ $project['slug'] }}" @if ($index !== 0) hidden @endif>
                <div class="showcase-frame">
                    @if (isset($captureProjects[$project['slug']]))
                        <img src="{{ asset($captureProjects[$project['slug']]) }}" width="1100" height="688"
                             alt="{{ $project['name'] }} — {{ __('ui.showcase.real_capture') }}"
                             loading="lazy" decoding="async">
                    @elseif ($project['slug'] === 'baseball-app')
                        <div class="showcase-phone">
                            <img src="{{ asset('media/projects/baseball-app/en-vivo.jpg') }}" width="560" height="841"
                                 alt="{{ $project['name'] }} — {{ __('ui.showcase.real_screen') }}"
                                 loading="lazy" decoding="async">
                        </div>
                    @else
                        @include('partials.project-preview', ['project' => $project])
                    @endif
                </div>
                <div class="showcase-copy">
                    <p class="showcase-category">{{ $project['type'] }} · {{ $project['home_tag'] ?? implode(' · ', array_slice($project['stack'], 0, 2)) }}</p>
                    <h3>{{ $project['name'] }}</h3>
                    <p class="showcase-summary">{{ $project['summary'] }}</p>
                    <p class="showcase-caption">{{ $project['slug'] === 'digital-persona-schoolbio' ? __('ui.showcase.real_example') : (isset($captureProjects[$project['slug']]) ? __('ui.showcase.real_capture') : ($project['slug'] === 'baseball-app' ? __('ui.showcase.real_screen') : ($project['slug'] === 'acadcontrol' ? __('ui.showcase.recreated') : __('ui.showcase.illustrated')))) }}</p>
                    <div class="showcase-actions">
                        <a class="button button-primary button-arrow" href="{{ route($projectRoute, $project['slug']) }}">{{ $home['projects']['case_study'] }}</a>
                        <a class="button button-secondary" href="{{ $quoteUrl }}" data-quote-link>{{ __('ui.showcase.want_similar') }}</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
    <h3 class="also-built-title" data-reveal>{{ $home['projects']['more'] }}</h3>
    <div class="also-built-grid">
        @foreach ($otherProjects as $project)
            <a class="also-card" href="{{ route($projectRoute, $project['slug']) }}" data-reveal aria-label="{{ $project['name'] }} — {{ $home['projects']['case_study'] }}">
                @include('partials.project-preview', ['project' => $project])
                <span class="also-card-name">{{ $project['name'] }}</span>
                <span class="also-card-summary">{{ $project['summary'] }}</span>
                <span class="project-card-cta" aria-hidden="true">{{ $home['projects']['case_study'] }} <span class="cta-arrow">→</span></span>
            </a>
        @endforeach
        @foreach ($alsoBuilt as $project)
            <article class="also-card" data-reveal>
                @include('partials.project-preview', ['project' => $project])
                <span class="also-card-name">{{ $project['name'] }}</span>
                <span class="also-card-summary">{{ $project['summary'] }}</span>
            </article>
        @endforeach
    </div>
</section>

<section id="servicios" class="section services-section" aria-labelledby="services-title">
    <h2 id="services-title" class="section-label" data-reveal>{{ $services['title'] }}</h2>
    <div class="services-grid">
        @foreach ($services['cards'] as $service)
            <article class="service-card" data-reveal>
                <h3>{{ $service['title'] }}</h3>
                <p>{{ $service['text'] }}</p>
                <p class="service-proof">
                    <span>{{ $services['proof'] }}</span>
                    @foreach ($service['projects'] as $slug)
                        @if ($projectsBySlug->has($slug))
                            <a href="{{ route($projectRoute, $slug) }}">{{ $projectsBySlug[$slug]['name'] }}</a>
                        @endif
                    @endforeach
                </p>
            </article>
        @endforeach
    </div>
</section>

<section id="sobre-mi" class="section about-section" aria-labelledby="about-title" data-reveal>
    <h2 id="about-title" class="section-label">{{ $home['about']['title'] }}</h2>
    <p class="about-lead">{{ $professional['intro'] }}</p>
    <p class="about-copy">{{ $home['about']['p1'] }}</p>
    <p class="about-evidence"><span>{{ $professional['evidence_title'] }}:</span> {{ implode(' · ', $professional['evidence']) }}</p>
    @if ($cvAvailable)
        <p><a class="text-link" href="{{ asset($cvPath) }}" download>{{ $professional['cv'] }} <span aria-hidden="true">↓</span></a></p>
    @endif
</section>

<section id="contacto" class="section contact-section" aria-labelledby="contact-title" data-reveal>
    <h2 id="contact-title" class="section-label">{{ $home['contact']['title'] }}</h2>
    <p class="contact-intro">{{ $home['contact']['text'] }}</p>
    <div class="contact-paths">
        <article class="contact-path">
            <h3>{{ $home['contact']['hire_title'] }}</h3>
            <p>{{ $home['contact']['hire_text'] }}</p>
            <div class="contact-path-actions">
                @if ($email)<a class="button button-primary" href="mailto:{{ $email }}">{{ $home['contact']['email'] }}</a>@endif
                @if ($whatsapp)<a class="button button-secondary" href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsapp) }}" rel="noopener noreferrer" target="_blank">{{ $home['contact']['whatsapp'] }}</a>@endif
                <button class="button button-secondary" type="button" data-chat-open>{{ $home['contact']['assistant'] }}</button>
            </div>
        </article>
        <article class="contact-path">
            <h3>{{ $home['contact']['project_title'] }}</h3>
            <p>{{ $home['contact']['project_text'] }}</p>
            <div class="contact-path-actions">
                <a class="button button-primary button-arrow" href="{{ $quoteUrl }}" data-quote-link>{{ $home['hero']['project'] }}</a>
                @if ($whatsapp)<a class="button button-secondary" href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsapp) }}" rel="noopener noreferrer" target="_blank">{{ $home['contact']['whatsapp'] }}</a>@endif
                @if ($email)<a class="button button-secondary" href="mailto:{{ $email }}">{{ $home['contact']['email'] }}</a>@endif
                <button class="button button-secondary" type="button" data-chat-open>{{ $home['contact']['assistant'] }}</button>
            </div>
        </article>
    </div>
    @unless ($whatsapp || $email)<p><small>{{ $home['contact']['pending'] }}</small></p>@endunless
</section>

<footer class="site-footer">
    <p class="footer-stack"><strong>Laravel · Flutter · C#/.NET · MySQL</strong></p>
    @if ($email)
        <p class="footer-email"><a href="mailto:{{ $email }}">{{ $email }}</a><button class="copy-email" type="button" data-copy-email="{{ $email }}" data-copied-label="{{ $home['contact']['copied'] }} ✓" aria-label="{{ $home['contact']['copy_email_label'] }}" aria-live="polite">{{ $home['contact']['copy_email'] }}</button></p>
    @else
        <p>Alejandro Fedle Rueda Jiménez</p>
    @endif
</footer>
@endsection
