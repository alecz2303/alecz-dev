// Sober microinteractions: copy-email confirmation and the sliding
// ES/EN switch. Card/button motion is pure CSS.
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Copy email with confirmation. The address stays visible and the
// mailto link intact; if the Clipboard API is unavailable we fall
// back to a temporary textarea, and if that fails too the button
// simply returns to its idle state.
document.querySelectorAll('[data-copy-email]').forEach((button) => {
    const idleLabel = button.textContent.trim();
    let timer = null;

    const showCopied = () => {
        button.textContent = button.dataset.copiedLabel || idleLabel;
        button.classList.add('is-copied');
        window.clearTimeout(timer);
        timer = window.setTimeout(() => {
            button.textContent = idleLabel;
            button.classList.remove('is-copied');
        }, 2200);
    };

    const fallbackCopy = (text) => {
        const area = document.createElement('textarea');
        area.value = text;
        area.setAttribute('readonly', '');
        area.style.position = 'fixed';
        area.style.opacity = '0';
        document.body.appendChild(area);
        area.select();
        let ok = false;
        try { ok = document.execCommand('copy'); } catch { ok = false; }
        area.remove();
        return ok;
    };

    button.addEventListener('click', async () => {
        const email = button.dataset.copyEmail;
        if (!email) return;
        let ok = false;
        try {
            await navigator.clipboard.writeText(email);
            ok = true;
        } catch {
            ok = fallbackCopy(email);
        }
        if (ok) showCopied();
    });
});

// Sliding ES/EN switch: let the thumb travel before navigating so
// the change reads as one motion. Modifier/middle clicks and
// reduced-motion keep the browser's instant behaviour.
document.querySelectorAll('.locale-switch').forEach((switcher) => {
    switcher.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (reduceMotion || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) return;
            if (link.getAttribute('aria-current') === 'true') { event.preventDefault(); return; }
            event.preventDefault();
            switcher.dataset.active = link.dataset.locale || switcher.dataset.active;
            switcher.querySelectorAll('a').forEach((other) => {
                if (other === link) other.setAttribute('aria-current', 'true');
                else other.removeAttribute('aria-current');
            });
            window.setTimeout(() => { window.location.href = link.href; }, 220);
        });
    });
});
