// Kolt-inspired package, adapted: pill menu state, scroll reveals,
// editorial project index, quote sheet transition and multi-step form.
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

// Editorial project index: hovering, focusing or tapping a numbered
// row swaps the sticky preview with the slow sheet sweep. Arrow keys
// move through the index; the case link in each row and the preview
// actions stay real links, so everything works without this file.
document.querySelectorAll('[data-project-index]').forEach((index) => {
    const buttons = [...index.querySelectorAll('[data-index-button]')];
    const rows = [...index.querySelectorAll('[data-index-row]')];
    const panels = [...index.querySelectorAll('[data-index-panel]')];
    let activeSlug = buttons.find((button) => button.getAttribute('aria-pressed') === 'true')?.dataset.indexButton;
    const activate = (button, focus = false) => {
        const slug = button.dataset.indexButton;
        if (slug === activeSlug && !focus) return;
        activeSlug = slug;
        buttons.forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
        rows.forEach((row) => row.classList.toggle('is-active', row.dataset.indexRow === slug));
        panels.forEach((panel) => {
            const active = panel.dataset.indexPanel === slug;
            panel.hidden = !active;
            panel.classList.remove('is-entering');
            if (active && !reduceMotion) {
                void panel.offsetWidth; // restart the sheet sweep
                panel.classList.add('is-entering');
            }
        });
        if (focus) button.focus();
    };
    buttons.forEach((button, position) => {
        button.addEventListener('click', () => activate(button));
        button.addEventListener('focus', () => activate(button));
        button.addEventListener('mouseenter', () => activate(button));
        button.addEventListener('keydown', (event) => {
            let next = null;
            if (event.key === 'ArrowDown' || event.key === 'ArrowRight') next = buttons[(position + 1) % buttons.length];
            if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') next = buttons[(position - 1 + buttons.length) % buttons.length];
            if (event.key === 'Home') next = buttons[0];
            if (event.key === 'End') next = buttons[buttons.length - 1];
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
        if (document.querySelector('.quote-sheet-overlay')) { event.preventDefault(); return; }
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

// Back-button restore (bfcache): Firefox restores the exact DOM we
// left behind — paper sheet risen over the page, main dimmed — so
// returning from /cotizar looked blank until something touched the
// page. Clean the leaving state on pageshow; when the restore is
// persisted, also settle reveals already in/above the viewport
// instantly instead of replaying the sheet rise. Below-fold reveals
// keep their animation. The forward sheet is untouched.
const cleanLeavingState = (settleReveals) => {
    document.querySelectorAll('.quote-sheet-overlay').forEach((overlay) => overlay.remove());
    document.body.classList.remove('page-leaving');
    document.body.style.removeProperty('overflow');
    document.documentElement.style.removeProperty('overflow');
    if (!settleReveals) return;
    document.querySelectorAll('[data-reveal]:not(.is-visible)').forEach((element) => {
        if (element.getBoundingClientRect().top < window.innerHeight) {
            element.classList.add('is-instant', 'is-visible');
        }
    });
};
window.addEventListener('pageshow', (event) => cleanLeavingState(event.persisted));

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

// Project index filters: category chips hide/show rows with a soft
// sheet rise; original numbering is kept (it is an index, after all).
// If the active project is filtered out, the preview moves to the
// first visible row. Without JS every row stays visible.
const filterButtons = [...document.querySelectorAll('[data-index-filter]')];
if (filterButtons.length) {
    const rows = [...document.querySelectorAll('[data-index-row]')];
    const applyFilter = (button) => {
        const filter = button.dataset.indexFilter;
        filterButtons.forEach((other) => {
            const active = other === button;
            other.classList.toggle('is-active', active);
            other.setAttribute('aria-pressed', String(active));
        });
        let visibleIndex = 0;
        rows.forEach((row) => {
            const show = filter === 'all' || row.dataset.category === filter;
            row.hidden = !show;
            row.classList.remove('is-filter-entering');
            if (show && !reduceMotion) {
                row.style.setProperty('--filter-delay', `${Math.min(visibleIndex, 6) * 70}ms`);
                void row.offsetWidth;
                row.classList.add('is-filter-entering');
            }
            if (show) visibleIndex += 1;
        });
        const activeRow = rows.find((row) => row.classList.contains('is-active'));
        if (activeRow && activeRow.hidden) {
            const firstVisible = rows.find((row) => !row.hidden);
            firstVisible?.querySelector('[data-index-button]')?.click();
        }
    };
    filterButtons.forEach((button, position) => {
        button.addEventListener('click', () => applyFilter(button));
        button.addEventListener('keydown', (event) => {
            let next = null;
            if (event.key === 'ArrowRight') next = filterButtons[(position + 1) % filterButtons.length];
            if (event.key === 'ArrowLeft') next = filterButtons[(position - 1 + filterButtons.length) % filterButtons.length];
            if (event.key === 'Home') next = filterButtons[0];
            if (event.key === 'End') next = filterButtons[filterButtons.length - 1];
            if (next) { event.preventDefault(); applyFilter(next); next.focus(); }
        });
    });
}

// Chapter-aware pill menu: the link for the chapter in view is marked,
// and a fine terracotta line tracks reading progress along the pill.
const chapterLinks = [...document.querySelectorAll('[data-chapter-link]')];
const chapterSections = chapterLinks
    .map((link) => document.getElementById(link.dataset.chapterLink))
    .filter(Boolean);
if (chapterSections.length && 'IntersectionObserver' in window) {
    const chapterObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            chapterLinks.forEach((link) => {
                const active = link.dataset.chapterLink === entry.target.id;
                link.classList.toggle('is-active', active);
                if (active) link.setAttribute('aria-current', 'true');
                else link.removeAttribute('aria-current');
            });
        });
    }, { rootMargin: '-38% 0px -55% 0px' });
    chapterSections.forEach((section) => chapterObserver.observe(section));
}

// Reading progress + kinetic hero type share one rAF-throttled scroll
// listener. Transform/CSS variables only: no layout work, no jank.
const progressBar = document.querySelector('[data-reading-progress]');
const heroTitle = document.querySelector('.hero h1');
if (progressBar || heroTitle) {
    let ticking = false;
    const update = () => {
        ticking = false;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const progress = max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0;
        if (progressBar) progressBar.style.setProperty('--reading-progress', progress.toFixed(4));
        if (heroTitle && !reduceMotion) {
            const kinetic = Math.min(1, window.scrollY / (window.innerHeight * 0.9));
            heroTitle.style.setProperty('--kinetic', kinetic.toFixed(4));
        }
    };
    update();
    window.addEventListener('scroll', () => {
        if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }, { passive: true });
    window.addEventListener('resize', update, { passive: true });
}

// Back to top: fades in after ~600px, smooth unless reduced motion.
const backToTop = document.querySelector('[data-back-to-top]');
if (backToTop) {
    let topTicking = false;
    const updateBackToTop = () => {
        topTicking = false;
        backToTop.classList.toggle('is-visible', window.scrollY > 600);
    };
    updateBackToTop();
    window.addEventListener('scroll', () => {
        if (!topTicking) { topTicking = true; requestAnimationFrame(updateBackToTop); }
    }, { passive: true });
    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
}
