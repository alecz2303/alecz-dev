{{-- Editorial page loader, shown on EVERY load (Alecz, 2026-12-28:
     no session gate). Critical style + class script live in <head>
     BEFORE the Vite stylesheets, so the paper sheet is styled and
     flagged before first paint however slow the CSS is; the div is
     the first element in <body> and its timer counts ~850ms from
     the first real paint (double rAF), then the sheet leaves.
     No JS = no loader; reduced motion = no loader; bfcache restore
     never resurrects it. --}}
<style>
.page-loader{display:none}
html.show-page-loader .page-loader{position:fixed;inset:0;z-index:9999;display:grid;place-items:center;background:radial-gradient(circle at 50% 42%,#fffdf9 0,#faf8f4 58%,#f1ebe1 100%);border-radius:0 0 1.75rem 1.75rem;box-shadow:0 2rem 4rem rgba(60,40,20,.18);transition:transform .35s cubic-bezier(.45,.1,.25,1),opacity .35s ease;will-change:transform}
html.show-page-loader .page-loader.is-leaving{transform:translateY(-102%);opacity:.98}
.page-loader-inner{display:grid;justify-items:center;gap:.85rem}
.page-loader-seal{display:grid;place-items:center;width:4.6rem;height:4.4rem;border-radius:58% 42% 50% 50%/45% 58% 42% 55%;background:radial-gradient(circle at 32% 26%,#ef966f,#c7502b 48%,#7e2c14 88%);color:#f3d9c8;font-family:Georgia,'Times New Roman',serif;font-style:italic;font-size:2.7rem;line-height:1;text-shadow:0 3px 3px rgba(60,15,0,.7),0 -1px 1px rgba(255,225,205,.65);box-shadow:inset 0 5px 12px rgba(255,215,195,.55),inset 0 -12px 20px rgba(60,15,0,.55),0 14px 26px rgba(126,44,20,.38);rotate:-8deg;animation:page-loader-stamp .55s cubic-bezier(.22,1.2,.36,1) both}
.page-loader-word{font-family:Georgia,'Times New Roman',serif;font-size:1.65rem;font-weight:500;letter-spacing:.01em;color:#1a1815;animation:page-loader-word .5s ease-out .08s both}
.page-loader-track{width:7.5rem;height:2px;overflow:hidden;border-radius:999px;background:#e7e1d6}
.page-loader-track i{display:block;width:100%;height:100%;background:#c7502b;transform-origin:left;animation:page-loader-progress .85s cubic-bezier(.45,.1,.25,1) both}
@keyframes page-loader-stamp{0%{opacity:0;transform:rotate(-10deg) scale(1.45)}55%{opacity:1;transform:rotate(2deg) scale(.96)}100%{opacity:1;transform:rotate(0deg) scale(1)}}
@keyframes page-loader-word{from{opacity:0;transform:translateY(.45rem)}to{opacity:1;transform:none}}
@keyframes page-loader-progress{from{transform:scaleX(0)}to{transform:scaleX(1)}}
@media (prefers-reduced-motion:reduce){html.show-page-loader .page-loader{display:none}}
</style>
<noscript><style>.page-loader{display:none!important}</style></noscript>
<script>
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.documentElement.classList.add('show-page-loader');
}
</script>
