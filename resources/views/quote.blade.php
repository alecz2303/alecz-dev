@extends('layouts.app')

@section('title', __('ui.quote.meta_title'))
@section('meta_description', __('ui.quote.meta_description'))
@section('og_title', __('ui.quote.meta_title'))
@section('og_description', __('ui.quote.meta_description'))

@section('content')
@php($isEnglish = app()->getLocale() === 'en')
@php($quote = __('ui.quote'))
<section class="quote-sheet" aria-labelledby="quote-title">
    <a class="quote-back" href="{{ $isEnglish ? route('en.home', [], false) : route('home', [], false) }}">{{ $quote['back'] }}</a>
    <h1 id="quote-title">{{ $quote['title'] }}</h1>
    <p class="quote-intro">{{ $quote['intro'] }}</p>

    @if (session('quote_sent'))
        <div class="quote-card quote-success" role="status" data-quote-success>
            <span class="quote-success-check" aria-hidden="true">✓</span>
            <h2>{{ $quote['sent_title'] }}</h2>
            <p>{{ $quote['sent_text'] }}</p>
            <a class="button button-secondary" href="{{ $isEnglish ? route('en.quote', [], false) : route('quote', [], false) }}">{{ $quote['sent_again'] }}</a>
        </div>
    @else
        <form class="quote-card" method="post" action="{{ $isEnglish ? route('en.quote.store', [], false) : route('quote.store', [], false) }}"
              data-quote-form novalidate
              data-error-type="{{ $quote['errors']['type'] }}"
              data-error-goal="{{ $quote['errors']['goal'] }}"
              data-error-name="{{ $quote['errors']['name'] }}"
              data-error-email="{{ $quote['errors']['email'] }}"
              data-error-whatsapp="{{ $quote['errors']['whatsapp'] }}"
              data-review-empty="{{ $quote['review']['empty'] }}"
              data-sending-label="{{ $quote['sending'] }}">
            @csrf
            {{-- Honeypot: invisible to people, tempting to bots. --}}
            <div class="quote-honeypot" aria-hidden="true">
                <label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>

            <ol class="quote-progress" aria-label="{{ $quote['title'] }}">
                @foreach ($quote['steps'] as $index => $label)
                    <li data-progress-step="{{ $index }}" @if ($index === 0) aria-current="step" @endif>
                        <span class="quote-progress-bar" aria-hidden="true"></span>
                        <span class="quote-progress-label">{{ $label }}</span>
                    </li>
                @endforeach
            </ol>

            @if ($errors->any())
                <div class="quote-alert" role="alert">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <fieldset class="quote-step" data-step="0">
                <legend>{{ $quote['type_title'] }}</legend>
                <div class="quote-options">
                    @foreach ($quote['types'] as $key => $type)
                        <label class="quote-option">
                            <input type="radio" name="type" value="{{ $key }}" @checked(old('type', request('type')) === $key)>
                            <span class="quote-option-copy"><strong>{{ $type['title'] }}</strong><small>{{ $type['text'] }}</small></span>
                            <span class="quote-option-check" aria-hidden="true">✓</span>
                        </label>
                    @endforeach
                </div>
                <p class="quote-field-error" data-error-for="type" hidden></p>
            </fieldset>

            <fieldset class="quote-step" data-step="1">
                <legend>{{ $quote['goal_title'] }}</legend>
                <div class="quote-options">
                    @foreach ($quote['goals'] as $key => $goal)
                        <label class="quote-option is-compact">
                            <input type="radio" name="goal" value="{{ $key }}" @checked(old('goal') === $key)>
                            <span class="quote-option-copy"><strong>{{ $goal }}</strong></span>
                            <span class="quote-option-check" aria-hidden="true">✓</span>
                        </label>
                    @endforeach
                </div>
                <p class="quote-field-error" data-error-for="goal" hidden></p>
            </fieldset>

            <fieldset class="quote-step" data-step="2">
                <legend>{{ $quote['project_title'] }}</legend>
                <label class="quote-field">
                    <span>{{ $quote['project_label'] }}</span>
                    <textarea name="description" rows="6" maxlength="2000" placeholder="{{ $quote['project_placeholder'] }}">{{ old('description') }}</textarea>
                    <small>{{ $quote['project_hint'] }}</small>
                </label>
            </fieldset>

            <fieldset class="quote-step" data-step="3">
                <legend>{{ $quote['contact_title'] }}</legend>
                <label class="quote-field">
                    <span>{{ $quote['name'] }}</span>
                    <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="100">
                    <p class="quote-field-error" data-error-for="name" hidden></p>
                </label>
                <label class="quote-field">
                    <span>{{ $quote['email'] }}</span>
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="150">
                    <p class="quote-field-error" data-error-for="email" hidden></p>
                </label>
                <label class="quote-field">
                    <span>{{ $quote['whatsapp'] }}</span>
                    <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" autocomplete="tel" maxlength="30" placeholder="+52 …">
                    <small>{{ $quote['whatsapp_hint'] }}</small>
                    <p class="quote-field-error" data-error-for="whatsapp" hidden></p>
                </label>
            </fieldset>

            <fieldset class="quote-step" data-step="4">
                <legend>{{ $quote['review_title'] }}</legend>
                <dl class="quote-review">
                    @foreach (['type', 'goal', 'project', 'name', 'email', 'whatsapp'] as $field)
                        <div>
                            <dt>{{ $quote['review'][$field] }}</dt>
                            <dd data-review="{{ $field }}">—</dd>
                            <button type="button" class="quote-edit" data-goto-step="{{ ['type' => 0, 'goal' => 1, 'project' => 2, 'name' => 3, 'email' => 3, 'whatsapp' => 3][$field] }}">{{ $quote['edit'] }}</button>
                        </div>
                    @endforeach
                </dl>
            </fieldset>

            <div class="quote-nav">
                <button class="button button-secondary" type="button" data-quote-back hidden>{{ $quote['back_btn'] }}</button>
                <button class="button button-primary button-arrow" type="button" data-quote-next>{{ $quote['continue'] }}</button>
                <button class="button button-primary" type="submit" data-quote-submit hidden>{{ $quote['send'] }}</button>
            </div>
        </form>
    @endif
</section>
@endsection
