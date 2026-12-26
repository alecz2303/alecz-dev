@extends('layouts.app')

@section('title', $project['name'].' · Case Study · Alecz')
@section('meta_description', $project['summary'])
@section('og_title', $project['name'].' · Case Study · Alecz')
@section('og_description', $project['summary'])

@section('content')
@php($configuredMedia = config('project_media.'.$project['slug'].'.'.app()->getLocale()))
@php($media = collect($configuredMedia ?? ($project['media'] ?? [])))
@php($heroMedia = $media->firstWhere('role', 'hero'))
@php($galleryMedia = $media->reject(fn ($item) => $heroMedia && ($item['src'] ?? null) === ($heroMedia['src'] ?? null))->values())
@php($case = __('ui.case'))
@php($projectRoute = app()->getLocale() === 'en' ? 'en.projects.show' : 'projects.show')
@php($homeRoute = app()->getLocale() === 'en' ? 'en.home' : 'home')
@php($isEnglish = app()->getLocale() === 'en')
@php($quoteUrl = $isEnglish ? route('en.quote', [], false) : route('quote', [], false))

<article class="case-study">
    <header class="case-hero" data-reveal>
        <a class="case-back" href="{{ route($homeRoute, [], false) }}#proyectos">{{ $case['back'] }}</a>
        <div class="case-meta"><span>{{ $project['type'] }}</span><span>{{ $project['status'] }}</span></div>
        <h1>{{ $project['name'] }}</h1><p class="case-lead">{{ $project['summary'] }}</p><div class="case-signal">{{ $project['signal'] }}</div>
    </header>

    <section class="case-showcase" aria-labelledby="showcase-title" data-reveal>
        <h2 id="showcase-title" class="sr-only">{{ $case['snapshot'] }} · {{ $project['name'] }}</h2>
        <div class="case-showcase-shell">
            @php($realScreenshot = in_array($project['slug'], ['baseball-app', 'thomas-williams', 'valvit-jewelry'], true))
            <figure class="case-visual is-mockup">
                @include('partials.project-preview', ['project' => $project, 'eager' => true, 'detail' => true])
                <figcaption>
                    @if ($project['slug'] === 'digital-persona-schoolbio')
                        {{ $isEnglish ? 'Real SchoolBio dashboard screenshot with example data; school name and account email replaced.' : 'Captura real del panel de SchoolBio con datos de ejemplo; nombre de escuela y correo de la cuenta reemplazados.' }}
                    @elseif ($realScreenshot)
                        {{ $isEnglish ? 'Real product screen shown inside a device frame.' : 'Pantalla real del producto dentro de un marco de dispositivo.' }}
                    @elseif ($project['slug'] === 'acadcontrol')
                        {{ $isEnglish ? 'Recreated illustrated interface with example data; it is not a runtime screenshot.' : 'Interfaz ilustrada recreada con datos de ejemplo; no es una captura de la aplicación en ejecución.' }}
                    @else
                        {{ $isEnglish ? 'Illustrated interface mirroring the real product layout and colours, with generic data; it is not a runtime screenshot.' : 'Interfaz ilustrada que reproduce la estructura y los colores reales del producto, con datos genéricos; no es una captura de la aplicación en ejecución.' }}
                    @endif
                </figcaption>
            </figure>
            <aside class="case-proof" aria-label="{{ $case['proof_label'] }}"><div><p class="case-proof-label">{{ $case['proof'] }}</p><ul class="case-proof-list">@foreach (array_slice($project['capabilities'], 0, 5) as $capability)<li>{{ $capability }}</li>@endforeach</ul></div><p class="case-proof-note">{{ $case['proof_note'] }}</p></aside>
        </div>
        @if ($galleryMedia->isNotEmpty())<div class="case-media-gallery" aria-label="{{ __('ui.case.gallery', ['project'=>$project['name']]) }}">@foreach ($galleryMedia as $item)<figure class="case-media-item"><img src="{{ '/'.ltrim($item['src'], '/') }}" alt="{{ $item['alt'] ?? $project['name'] }}" loading="lazy">@if (!empty($item['caption']))<figcaption>{{ $item['caption'] }}</figcaption>@endif</figure>@endforeach</div>@endif
    </section>

    <section class="case-section case-context" aria-labelledby="context-title" data-reveal><div><h2 id="context-title">{{ $case['context'] }}</h2></div><p>{{ $project['context'] }}</p></section>
    <section class="case-section case-two-column" aria-label="{{ $case['problem_solution'] }}" data-reveal><div><h2>{{ $case['problem'] }}</h2><p>{{ $project['problem'] }}</p></div><div><h2>{{ $case['solution'] }}</h2><p>{{ $project['solution'] }}</p></div></section>
    <section class="case-section" aria-labelledby="capabilities-title" data-reveal><div class="case-heading"><div><h2 id="capabilities-title">{{ $case['capabilities'] }}</h2></div><p>{{ $case['capabilities_intro'] }}</p></div><ol class="case-capabilities">@foreach ($project['capabilities'] as $capability)<li><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><strong>{{ $capability }}</strong></li>@endforeach</ol></section>
    <section class="case-section case-two-column" aria-labelledby="architecture-title" data-reveal><div><h2 id="architecture-title">{{ $case['architecture'] }}</h2><p>{{ $case['architecture_intro'] }}</p></div><ul class="case-architecture">@foreach ($project['architecture'] as $item)<li>{{ $item }}</li>@endforeach</ul></section>
    <section class="case-section" aria-labelledby="stack-case-title" data-reveal><div class="case-heading"><div><h2 id="stack-case-title">{{ $case['stack'] }}</h2></div></div><ul class="case-stack" aria-label="Stack · {{ $project['name'] }}">@foreach ($project['stack'] as $technology)<li>{{ $technology }}</li>@endforeach</ul></section>

    <section class="case-section" aria-label="{{ $isEnglish ? 'Start a project conversation' : 'Iniciar conversación sobre un proyecto' }}" data-reveal>
        <div class="case-heading"><div><h2>{{ $isEnglish ? 'Do you need something similar?' : '¿Necesitas resolver algo parecido?' }}</h2></div><p>{{ $isEnglish ? 'Tell me what you need in the five-step quote form. It connects your idea with relevant experience and prepares a concise summary without asking for sensitive data.' : 'Cuéntame qué necesitas en el cotizador de cinco pasos. Relaciona tu idea con experiencia relevante y prepara un resumen breve para continuar la conversación sin pedir datos sensibles.' }}</p></div>
        <a class="button button-primary" href="{{ $quoteUrl }}" data-quote-link>{{ $isEnglish ? 'Tell me about your project ↗' : 'Cuéntame tu proyecto ↗' }}</a>
        @if (in_array($project['slug'], ['robots-whatsapp', 'whatsapp-robots'], true) && config('profile.contact.whatsapp'))
            <a class="button button-secondary" href="https://wa.me/{{ preg_replace('/\D+/', '', config('profile.contact.whatsapp')) }}?text={{ urlencode($isEnglish ? 'Hi Alejandro, I want a WhatsApp robot for my business' : 'Hola Alejandro, quiero un robot de WhatsApp para mi negocio') }}" rel="noopener noreferrer" target="_blank">{{ $isEnglish ? 'Ask on WhatsApp ↗' : 'Preguntar por WhatsApp ↗' }}</a>
        @endif
    </section>

    <nav class="case-pagination" aria-label="{{ $case['pagination'] }}" data-reveal>@if ($previous)<a href="{{ route($projectRoute, $previous['slug'], false) }}"><span>{{ $case['previous'] }}</span><strong>{{ $previous['name'] }}</strong></a>@else<span></span>@endif @if ($next)<a class="case-next" href="{{ route($projectRoute, $next['slug'], false) }}"><span>{{ $case['next'] }}</span><strong>{{ $next['name'] }}</strong></a>@endif</nav>
</article>
@endsection
