/* TOPTIME apartment catalog filters — client-side, no reload. */
document.addEventListener('DOMContentLoaded', function () {
    var bar = document.getElementById('room-filters');
    var grid = document.getElementById('rooms-grid');
    if (!bar || !grid) return;
    var guests = document.getElementById('flt-guests');
    var bedrooms = document.getElementById('flt-bedrooms');
    var price = document.getElementById('flt-price');
    var sauna = document.getElementById('flt-sauna');
    var balcony = document.getElementById('flt-balcony');
    var floors = Array.prototype.slice.call(bar.querySelectorAll('.flt-floor'));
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

    function apply() {
        var minGuests = guests ? +guests.value : 0;
        var minBed = bedrooms ? +bedrooms.value : 0;
        var maxPrice = price ? +price.value : 0;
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
        if (count) count.textContent = countText(shown);
        if (empty) empty.classList.toggle('d-none', shown > 0);
    }

    ['change', 'input'].forEach(function (ev) { bar.addEventListener(ev, apply); });
    if (reset) reset.addEventListener('click', function () {
        if (guests) guests.value = '0';
        if (bedrooms) bedrooms.value = '0';
        if (price) price.value = '0';
        if (sauna) sauna.checked = false;
        if (balcony) balcony.checked = false;
        floors.forEach(function (c) { c.checked = false; });
        apply();
    });
    apply();
});
