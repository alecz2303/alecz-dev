{{-- Editorial page loader: critical inline CSS/JS so the paper sheet
     is present on first paint, but only on the first load of a session.
     The page underneath is already rendered; the sheet always leaves
     within ~900ms, sooner when the DOM is ready, and never returns on
     internal navigation or a bfcache restore. No JS = no loader. --}}
<style>
.page-loader{display:none}
html.show-page-loader .page-loader{position:fixed;inset:0;z-index:9999;display:grid;place-items:center;background:radial-gradient(circle at 50% 42%,#fffdf9 0,#faf8f4 58%,#f1ebe1 100%);border-radius:0 0 1.75rem 1.75rem;box-shadow:0 2rem 4rem rgba(60,40,20,.18);transition:transform .3s cubic-bezier(.45,.1,.25,1),opacity .3s ease;will-change:transform}
html.show-page-loader .page-loader.is-leaving{transform:translateY(-102%);opacity:.98}
.page-loader-inner{display:grid;justify-items:center;gap:.85rem}
.page-loader-seal{display:grid;place-items:center;width:4.25rem;height:4.25rem;border-radius:50%;background:#c7502b;color:#faf8f4;font-family:Georgia,'Times New Roman',serif;font-style:italic;font-size:2.55rem;line-height:1;box-shadow:inset 0 0 0 2px #c7502b,inset 0 0 0 4px rgba(250,248,244,.85),0 .9rem 1.8rem rgba(199,80,43,.28);animation:page-loader-stamp .55s cubic-bezier(.22,1.2,.36,1) both}
.page-loader-word{font-family:Georgia,'Times New Roman',serif;font-size:1.65rem;font-weight:500;letter-spacing:.01em;color:#1a1815;animation:page-loader-word .5s ease-out .08s both}
.page-loader-track{width:7.5rem;height:2px;overflow:hidden;border-radius:999px;background:#e7e1d6}
.page-loader-track i{display:block;width:100%;height:100%;background:#c7502b;transform-origin:left;animation:page-loader-progress .58s cubic-bezier(.45,.1,.25,1) both}
@keyframes page-loader-stamp{0%{opacity:0;transform:rotate(-16deg) scale(1.45)}55%{opacity:1;transform:rotate(-6deg) scale(.96)}100%{opacity:1;transform:rotate(-8deg) scale(1)}}
@keyframes page-loader-word{from{opacity:0;transform:translateY(.45rem)}to{opacity:1;transform:none}}
@keyframes page-loader-progress{from{transform:scaleX(0)}to{transform:scaleX(1)}}
@media (prefers-reduced-motion:reduce){html.show-page-loader .page-loader{display:none}}
</style>
<noscript><style>.page-loader{display:none!important}</style></noscript>
<script>
(function () {
    var root = document.documentElement;
    var seen = false;
    try {
        seen = window.sessionStorage.getItem('alecz-loader-seen') === '1';
        window.sessionStorage.setItem('alecz-loader-seen', '1');
    } catch (e) { /* private mode: still show once, timers below remove it */ }
    if (seen || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.addEventListener('DOMContentLoaded', function () {
            var loader = document.querySelector('[data-page-loader]');
            if (loader) loader.remove();
        }, { once: true });
        return;
    }
    root.classList.add('show-page-loader');
    var startedAt = performance.timeOrigin || Date.now();
    var leaving = false;
    var removeLoader = function () {
        var loader = document.querySelector('[data-page-loader]');
        if (loader) loader.remove();
        root.classList.remove('show-page-loader');
    };
    var leave = function () {
        if (leaving) return;
        leaving = true;
        var loader = document.querySelector('[data-page-loader]');
        if (!loader) { root.classList.remove('show-page-loader'); return; }
        loader.classList.add('is-leaving');
        window.setTimeout(removeLoader, 310);
    };
    var scheduleLeave = function () {
        var elapsed = Date.now() - startedAt;
        // Perceive the stamp (~450ms), but start leaving by 580ms at the
        // latest so the sheet is gone within ~900ms even on slow loads.
        var delay = Math.max(0, Math.min(580, Math.max(450, elapsed)) - elapsed);
        window.setTimeout(leave, delay);
    };
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', scheduleLeave, { once: true });
    } else {
        scheduleLeave();
    }
    window.setTimeout(leave, Math.max(0, 580 - (Date.now() - startedAt)));
    // Never let a restored snapshot resurrect the sheet: clean it from
    // the DOM before bfcache stores the page, and again on restore.
    window.addEventListener('pagehide', removeLoader);
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) removeLoader();
    });
})();
</script>
<div class="page-loader" data-page-loader aria-hidden="true">
    <div class="page-loader-inner">
        <span class="page-loader-seal">a</span>
        <span class="page-loader-word">alecz</span>
        <span class="page-loader-track"><i></i></span>
    </div>
</div>
