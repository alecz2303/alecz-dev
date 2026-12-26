// Kolt-inspired package, adapted: pill menu state, scroll reveals,
// featured showcase tabs, quote sheet transition and multi-step form.
// Everything degrades: content and links work without this file.
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Pill menu gains opacity/shadow once the page scrolls.
const header = document.querySelector('[data-site-header]');
if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

// Scroll reveals: slow paper-sheet rise, once, staggered among siblings.
const revealElements = document.querySelectorAll('[data-reveal]');
if (reduceMotion || !('IntersectionObserver' in window)) {
    revealElements.forEach((element) => element.classList.add('is-visible'));
} else {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) {
                // Fast scroll or anchor jump already passed this element:
                // settle it instantly instead of leaving an invisible gap.
                if (entry.boundingClientRect.bottom < 0) {
                    entry.target.classList.add('is-instant', 'is-visible');
                    observer.unobserve(entry.target);
                }
                return;
            }
            const siblings = [...entry.target.parentElement.querySelectorAll(':scope > [data-reveal]')];
            const index = Math.max(0, siblings.indexOf(entry.target));
            const inFirstViewport = window.scrollY < 10
                && entry.boundingClientRect.top < window.innerHeight;
            const delay = (inFirstViewport ? 950 : 0) + Math.min(index, 5) * 170;
            entry.target.style.setProperty('--reveal-delay', `${delay}ms`);
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    // Trigger slightly before the element enters so the long sheet
    // rise is already under way when it becomes visible.
    }, { threshold: 0.01, rootMargin: '0px 0px 12% 0px' });
    revealElements.forEach((element) => observer.observe(element));
}

// Featured showcase tabs with crossfade and arrow-key navigation.
document.querySelectorAll('[data-showcase]').forEach((showcase) => {
    const tabs = [...showcase.querySelectorAll('[data-showcase-tab]')];
    const panels = [...showcase.querySelectorAll('[data-showcase-panel]')];
    const activate = (tab, focus = false) => {
        tabs.forEach((other) => {
            const active = other === tab;
            other.setAttribute('aria-selected', String(active));
            other.tabIndex = active ? 0 : -1;
        });
        panels.forEach((panel) => {
            const active = panel.dataset.showcasePanel === tab.dataset.showcaseTab;
            panel.hidden = !active;
            panel.classList.remove('is-entering');
            if (active && !reduceMotion) {
                void panel.offsetWidth; // restart the crossfade/rise
                panel.classList.add('is-entering');
            }
        });
        if (focus) tab.focus();
    };
    tabs.forEach((tab, index) => {
        tab.addEventListener('click', () => activate(tab));
        tab.addEventListener('keydown', (event) => {
            let next = null;
            if (event.key === 'ArrowRight') next = tabs[(index + 1) % tabs.length];
            if (event.key === 'ArrowLeft') next = tabs[(index - 1 + tabs.length) % tabs.length];
            if (event.key === 'Home') next = tabs[0];
            if (event.key === 'End') next = tabs[tabs.length - 1];
            if (next) { event.preventDefault(); activate(next, true); }
        });
    });
});

// Quote sheet: real link intact for SEO/no-JS/back button. On click a
// paper sheet rises from below over the current page (~1.08 s) while it
// dims and recedes, then we navigate. This JS/CSS fallback is used in
// every browser because cross-document View Transitions did not show
// the sweep in Firefox. Reduced motion cuts direct; any failure still
// navigates normally.
document.querySelectorAll('[data-quote-link]').forEach((link) => {
    link.addEventListener('click', (event) => {
        if (reduceMotion || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
        event.preventDefault();
        try {
            const overlay = document.createElement('div');
            overlay.className = 'quote-sheet-overlay';
            overlay.setAttribute('aria-hidden', 'true');
            document.body.appendChild(overlay);
            document.body.classList.add('page-leaving');
            requestAnimationFrame(() => requestAnimationFrame(() => overlay.classList.add('is-rising')));
            window.setTimeout(() => { window.location.href = link.href; }, 1090);
        } catch {
            window.location.href = link.href;
        }
    });
});

// Multi-step quote form: one question per screen, review, draft in
// sessionStorage only, loading state on the real submit.
const quoteForm = document.querySelector('[data-quote-form]');
if (quoteForm) {
    const steps = [...quoteForm.querySelectorAll('[data-step]')];
    const progress = [...quoteForm.querySelectorAll('[data-progress-step]')];
    const backButton = quoteForm.querySelector('[data-quote-back]');
    const nextButton = quoteForm.querySelector('[data-quote-next]');
    const submitButton = quoteForm.querySelector('[data-quote-submit]');
    const draftKey = 'alecz-quote-draft';
    let current = 0;

    const fieldError = (name, message) => {
        const node = quoteForm.querySelector(`[data-error-for="${name}"]`);
        if (node) { node.textContent = message || ''; node.hidden = !message; }
        const field = quoteForm.querySelector(`[name="${name}"]`)?.closest('.quote-field');
        if (field) field.classList.toggle('has-error', Boolean(message));
    };

    const validateStep = (step) => {
        if (step === 0 && !quoteForm.querySelector('[name="type"]:checked')) {
            fieldError('type', quoteForm.dataset.errorType);
            quoteForm.querySelector('[name="type"]')?.focus();
            return false;
        }
        if (step === 1 && !quoteForm.querySelector('[name="goal"]:checked')) {
            fieldError('goal', quoteForm.dataset.errorGoal);
            quoteForm.querySelector('[name="goal"]')?.focus();
            return false;
        }
        if (step === 3) {
            const name = quoteForm.querySelector('[name="name"]');
            const email = quoteForm.querySelector('[name="email"]');
            const whatsapp = quoteForm.querySelector('[name="whatsapp"]');
            let valid = true;
            if (!name.value.trim()) { fieldError('name', quoteForm.dataset.errorName); valid = false; } else fieldError('name', '');
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) { fieldError('email', quoteForm.dataset.errorEmail); valid = false; } else fieldError('email', '');
            if (whatsapp.value.trim() && !/^[+0-9\s\-()]+$/.test(whatsapp.value.trim())) { fieldError('whatsapp', quoteForm.dataset.errorWhatsapp); valid = false; } else fieldError('whatsapp', '');
            if (!valid) quoteForm.querySelector('.quote-field.has-error input')?.focus();
            return valid;
        }
        return true;
    };

    const fillReview = () => {
        const labelFor = (name) => {
            const checked = quoteForm.querySelector(`[name="${name}"]:checked`);
            return checked ? checked.closest('.quote-option').querySelector('strong').textContent.trim() : '—';
        };
        const values = {
            type: labelFor('type'),
            goal: labelFor('goal'),
            project: quoteForm.querySelector('[name="description"]').value.trim() || quoteForm.dataset.reviewEmpty,
            name: quoteForm.querySelector('[name="name"]').value.trim(),
            email: quoteForm.querySelector('[name="email"]').value.trim(),
            whatsapp: quoteForm.querySelector('[name="whatsapp"]').value.trim() || '—',
        };
        Object.entries(values).forEach(([field, value]) => {
            const node = quoteForm.querySelector(`[data-review="${field}"]`);
            if (node) node.textContent = value;
        });
    };

    const showStep = (step, focusLegend = true) => {
        current = Math.max(0, Math.min(step, steps.length - 1));
        steps.forEach((node, index) => { node.hidden = index !== current; });
        progress.forEach((node, index) => {
            node.classList.toggle('is-done', index < current);
            if (index === current) node.setAttribute('aria-current', 'step');
            else node.removeAttribute('aria-current');
        });
        backButton.hidden = current === 0;
        nextButton.hidden = current === steps.length - 1;
        submitButton.hidden = current !== steps.length - 1;
        if (current === steps.length - 1) fillReview();
        if (focusLegend) steps[current].querySelector('legend')?.setAttribute('tabindex', '-1');
        if (focusLegend) steps[current].querySelector('legend')?.focus({ preventScroll: true });
        quoteForm.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
    };

    // Restore a session draft (never persistent storage).
    try {
        const draft = JSON.parse(sessionStorage.getItem(draftKey) || 'null');
        if (draft) {
            Object.entries(draft).forEach(([name, value]) => {
                const radio = quoteForm.querySelector(`[name="${name}"][value="${CSS.escape(value)}"]`);
                if (radio && radio.type === 'radio') radio.checked = true;
                const field = quoteForm.querySelector(`[name="${name}"]:not([type="radio"])`);
                if (field && !field.value) field.value = value;
            });
        }
    } catch { /* draft is optional */ }

    quoteForm.addEventListener('input', () => {
        const draft = {};
        ['type', 'goal', 'description', 'name', 'email', 'whatsapp'].forEach((name) => {
            const checked = quoteForm.querySelector(`[name="${name}"]:checked`);
            const field = quoteForm.querySelector(`[name="${name}"]:not([type="radio"])`);
            draft[name] = checked ? checked.value : (field ? field.value : '');
        });
        try { sessionStorage.setItem(draftKey, JSON.stringify(draft)); } catch { /* optional */ }
        ['type', 'goal'].forEach((name) => {
            if (quoteForm.querySelector(`[name="${name}"]:checked`)) fieldError(name, '');
        });
    });

    nextButton.addEventListener('click', () => {
        if (validateStep(current)) showStep(current + 1);
    });
    backButton.addEventListener('click', () => showStep(current - 1));
    quoteForm.querySelectorAll('[data-goto-step]').forEach((button) => {
        button.addEventListener('click', () => showStep(Number(button.dataset.gotoStep)));
    });

    quoteForm.addEventListener('submit', (event) => {
        for (let step = 0; step < steps.length - 1; step += 1) {
            if (!validateStep(step)) {
                event.preventDefault();
                showStep(step);
                return;
            }
        }
        submitButton.disabled = true;
        submitButton.textContent = `${quoteForm.dataset.sendingLabel}…`;
    });

    showStep(0, false);
}

if (document.querySelector('[data-quote-success]')) {
    try { sessionStorage.removeItem('alecz-quote-draft'); } catch { /* optional */ }
}
