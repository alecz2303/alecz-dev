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

<section class="hero" aria-labelledby="hero-title">
    <div class="hero-copy">
        <p class="hero-kicker" data-reveal><span class="status-dot" aria-hidden="true"></span>{{ $home['hero']['kicker'] }}</p>
        <h1 id="hero-title" data-reveal>{{ $home['hero']['title_lead'] }} <span class="accent">{{ $home['hero']['title_accent'] }}</span><span class="sr-only"> — {{ $home['hero']['role'] }}</span></h1>
        <p class="hero-support" data-reveal>{{ $home['hero']['support'] }}</p>
        <div class="hero-actions" data-reveal>
            <a class="button button-primary button-arrow" href="#contacto">{{ $home['hero']['hire'] }}</a>
            <a class="button button-secondary" href="#contacto">{{ $home['hero']['project'] }}</a>
        </div>
    </div>
    <div class="hero-visual" aria-hidden="true" data-reveal>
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
    <div class="project-grid">
        @foreach ($selectedProjects as $project)
            <a class="project-card" id="{{ $project['slug'] }}" href="{{ route($projectRoute, $project['slug']) }}" data-reveal aria-label="{{ $project['name'] }} — {{ $home['projects']['case_study'] }}">
                @include('partials.project-preview', ['project' => $project])
                <span class="project-card-copy">
                    <span class="project-card-head">
                        <span class="project-row-name">{{ $project['name'] }}</span>
                        <span class="project-tag">{{ $project['home_tag'] ?? implode(' · ', array_slice($project['stack'], 0, 2)) }}</span>
                    </span>
                    <span class="project-row-summary">{{ $project['summary'] }}</span>
                    <span class="project-card-cta" aria-hidden="true">{{ $home['projects']['case_study'] }} <span class="cta-arrow">→</span></span>
                </span>
            </a>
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
                @if ($whatsapp)<a class="button button-primary" href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsapp) }}" rel="noopener noreferrer" target="_blank">{{ $home['contact']['whatsapp'] }}</a>@endif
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
