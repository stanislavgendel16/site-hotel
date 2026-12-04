/* TOPTIME stay quick-check — offline demo, Smoobu data later. */
document.addEventListener('DOMContentLoaded', function () {
    var box = document.getElementById('stay-check');
    if (!box) return;
    var start = document.getElementById('scStart');
    var result = document.getElementById('scResult');
    var form = document.getElementById('scForm');
    var input = document.getElementById('scCode');
    var err = document.getElementById('scError');
    var again = document.getElementById('scAgain');
    var importBtn = document.getElementById('scImport');
    var demoBtn = document.getElementById('scDemo');
    var lang = (document.documentElement.getAttribute('lang') || 'ru').slice(0, 2);
    if (['ru', 'en', 'de'].indexOf(lang) === -1) lang = 'ru';

    var STR = {
        err: {
            ru: 'Введите код из письма (минимум 4 символа).',
            en: 'Enter the code from the email (at least 4 characters).',
            de: 'Geben Sie den Code aus der E-Mail ein (mindestens 4 Zeichen).'
        },
        services: { ru: 'Парковка \u00B7 Wi-Fi', en: 'Parking \u00B7 Wi-Fi', de: 'Parkplatz \u00B7 WLAN' },
        locale: { ru: 'ru-RU', en: 'en-GB', de: 'de-DE' }
    };
    var APTS = [['Kiefer', 2], ['Alm', 1], ['Gipfel', 3], ['L\u00E4rche', 2], ['Zirbe', 1], ['Wildsee', 2]];

    function floorLabel(n) {
        if (lang === 'de') return n + '. Etage';
        if (lang === 'en') return 'Floor ' + n;
        return n + '-\u0439 \u044D\u0442\u0430\u0436';
    }
    function fmtDate(d) {
        try {
            return d.toLocaleDateString(STR.locale[lang], { weekday: 'short', day: 'numeric', month: 'short' });
        } catch (e) {
            return d.toLocaleDateString();
        }
    }
    // Demo stay: next Friday -> Sunday.
    function demoDates() {
        var now = new Date();
        var friday = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        var add = (5 - friday.getDay() + 7) % 7 || 7;
        friday.setDate(friday.getDate() + add);
        var sunday = new Date(friday.getFullYear(), friday.getMonth(), friday.getDate() + 2);
        return [fmtDate(friday), fmtDate(sunday)];
    }
    function showError() {
        if (!err) return;
        err.textContent = STR.err[lang];
        err.classList.remove('d-none');
        err.classList.remove('shake');
        void err.offsetWidth;
        err.classList.add('shake');
        if (input) input.focus();
    }
    function hideError() {
        if (!err) return;
        err.classList.add('d-none');
        err.textContent = '';
    }
    function verify(code) {
        code = (code || '').trim();
        if (code.length < 4) { showError(); return false; }
        hideError();
        var h = 0;
        for (var i = 0; i < code.length; i++) h += code.charCodeAt(i);
        var apt = APTS[h % APTS.length];
        var dates = demoDates();
        document.getElementById('scApt').textContent = apt[0] + ' \u00B7 ' + floorLabel(apt[1]);
        document.getElementById('scServices').textContent = STR.services[lang];
        document.getElementById('scIn').textContent = dates[0];
        document.getElementById('scOut').textContent = dates[1];
        start.classList.add('d-none');
        result.classList.remove('d-none');
        return true;
    }
    if (form) form.addEventListener('submit', function (ev) {
        ev.preventDefault();
        verify(input ? input.value : '');
    });
    if (again) again.addEventListener('click', function () {
        result.classList.add('d-none');
        start.classList.remove('d-none');
        hideError();
        if (input) { input.value = ''; input.focus(); }
    });
    if (importBtn) importBtn.addEventListener('click', function () {
        function fallback() {
            if (input) input.focus();
        }
        if (navigator.clipboard && navigator.clipboard.readText) {
            navigator.clipboard.readText().then(function (txt) {
                txt = (txt || '').trim();
                if (txt && input) {
                    input.value = txt.slice(0, 32);
                    verify(input.value);
                } else fallback();
            }).catch(fallback);
        } else fallback();
    });
    if (demoBtn) demoBtn.addEventListener('click', function () {
        if (input) input.value = demoBtn.textContent.trim();
        verify(input ? input.value : '');
    });
    // Letter link flow: stay.php?code=XXXX auto-checks.
    try {
        var params = new URLSearchParams(window.location.search);
        var preset = (params.get('code') || '').trim();
        if (preset && input) {
            input.value = preset.slice(0, 32);
            verify(input.value);
        }
    } catch (e) { /* URLSearchParams unavailable — ignore */ }
});
