/* TOPTIME hero slider v2.2 — crossfade, counter, arrows, autoplay, swipe. */
document.addEventListener('DOMContentLoaded', function () {
    var hero = document.querySelector('.hero-slider');
    if (!hero) return;
    var slides = Array.prototype.slice.call(hero.querySelectorAll('.hero-slide'));
    if (slides.length < 2) return;
    var prev = hero.querySelector('.hero-prev');
    var next = hero.querySelector('.hero-next');
    var currentEl = hero.querySelector('.hero-current');
    var bar = hero.querySelector('.hero-progress-bar');
    var current = 0;
    var timer = null;
    var autoplay = hero.getAttribute('data-autoplay') === '1';
    var interval = parseInt(hero.getAttribute('data-interval') || '6', 10);
    if (isNaN(interval) || interval < 3) interval = 6;
    if (interval > 20) interval = 20;

    function pad(n) { return (n < 10 ? '0' : '') + n; }
    function go(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach(function (s, i) { s.classList.toggle('is-active', i === current); });
        if (currentEl) currentEl.textContent = pad(current + 1);
        if (bar) bar.style.width = ((current + 1) / slides.length * 100) + '%';
    }
    function restart() {
        if (timer) clearInterval(timer);
        timer = null;
        if (autoplay) timer = setInterval(function () { go(current + 1); }, interval * 1000);
    }
    if (prev) prev.addEventListener('click', function () { go(current - 1); restart(); });
    if (next) next.addEventListener('click', function () { go(current + 1); restart(); });
    hero.addEventListener('mouseenter', function () { if (timer) clearInterval(timer); timer = null; });
    hero.addEventListener('mouseleave', restart);

    // Basic touch swipe.
    var startX = null;
    hero.addEventListener('touchstart', function (e) {
        startX = e.touches.length ? e.touches[0].clientX : null;
    }, { passive: true });
    hero.addEventListener('touchend', function (e) {
        if (startX === null) return;
        var dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 40) { go(current + (dx < 0 ? 1 : -1)); restart(); }
        startX = null;
    }, { passive: true });

    go(0);
    restart();
});
