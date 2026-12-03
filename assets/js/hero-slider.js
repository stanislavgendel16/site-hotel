/* TOPTIME hero slider v2.1 — crossfade, dots, arrows, autoplay, swipe. */
document.addEventListener('DOMContentLoaded', function () {
    var hero = document.querySelector('.hero-slider');
    if (!hero) return;
    var slides = Array.prototype.slice.call(hero.querySelectorAll('.hero-slide'));
    if (slides.length < 2) return;
    var dots = Array.prototype.slice.call(hero.querySelectorAll('.hero-dot'));
    var prev = hero.querySelector('.hero-prev');
    var next = hero.querySelector('.hero-next');
    var current = 0;
    var timer = null;
    var autoplay = hero.getAttribute('data-autoplay') === '1';
    var interval = parseInt(hero.getAttribute('data-interval') || '6', 10);
    if (isNaN(interval) || interval < 3) interval = 6;
    if (interval > 20) interval = 20;

    function go(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach(function (s, i) { s.classList.toggle('is-active', i === current); });
        dots.forEach(function (d, i) { d.classList.toggle('is-active', i === current); });
    }
    function restart() {
        if (timer) clearInterval(timer);
        timer = null;
        if (autoplay) timer = setInterval(function () { go(current + 1); }, interval * 1000);
    }
    dots.forEach(function (d) {
        d.addEventListener('click', function () { go(parseInt(d.getAttribute('data-slide') || '0', 10)); restart(); });
    });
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

    restart();
});
