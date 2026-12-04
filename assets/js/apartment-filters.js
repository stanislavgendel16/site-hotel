/* TOPTIME apartment catalog filters — client-side, no reload. Custom dropdowns. */
document.addEventListener('DOMContentLoaded', function () {
    var bar = document.getElementById('room-filters');
    var grid = document.getElementById('rooms-grid');
    if (!bar || !grid) return;
    var guests = document.getElementById('flt-guests');
    var bedrooms = document.getElementById('flt-bedrooms');
    var price = document.getElementById('flt-price');
    var floors = Array.prototype.slice.call(bar.querySelectorAll('.flt-floor'));
    var floorText = document.getElementById('flt-floor-text');
    var sauna = document.getElementById('flt-sauna');
    var balcony = document.getElementById('flt-balcony');
    var reset = document.getElementById('flt-reset');
    var count = document.getElementById('flt-count');
    var empty = document.getElementById('flt-empty');
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.room-col'));
    var total = cards.length;

    var lang = (document.documentElement.getAttribute('lang') || 'ru').slice(0, 2);
    function countText(n) {
        if (lang === 'de') return n + ' von ' + total;
        if (lang === 'en') return 'Showing ' + n + ' of ' + total;
        return 'Показано ' + n + ' из ' + total;
    }
    var FLOOR_TXT = {
        all: { ru: 'Все этажи', en: 'All floors', de: 'Alle Etagen' },
        one: { ru: 'Этаж', en: 'Floor', de: 'Etage' },
        many: { ru: 'Этажи', en: 'Floors', de: 'Etagen' }
    };
    function floorLabel() {
        var sel = floors.filter(function (c) { return c.checked; }).map(function (c) { return c.value; }).sort();
        var L = FLOOR_TXT.all[lang] ? lang : 'ru';
        if (!sel.length || sel.length === floors.length) return FLOOR_TXT.all[L];
        if (sel.length === 1) return FLOOR_TXT.one[L] + ' ' + sel[0];
        return FLOOR_TXT.many[L] + ' ' + sel.join(', ');
    }

    /* Generic custom dropdowns: toggle, single-select options, close-all. */
    var dropdowns = Array.prototype.slice.call(bar.querySelectorAll('[data-dropdown]'));
    function closeMenu(dd) {
        var m = dd.querySelector('.flt-dropdown-menu');
        var t = dd.querySelector('.flt-dropdown-toggle');
        if (m) m.classList.add('d-none');
        if (t) t.setAttribute('aria-expanded', 'false');
    }
    function closeAll(except) {
        dropdowns.forEach(function (dd) { if (dd !== except) closeMenu(dd); });
    }
    dropdowns.forEach(function (dd) {
        var t = dd.querySelector('.flt-dropdown-toggle');
        var m = dd.querySelector('.flt-dropdown-menu');
        if (t && m) t.addEventListener('click', function () {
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
                if (t) {
                    t.setAttribute('data-value', o.getAttribute('data-value'));
                    var lab = t.querySelector('.flt-dropdown-label');
                    if (lab) lab.textContent = o.textContent;
                }
                closeAll(null);
                apply();
            });
        });
    });
    document.addEventListener('click', function (ev) {
        if (!bar.contains(ev.target)) closeAll(null);
    });
    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape') closeAll(null);
    });

    function dropValue(el) {
        return el ? +(el.getAttribute('data-value') || 0) : 0;
    }

    function apply() {
        var minGuests = dropValue(guests);
        var minBed = dropValue(bedrooms);
        var maxPrice = dropValue(price);
        var needSauna = !!(sauna && sauna.checked);
        var needBalcony = !!(balcony && balcony.checked);
        var wantFloors = floors.filter(function (c) { return c.checked; }).map(function (c) { return c.value; });
        var shown = 0;
        cards.forEach(function (card) {
            var ok = true;
            if (minGuests && (+card.getAttribute('data-guests') || 0) < minGuests) ok = false;
            if (minBed && (+card.getAttribute('data-bedrooms') || 0) < minBed) ok = false;
            if (maxPrice && (+card.getAttribute('data-price') || 0) > maxPrice) ok = false;
            if (needSauna && card.getAttribute('data-sauna') !== '1') ok = false;
            if (needBalcony && card.getAttribute('data-balcony') !== '1') ok = false;
            if (wantFloors.length && wantFloors.indexOf(card.getAttribute('data-floor') || '0') === -1) ok = false;
            card.classList.toggle('d-none', !ok);
            if (ok) shown++;
        });
        if (floorText) floorText.textContent = floorLabel();
        if (count) count.textContent = countText(shown);
        if (empty) empty.classList.toggle('d-none', shown > 0);
    }

    ['change', 'input'].forEach(function (ev) { bar.addEventListener(ev, apply); });
    if (reset) reset.addEventListener('click', function () {
        [guests, bedrooms, price].forEach(function (t) {
            if (!t) return;
            t.setAttribute('data-value', '0');
            var dd = t.closest('[data-dropdown]');
            if (!dd) return;
            var opts = dd.querySelectorAll('.flt-option');
            Array.prototype.forEach.call(opts, function (x, i) {
                x.classList.toggle('is-active', i === 0);
                x.setAttribute('aria-selected', i === 0 ? 'true' : 'false');
            });
            var lab = t.querySelector('.flt-dropdown-label');
            if (lab && opts[0]) lab.textContent = opts[0].textContent;
        });
        floors.forEach(function (c) { c.checked = false; });
        if (sauna) sauna.checked = false;
        if (balcony) balcony.checked = false;
        closeAll(null);
        apply();
    });
    apply();
});
