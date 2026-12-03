// TOPTIME - main frontend JS
document.addEventListener('DOMContentLoaded', function () {
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Simple fade-in on scroll for cards
    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.room-card, .feature-box, .guide-card').forEach(function (el) {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });

    // Transparent hero header (v2.2): solid background after scrolling.
    var heroNav = document.querySelector('.navbar-hero');
    if (heroNav) {
        var toggleHeroNav = function () {
            heroNav.classList.toggle('is-scrolled', window.scrollY > 30);
        };
        window.addEventListener('scroll', toggleHeroNav, { passive: true });
        toggleHeroNav();
    }

    // Sticky mobile booking button (v2.1): show after scrolling past the hero.
    var stickyBook = document.getElementById('sticky-book');
    if (stickyBook) {
        var toggleSticky = function () {
            stickyBook.classList.toggle('is-visible', window.scrollY > 560);
        };
        window.addEventListener('scroll', toggleSticky, { passive: true });
        toggleSticky();
    }
});
