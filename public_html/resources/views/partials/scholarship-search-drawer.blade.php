{{--
    Site-wide right-side drawer hosting the scholarship search form (included
    from partials.footer). It holds no form markup of its own.
    Any element with a data-ss-open attribute opens it (the floating tab below,
    "Search Again" on the results page, ...).
--}}
<style>
.ss-fab{position:fixed;right:0;top:50%;z-index:99990;transform:translateY(-50%);writing-mode:vertical-rl;background:#b4122b;color:#fff;border:0;border-radius:8px 0 0 8px;padding:20px 13px;font-family:inherit;font-size:17px;font-weight:700;letter-spacing:.3px;white-space:nowrap;cursor:pointer;box-shadow:-2px 4px 14px rgba(6,38,89,.25);display:flex;align-items:center;gap:8px}
.ss-fab:hover,.ss-fab:focus-visible{background:#96101f}
.ss-fab svg{flex:0 0 auto;width:26px;height:26px;fill:currentColor;shape-rendering:geometricPrecision}
.ss-drawer-overlay{position:fixed;inset:0;z-index:99998;background:rgba(6,20,45,.45);opacity:0;visibility:hidden;transition:opacity .2s,visibility .2s}
.ss-drawer{position:fixed;top:0;right:0;bottom:0;z-index:99999;width:400px;max-width:92vw;background:#fff;box-shadow:-10px 0 30px rgba(6,38,89,.2);display:flex;flex-direction:column;transform:translateX(100%);visibility:hidden;transition:transform .25s ease,visibility .25s;box-sizing:border-box}
.ss-drawer-open .ss-drawer-overlay{opacity:1;visibility:visible}
.ss-drawer-open .ss-drawer{transform:none;visibility:visible}
.ss-drawer-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 20px;border-bottom:1px solid #eef1f5;background:#0b2a5b}
.ss-drawer-head h2{margin:0;font-size:18px;font-weight:700;color:#fff;line-height:1.3}
.ss-drawer-head h2 span{color:#2ec4a6}
.ss-drawer-close{flex:0 0 auto;width:36px;height:36px;border:0;border-radius:50%;background:rgba(255,255,255,.12);color:#fff;font-size:24px;line-height:1;cursor:pointer;display:inline-flex;align-items:center;justify-content:center}
.ss-drawer-close:hover,.ss-drawer-close:focus-visible{background:rgba(255,255,255,.25)}
.ss-drawer-body{flex:1 1 auto;overflow-y:auto;-webkit-overflow-scrolling:touch;padding:20px}
@media(max-width:767px){
.ss-fab{font-size:15px;padding:15px 10px}
.ss-fab svg{width:22px;height:22px}
.ss-drawer-body{padding:16px}
}
</style>

<button type="button" class="ss-fab" data-ss-open aria-controls="ss-drawer" aria-expanded="false">
<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82zM12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/></svg> Find Scholarship
</button>

<div class="ss-drawer-root" id="ss-drawer-root" @if(isset($errors) && $errors->getBag('scholarshipSearch')->any()) data-ss-autoopen @endif>
<div class="ss-drawer-overlay" data-ss-close></div>
<aside class="ss-drawer" id="ss-drawer" role="dialog" aria-modal="true" aria-labelledby="ss-drawer-title">
<div class="ss-drawer-head">
<h2 id="ss-drawer-title">Find Your <span>Scholarship</span></h2>
<button type="button" class="ss-drawer-close" data-ss-close aria-label="Close">&times;</button>
</div>
<div class="ss-drawer-body">
@include('partials.scholarship-search-form', ['ssId' => 'ss-drawer'])
</div>
</aside>
</div>

<script>
(function () {
    var root = document.getElementById('ss-drawer-root');
    var drawer = document.getElementById('ss-drawer');
    if (!root || !drawer) return;
    var lastTrigger = null;

    function isOpen() { return root.classList.contains('ss-drawer-open'); }

    function setExpanded(value) {
        Array.prototype.forEach.call(document.querySelectorAll('[data-ss-open]'), function (el) {
            el.setAttribute('aria-expanded', String(value));
        });
    }

    function open(trigger) {
        lastTrigger = trigger || null;
        root.classList.add('ss-drawer-open');
        document.documentElement.style.overflow = 'hidden';
        setExpanded(true);
        var first = drawer.querySelector('select, input:not([type=hidden])');
        // Wait for the slide-in so focusing doesn't scroll mid-animation.
        setTimeout(function () { if (first) first.focus(); }, 260);
    }

    function close() {
        if (!isOpen()) return;
        root.classList.remove('ss-drawer-open');
        document.documentElement.style.overflow = '';
        setExpanded(false);
        if (lastTrigger) lastTrigger.focus();
    }

    document.addEventListener('click', function (e) {
        var opener = e.target.closest && e.target.closest('[data-ss-open]');
        if (opener) {
            e.preventDefault();
            open(opener);
        } else if (e.target.closest && e.target.closest('[data-ss-close]')) {
            close();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' || e.key === 'Esc') close();
    });

    // Server-side validation failed: reopen the drawer showing the error.
    if (root.hasAttribute('data-ss-autoopen')) open(null);
})();
</script>
