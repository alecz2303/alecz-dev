<div class="page-loader" data-page-loader aria-hidden="true">
    <div class="page-loader-inner">
        <span class="page-loader-seal wax-seal">a</span>
        <span class="page-loader-word">alecz</span>
        <span class="page-loader-track"><i></i></span>
    </div>
</div>
<script>
(function () {
    var root = document.documentElement;
    if (!root.classList.contains('show-page-loader')) {
        var stale = document.querySelector('[data-page-loader]');
        if (stale) stale.remove();
        return;
    }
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
        window.setTimeout(removeLoader, 360);
    };
    // Count visible time from the first real paint of the sheet:
    // double rAF only fires once a frame containing the loader has
    // painted, however long the CSS took. ~850ms visible, then out.
    window.requestAnimationFrame(function () {
        window.requestAnimationFrame(function () {
            window.setTimeout(leave, 850);
        });
    });
    // Safety net only: hidden tab where rAF never fires.
    window.setTimeout(leave, 3000);
    window.addEventListener('pagehide', removeLoader);
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) removeLoader();
    });
})();
</script>
