<?php

namespace App\Http\Controllers;

use App\Mail\QuoteRequestMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuoteController
{
    public function show(string $locale = 'es'): View
    {
        app()->setLocale($locale);

        return view('quote');
    }

    public function store(Request $request, string $locale = 'es'): RedirectResponse
    {
        app()->setLocale($locale);

        // Honeypot: a filled hidden field means a bot. Pretend success
        // without sending anything.
        if (filled($request->input('website'))) {
            return redirect()->route($locale === 'en' ? 'en.quote' : 'quote')
                ->with('quote_sent', true);
        }

        $validated = $request->validate([
            'type' => ['required', Rule::in(array_keys(__('ui.quote.types')))],
            'goal' => ['required', Rule::in(array_keys(__('ui.quote.goals')))],
            'description' => ['nullable', 'string', 'max:2000'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^[+0-9\s\-()]+$/'],
        ], [
            'type.required' => __('ui.quote.errors.type'),
            'type.in' => __('ui.quote.errors.type'),
            'goal.required' => __('ui.quote.errors.goal'),
            'goal.in' => __('ui.quote.errors.goal'),
            'description.max' => __('ui.quote.errors.description'),
            'name.required' => __('ui.quote.errors.name'),
            'email.required' => __('ui.quote.errors.email'),
            'email.email' => __('ui.quote.errors.email'),
            'whatsapp.regex' => __('ui.quote.errors.whatsapp'),
        ]);

        $destination = config('profile.contact.email');

        if (! $destination) {
            // PORTFOLIO_EMAIL is not configured on the server yet; keep the
            // visitor's input and say so plainly instead of losing the lead.
            return back()->withInput()
                ->withErrors(['email' => __('ui.quote.errors.not_configured')]);
        }

        try {
            Mail::to($destination)->send(new QuoteRequestMail($validated, $locale));
        } catch (\Throwable $exception) {
            Log::warning('Quote request mail failed', ['exception' => $exception->getMessage()]);

            return back()->withInput()
                ->withErrors(['email' => __('ui.quote.errors.send_failed')]);
        }

        return redirect()->route($locale === 'en' ? 'en.quote' : 'quote')
            ->with('quote_sent', true);
    }
}
