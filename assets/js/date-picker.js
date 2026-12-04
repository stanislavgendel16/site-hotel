/* TOPTIME booking date picker — lightweight range calendar in site style.
 * Reusable range calendar: homepage widget + booking page form.
 * Language is read from form[data-lang] (ru/en/de). No dependencies. */
document.addEventListener('DOMContentLoaded', function () {
function initRangePicker(cfg) {
    var form = document.getElementById(cfg.form);
    var inn = document.getElementById(cfg.inn);
    var out = document.getElementById(cfg.out);
    var innD = document.getElementById(cfg.innD);
    var outD = document.getElementById(cfg.outD);
    var nights = cfg.nights ? document.getElementById(cfg.nights) : null;
    if (!form || !inn || !out || !innD || !outD) return;
    var lang = form.getAttribute('data-lang') || 'ru';
    if (['ru', 'en', 'de'].indexOf(lang) === -1) lang = 'ru';

    var L = {
        ru: {
            months: ['Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь', 'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'],
            monthsShort: ['янв', 'фев', 'мар', 'апр', 'мая', 'июн', 'июл', 'авг', 'сен', 'окт', 'ноя', 'дек'],
            days: ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'],
            firstDay: 1,
            clear: 'Очистить', done: 'Готово',
            pickIn: 'Выберите дату заезда', pickOut: 'Выберите дату выезда'
        },
        en: {
            months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
            monthsShort: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            days: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
            firstDay: 0,
            clear: 'Clear', done: 'Done',
            pickIn: 'Select check-in date', pickOut: 'Select check-out date'
        },
        de: {
            months: ['Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'],
            monthsShort: ['Jan', 'Feb', 'Mär', 'Apr', 'Mai', 'Jun', 'Jul', 'Aug', 'Sep', 'Okt', 'Nov', 'Dez'],
            days: ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'],
            firstDay: 1,
            clear: 'Löschen', done: 'Fertig',
            pickIn: 'Anreisedatum wählen', pickOut: 'Abreisedatum wählen'
        }
    }[lang];

    function pad(n) { return (n < 10 ? '0' : '') + n; }
    function isoOf(y, m, d) { return y + '-' + pad(m + 1) + '-' + pad(d); }
    function parseISO(s) {
        var p = String(s || '').split('-');
        if (p.length !== 3) return null;
        var d = new Date(+p[0], +p[1] - 1, +p[2]);
        return isNaN(d.getTime()) ? null : d;
    }
    function pretty(s) {
        var d = parseISO(s);
        if (!d) return '';
        var day = d.getDate(), mon = L.monthsShort[d.getMonth()], y = d.getFullYear();
        if (lang === 'en') return mon + ' ' + day + ', ' + y;
        if (lang === 'de') return day + '. ' + mon + ' ' + y;
        return day + ' ' + mon + ' ' + y;
    }
    function nightWord(n) {
        if (lang === 'de') return n === 1 ? 'Nacht' : 'Nächte';
        if (lang === 'en') return n === 1 ? 'night' : 'nights';
        if (n % 10 === 1 && n % 100 !== 11) return 'ночь';
        if (n % 10 >= 2 && n % 10 <= 4 && (n % 100 < 12 || n % 100 > 14)) return 'ночи';
        return 'ночей';
    }
    function diffNights(a, b) {
        var da = parseISO(a), db = parseISO(b);
        if (!da || !db) return 0;
        return Math.round((Date.UTC(db.getFullYear(), db.getMonth(), db.getDate()) -
            Date.UTC(da.getFullYear(), da.getMonth(), da.getDate())) / 86400000);
    }
    var today = new Date();
    var todayISO = isoOf(today.getFullYear(), today.getMonth(), today.getDate());
    var maxISO = isoOf(today.getFullYear() + 1, today.getMonth(), today.getDate());

    // ---- Nights counter (visible only when both dates are picked) ----
    function update() {
        if (nights) {
            if (inn.value && out.value) {
                var n = diffNights(inn.value, out.value);
                if (n > 0) {
                    nights.textContent = '· ' + n + ' ' + nightWord(n);
                    nights.classList.remove('d-none');
                    return;
                }
            }
            nights.classList.add('d-none');
        }
    }

    // ---- Calendar popup ----
    var cal = document.createElement('div');
    cal.className = 'bw-cal';
    cal.setAttribute('role', 'dialog');
    cal.setAttribute('aria-label', 'Calendar');
    cal.style.display = 'none';
    document.body.appendChild(cal);
    var backdrop = document.createElement('div');
    backdrop.className = 'bw-cal-backdrop';
    backdrop.style.display = 'none';
    document.body.appendChild(backdrop);

    var viewY = today.getFullYear(), viewM = today.getMonth();
    var target = 'inn'; // which field is being picked
    var previewEnd = null;
    var isOpen = false;
    var singleMonth = function () { return window.innerWidth < 720; };

    function monthCount() { return singleMonth() ? 1 : 2; }

    function render() {
        var html = '<div class="bw-cal-head"><span class="bw-cal-hint">' +
            (target === 'inn' ? L.pickIn : L.pickOut) + '</span></div>';
        html += '<div class="bw-cal-months">';
        for (var k = 0; k < monthCount(); k++) {
            var d = new Date(viewY, viewM + k, 1);
            html += renderMonth(d.getFullYear(), d.getMonth(), k === 0, k === monthCount() - 1);
        }
        html += '</div>';
        html += '<div class="bw-cal-foot"><button type="button" class="bw-cal-clear">' + L.clear +
            '</button><button type="button" class="bw-cal-done">' + L.done + '</button></div>';
        cal.innerHTML = html;
    }

    function renderMonth(y, m, showPrev, showNext) {
        var atStart = (y === today.getFullYear() && m === today.getMonth());
        var endLimit = new Date(today.getFullYear() + 1, today.getMonth(), 1);
        var atEnd = new Date(y, m, 1) >= new Date(endLimit.getFullYear(), endLimit.getMonth() - (monthCount() - 1), 1);
        var h = '<div class="bw-cal-month">';
        h += '<div class="bw-cal-mhead">';
        h += showPrev
            ? '<button type="button" class="bw-cal-nav" data-nav="-1" aria-label="‹"' + (atStart ? ' disabled' : '') + '><svg viewBox="0 0 24 24"><path d="M15 5.5 8.5 12l6.5 6.5"/></svg></button>'
            : '<span class="bw-cal-nav"></span>';
        h += '<span class="bw-cal-mname">' + L.months[m] + ' ' + y + '</span>';
        h += showNext
            ? '<button type="button" class="bw-cal-nav" data-nav="1" aria-label="›"' + (atEnd ? ' disabled' : '') + '><svg viewBox="0 0 24 24"><path d="M8.5 5.5l6.5 6.5-6.5 6.5"/></svg></button>'
            : '<span class="bw-cal-nav"></span>';
        h += '</div><div class="bw-cal-grid">';
        for (var i = 0; i < 7; i++) h += '<span class="bw-cal-dow">' + L.days[i] + '</span>';
        var first = (new Date(y, m, 1).getDay() - L.firstDay + 7) % 7;
        var days = new Date(y, m + 1, 0).getDate();
        for (var b = 0; b < first; b++) h += '<span class="bw-cal-empty"></span>';
        var s = inn.value, e = out.value || previewEnd;
        for (var dd = 1; dd <= days; dd++) {
            var iso = isoOf(y, m, dd);
            var cls = 'bw-cal-day';
            if (iso === todayISO) cls += ' is-today';
            if (iso < todayISO || iso > maxISO) {
                h += '<button type="button" class="' + cls + ' is-disabled" disabled>' + dd + '</button>';
                continue;
            }
            if (s && iso === s) cls += ' is-start';
            if (out.value && iso === out.value) cls += ' is-end';
            if (s && e && iso > s && iso < e) cls += ' in-range';
            if (!out.value && previewEnd && iso === previewEnd) cls += ' is-preview-end';
            h += '<button type="button" class="' + cls + '" data-iso="' + iso + '">' + dd + '</button>';
        }
        h += '</div></div>';
        return h;
    }

    function activeDisplay() { return target === 'inn' ? innD : outD; }

    function place() {
        var r = activeDisplay().getBoundingClientRect();
        cal.style.visibility = 'hidden';
        cal.style.display = 'block';
        var pw = cal.offsetWidth, ph = cal.offsetHeight;
        var x = r.left;
        if (x + pw > window.innerWidth - 12) x = window.innerWidth - pw - 12;
        if (x < 12) x = 12;
        var y = r.bottom + 10;
        if (y + ph > window.innerHeight - 12) y = Math.max(12, r.top - ph - 10);
        cal.style.left = x + 'px';
        cal.style.top = y + 'px';
        cal.style.visibility = '';
    }

    function open(which, anchorMonth) {
        target = which;
        previewEnd = null;
        var anchor = anchorMonth || (which === 'out' && inn.value) || null;
        var ad = parseISO(anchor);
        if (ad && isoOf(ad.getFullYear(), ad.getMonth(), 1) >= isoOf(today.getFullYear(), today.getMonth(), 1)) {
            viewY = ad.getFullYear();
            viewM = ad.getMonth();
        } else {
            viewY = today.getFullYear();
            viewM = today.getMonth();
        }
        render();
        backdrop.style.display = 'block';
        isOpen = true;
        place();
        (which === 'inn' ? innD : outD).classList.add('is-open');
    }

    function close() {
        cal.style.display = 'none';
        backdrop.style.display = 'none';
        isOpen = false;
        innD.classList.remove('is-open');
        outD.classList.remove('is-open');
    }

    function shake(el) {
        el.classList.remove('bw-shake');
        void el.offsetWidth;
        el.classList.add('bw-shake');
    }

    function pick(iso) {
        var s = inn.value, e = out.value;
        if (!s || (s && e) || iso <= s) {
            inn.value = iso;
            out.value = '';
            target = 'out';
        } else {
            out.value = iso;
        }
        innD.value = pretty(inn.value);
        outD.value = pretty(out.value);
        previewEnd = null;
        update();
        if (out.value) {
            close();
        } else {
            render();
            place();
        }
    }

    cal.addEventListener('click', function (ev) {
        var nav = ev.target.closest('[data-nav]');
        if (nav && !nav.disabled) {
            var d = new Date(viewY, viewM + (+nav.getAttribute('data-nav')), 1);
            viewY = d.getFullYear();
            viewM = d.getMonth();
            previewEnd = null;
            render();
            place();
            return;
        }
        var day = ev.target.closest('[data-iso]');
        if (day) { pick(day.getAttribute('data-iso')); return; }
        if (ev.target.closest('.bw-cal-clear')) {
            inn.value = '';
            out.value = '';
            innD.value = '';
            outD.value = '';
            previewEnd = null;
            target = 'inn';
            update();
            render();
            place();
            return;
        }
        if (ev.target.closest('.bw-cal-done')) { close(); }
    });

    cal.addEventListener('mouseover', function (ev) {
        var day = ev.target.closest('[data-iso]');
        var iso = day ? day.getAttribute('data-iso') : null;
        if (inn.value && !out.value && iso && iso > inn.value) {
            if (previewEnd !== iso) { previewEnd = iso; render(); }
        } else if (previewEnd !== null) {
            previewEnd = null;
            render();
        }
    });
    cal.addEventListener('mouseleave', function () {
        if (previewEnd !== null) { previewEnd = null; render(); }
    });

    backdrop.addEventListener('click', close);
    document.addEventListener('keydown', function (ev) {
        if (ev.key === 'Escape' && isOpen) close();
    });
    window.addEventListener('resize', function () { if (isOpen) { render(); place(); } });
    window.addEventListener('scroll', function () { if (isOpen) place(); }, { passive: true });

    function toggle(which) {
        var disp = which === 'inn' ? innD : outD;
        if (isOpen && target === which) {
            close();
            disp.blur();
        } else {
            open(which);
        }
    }
    innD.addEventListener('click', function () { toggle('inn'); });
    outD.addEventListener('click', function () { toggle('out'); });
    innD.addEventListener('keydown', function (ev) {
        if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); toggle('inn'); }
    });
    outD.addEventListener('keydown', function (ev) {
        if (ev.key === 'Enter' || ev.key === ' ') { ev.preventDefault(); toggle('out'); }
    });

    form.addEventListener('submit', function (ev) {
        if (!inn.value) {
            ev.preventDefault();
            open('inn');
            shake(innD);
        } else if (!out.value) {
            ev.preventDefault();
            open('out');
            shake(outD);
        }
    });

    update();
}
initRangePicker({ form: 'booking-widget-form', inn: 'bw-inn', out: 'bw-out', innD: 'bw-inn-display', outD: 'bw-out-display', nights: 'booking-nights' });
initRangePicker({ form: 'booking-stub', inn: 'bk-inn', out: 'bk-out', innD: 'bk-inn-display', outD: 'bk-out-display' });
});
