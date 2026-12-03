// TOPTIME - accessible motion and frontend interactions
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (event) {
            const selector = this.getAttribute('href');
            if (!selector || selector === '#') return;
            const target = document.querySelector(selector);
            if (target) {
                event.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const animated = document.querySelectorAll('.room-card, .feature-box, .guide-card, .section-title, .section-subtitle');
    if (!reduceMotion && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries, currentObserver) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                currentObserver.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });
        animated.forEach(function (element) {
            element.classList.add('reveal-on-scroll');
            observer.observe(element);
        });
    }

    const checkin = document.getElementById('hero-checkin');
    const checkout = document.getElementById('hero-checkout');
    if (checkin && checkout) {
        const today = new Date();
        const localDate = new Date(today.getTime() - today.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
        checkin.min = localDate;
        checkout.min = localDate;
        checkin.addEventListener('change', function () {
            if (!checkin.value) return;
            const nextDay = new Date(checkin.value + 'T12:00:00');
            nextDay.setDate(nextDay.getDate() + 1);
            const minCheckout = new Date(nextDay.getTime() - nextDay.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
            checkout.min = minCheckout;
            if (checkout.value && checkout.value <= checkin.value) checkout.value = minCheckout;
        });
        checkout.addEventListener('change', function () {
            if (checkin.value && checkout.value && checkout.value <= checkin.value) {
                checkout.setCustomValidity('Дата выезда должна быть позже даты заезда.');
            } else {
                checkout.setCustomValidity('');
            }
        });
    }
});
