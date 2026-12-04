/* TOPTIME generic form dropdowns: [data-dropdown="form"] + hidden input sync. */
document.addEventListener('DOMContentLoaded', function () {
    var scopes = Array.prototype.slice.call(document.querySelectorAll('[data-dropdown="form"]'));
    if (!scopes.length) return;
    function closeMenu(dd) {
        var m = dd.querySelector('.flt-dropdown-menu');
        var t = dd.querySelector('.flt-dropdown-toggle');
        if (m) m.classList.add('d-none');
        if (t) t.setAttribute('aria-expanded', 'false');
    }
    function closeAll(except) {
        scopes.forEach(function (dd) { if (dd !== except) closeMenu(dd); });
    }
    scopes.forEach(function (dd) {
        var t = dd.querySelector('.flt-dropdown-toggle');
        var m = dd.querySelector('.flt-dropdown-menu');
        if (t && m) t.addEventListener('click', function (ev) {
            ev.preventDefault();
            var willOpen = m.classList.contains('d-none');
            closeAll(dd);
            m.classList.toggle('d-none', !willOpen);
            t.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });
        Array.prototype.forEach.call(dd.querySelectorAll('.flt-option'), function (o) {
            o.addEventListener('click', function () {
                Array.prototype.forEach.call(dd.querySelectorAll('.flt-option'), function (x) {
                    x.classList.remove('is-active');
                    x.setAttribute('aria-selected', 'false');
                });
                o.classList.add('is-active');
                o.setAttribute('aria-selected', 'true');
                var val = o.getAttribute('data-value');
                if (t) {
                    t.setAttribute('data-value', val);
                    var lab = t.querySelector('.flt-dropdown-label');
                    if (lab) lab.textContent = o.textContent;
                    var hidId = t.getAttribute('data-hidden');
                    if (hidId) {
                        var hid = document.getElementById(hidId);
                        if (hid) {
                            hid.value = val;
                            try { hid.dispatchEvent(new Event('change', { bubbles: true })); } catch (e) { /* old browser */ }
                        }
                    }
                }
                closeAll(null);
            });
        });
    });
    document.addEventListener('click', function (ev) {
        var inside = scopes.some(function (dd) { return dd.contains(ev.target); });
        if (!inside) closeAll(null);
    });
    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape') closeAll(null);
    });
});
