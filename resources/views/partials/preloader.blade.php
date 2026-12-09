{{-- Branded preloader. Plays on the first page load of a browser session (and always
     on the sign-in page), then fades away once the page has loaded. Include it as the
     first thing inside <body>. --}}
@php $alwaysShow = $always ?? false; @endphp
<div class="acco-preloader" id="acco-preloader" role="status" aria-live="polite" aria-label="Loading ACCO Inquiries">
    <div class="pl-grid" aria-hidden="true"></div>
    <div class="pl-glow" aria-hidden="true"></div>
    <div class="pl-center">
        <div class="pl-logo" aria-hidden="true">
            <img src="@modernAsset('assets/img/Logo.png')" alt="">
            <span class="pl-scan"></span>
        </div>
        <div class="pl-bar" aria-hidden="true"><i></i></div>
        <p class="pl-caption">Ahmed Construction Company</p>
    </div>
</div>
<script>
(function () {
    var el = document.getElementById('acco-preloader');
    var always = {{ $alwaysShow ? 'true' : 'false' }};
    var seen = false;
    try { seen = sessionStorage.getItem('acco-preloaded') === '1'; } catch (e) {}
    if (seen && !always) { el.remove(); return; }
    try { sessionStorage.setItem('acco-preloaded', '1'); } catch (e) {}

    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var start = Date.now();
    var minShow = reduced ? 0 : 1400;   // let the logo reveal finish
    var done = false;
    function hide() {
        if (done) return;
        done = true;
        var wait = Math.max(0, minShow - (Date.now() - start));
        setTimeout(function () {
            el.classList.add('pl-out');
            setTimeout(function () { el.remove(); }, reduced ? 0 : 650);
        }, wait);
    }
    if (document.readyState === 'complete') hide();
    else window.addEventListener('load', hide);
    setTimeout(hide, 6000);              // never block the page for long on a slow asset
})();
</script>
