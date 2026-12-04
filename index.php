<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';
require_once __DIR__ . '/includes/hero_slider.php';

// The homepage is selected in Admin → Pages. Keep the original homepage as fallback.
$homepageSlug = (string)getSetting('homepage_slug', 'home');
$homepageRoutes = [
    'apartments' => 'apartments.php',
    'hotel' => 'hotel.php',
    'guide' => 'guide.php',
    'services' => 'services.php',
    'stay' => 'stay.php',
    'contacts' => 'contacts.php',
    'booking' => 'booking.php',
];
if ($homepageSlug !== 'home') {
    if (isset($homepageRoutes[$homepageSlug])) {
        require __DIR__ . '/' . $homepageRoutes[$homepageSlug];
        exit;
    }
    if (preg_match('/^[a-z0-9-]{1,100}$/', $homepageSlug)) {
        $_GET['slug'] = $homepageSlug;
        require __DIR__ . '/page.php';
        exit;
    }
}
requirePublishedPage('home');

$currentPage = 'home';
$pageTitle = getSetting('site_name', 'TOPTIME') . ' · Reith bei Seefeld';
$pageDescription = t([
    'ru' => 'Апартаменты самозаселения в Тироле. 10 современных квартир в Reith bei Seefeld. Бронь онлайн 24/7.',
    'en' => 'Self check-in apartments in Tyrol. 10 modern apartments in Reith bei Seefeld. Book online 24/7.',
    'de' => 'Self-Check-in Apartments in Tirol. 10 moderne Wohnungen in Reith bei Seefeld. Online buchen 24/7.'
]);

// Rooms for the homepage slider: explicit admin selection first,
// featured rooms when the selection is empty.
$featuredRooms = [];
try {
    $sliderIds = json_decode((string)getSetting('home_slider_rooms', ''), true);
    $sliderIds = is_array($sliderIds) ? array_values(array_filter(array_map('intval', $sliderIds))) : [];
    if ($sliderIds) {
        $placeholders = implode(',', array_fill(0, count($sliderIds), '?'));
        $stmt = getDB()->prepare("SELECT * FROM rooms WHERE is_active = 1 AND id IN ($placeholders) ORDER BY FIELD(id, $placeholders)");
        $stmt->execute(array_merge($sliderIds, $sliderIds));
        $featuredRooms = $stmt->fetchAll();
    }
    if (!$featuredRooms) {
        $stmt = getDB()->query('SELECT * FROM rooms WHERE is_active = 1 AND is_featured = 1 ORDER BY sort_order');
        $featuredRooms = $stmt->fetchAll();
    }
} catch (Exception $e) {
    // fallback data if DB not connected
    $featuredRooms = [
        ['slug' => 'alm', 'name_ru' => 'Alm', 'name_en' => 'Alm', 'short_desc_ru' => 'Уютный апартамент с видом на горы', 'area' => 45, 'bedrooms' => 1, 'beds' => 3, 'max_guests' => 3, 'price_from' => 120],
        ['slug' => 'wetterstein', 'name_ru' => 'Wetterstein', 'name_en' => 'Wetterstein', 'short_desc_ru' => 'Премиум с сауной', 'area' => 75, 'bedrooms' => 2, 'beds' => 6, 'max_guests' => 6, 'price_from' => 220],
        ['slug' => 'deluxe', 'name_ru' => 'Deluxe Suite', 'name_en' => 'Deluxe Suite', 'short_desc_ru' => 'Люкс: 2 спальни, сауна', 'area' => 85, 'bedrooms' => 2, 'beds' => 6, 'max_guests' => 6, 'price_from' => 280],
    ];
}

// Hero slider (bundled hotel photos are used until custom ones are uploaded in admin).
$heroSlides = getHeroSlides();
$heroAutoplay = heroSliderAutoplay() ? '1' : '0';
$heroInterval = heroSliderInterval();
$isAdmin = !empty($_SESSION['admin_logged_in']);

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero with photo slider -->
<section class="hero hero-slider" data-autoplay="<?= e($heroAutoplay) ?>" data-interval="<?= (int)$heroInterval ?>">
    <?php if ($heroSlides): ?>
    <div class="hero-slides" aria-hidden="true">
        <?php foreach ($heroSlides as $i => $slide): ?>
        <div class="hero-slide<?= $i === 0 ? ' is-active' : '' ?>">
            <img src="<?= e(heroSlideUrl($slide['image'])) ?>"
                 alt="<?= e($slide['alt']) ?>"
                 <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="hero-overlay" aria-hidden="true"></div>

    <div class="container hero-container">
        <div class="hero-content col-lg-9">
            <div class="hero-kicker">
                <?= icon('pin') ?>
                <span data-inline-key="hero-kicker"><?= t(['ru'=>'Райт-бай-Зеефельд · Тироль, Австрия','en'=>'Reith bei Seefeld · Tyrol, Austria','de'=>'Reith bei Seefeld · Tirol, Österreich']) ?></span>
            </div>
            <h1 data-inline-key="hero-title">
                <?= t([
                    'ru' => 'Апартаменты<br>в сердце Тироля',
                    'en' => 'Apartments<br>in the heart of Tyrol',
                    'de' => 'Apartments<br>im Herzen Tirols'
                ]) ?>
            </h1>
            <p class="hero-lead" data-inline-key="hero-lead">
                <?= t([
                    'ru' => 'Одиннадцать современных апартаментов с полной кухней. Самостоятельное заселение в любое время. Тихий дом в Reith bei Seefeld — 20 минут до трасс и римской дороги Via Claudia Augusta.',
                    'en' => 'Eleven modern apartments with full kitchen. Self check-in any time. Quiet house in Reith bei Seefeld — 20 minutes to the slopes and the Roman road Via Claudia Augusta.',
                    'de' => 'Elf moderne Apartments mit voller Küche. Self-Check-in jederzeit. Ruhiges Haus in Reith bei Seefeld — 20 Minuten zu den Pisten und der Römerstraße Via Claudia Augusta.'
                ]) ?>
            </p>
            <a class="hero-discover" href="<?= url('apartments.php') ?>">
                <span><?= t(['ru'=>'Смотреть апартаменты','en'=>'Discover the apartments','de'=>'Apartments entdecken']) ?></span>
                <?= icon('arrow-down') ?>
            </a>
        </div>
    </div>

    <?php if (count($heroSlides) > 1): ?>
    <div class="hero-counter" role="group" aria-label="Slider">
        <button type="button" class="hero-arrow hero-prev" aria-label="←">‹</button>
        <span class="hero-current">01</span>
        <span class="hero-progress"><span class="hero-progress-bar"></span></span>
        <span class="hero-total"><?= str_pad((string)count($heroSlides), 2, '0', STR_PAD_LEFT) ?></span>
        <button type="button" class="hero-arrow hero-next" aria-label="→">›</button>
    </div>
    <?php elseif ($isAdmin): ?>
    <div class="hero-counter">
        <a class="hero-manage" href="<?= e(url('admin/slider.php')) ?>">
            <?= icon('images', 'me-1') ?><?= $heroSlides ? 'Управлять слайдером' : 'Добавить фото в слайдер' ?>
        </a>
    </div>
    <?php endif; ?>
</section>

<!-- Booking widget -->
<section class="booking-widget-section">
    <div class="container">
        <form class="booking-widget" action="<?= url('booking.php') ?>" method="get" id="booking-widget-form" data-lang="<?= e(currentLang()) ?>">
            <div class="bw-lead">
                <div class="bw-kicker"><?= t(['ru'=>'Ваш отдых в Альпах','en'=>'Your alpine escape','de'=>'Ihre Alpen-Auszeit']) ?></div>
                <div class="bw-title" data-inline-key="widget-title"><?= t(['ru'=>'Хорошие даты.<br>Великие горы.','en'=>'Good dates.<br>Great mountains.','de'=>'Schöne Tage.<br>Große Berge.']) ?></div>
                <div class="booking-nights d-none" id="booking-nights"></div>
            </div>
            <label class="bw-field">
                <span class="bw-label"><?= t(['ru'=>'Заезд','en'=>'Arrival','de'=>'Anreise']) ?></span>
                <input type="text" id="bw-inn-display" class="bw-control bw-date" readonly placeholder="<?= t(['ru'=>'Выберите дату','en'=>'Add date','de'=>'Datum wählen']) ?>">
                <input type="hidden" name="inn" id="bw-inn">
            </label>
            <label class="bw-field">
                <span class="bw-label"><?= t(['ru'=>'Выезд','en'=>'Departure','de'=>'Abreise']) ?></span>
                <input type="text" id="bw-out-display" class="bw-control bw-date" readonly placeholder="<?= t(['ru'=>'Выберите дату','en'=>'Add date','de'=>'Datum wählen']) ?>">
                <input type="hidden" name="out" id="bw-out">
            </label>
            <label class="bw-field">
                <span class="bw-label"><?= t(['ru'=>'Взрослые','en'=>'Adults','de'=>'Erwachsene']) ?></span>
                <input type="hidden" name="adults" id="bw-adults" value="2">
                <div class="flt-dropdown" data-dropdown="form">
                    <button type="button" class="flt-dropdown-toggle flt-dropdown-toggle--bare" data-hidden="bw-adults" data-value="2" aria-haspopup="listbox" aria-expanded="false">
                        <span class="flt-dropdown-label">2 <?= e(adultWord(2)) ?></span>
                    </button>
                    <div class="flt-dropdown-menu flt-dropdown-menu--scroll d-none" role="listbox">
                        <?php for ($i = 1; $i <= 8; $i++): ?>
                        <button type="button" role="option" data-value="<?= $i ?>" aria-selected="<?= $i === 2 ? 'true' : 'false' ?>" class="flt-option<?= $i === 2 ? ' is-active' : '' ?>"><?= $i ?> <?= e(adultWord($i)) ?></button>
                        <?php endfor; ?>
                    </div>
                </div>
            </label>
            <label class="bw-field">
                <span class="bw-label"><?= t(['ru'=>'Дети','en'=>'Children','de'=>'Kinder']) ?></span>
                <input type="hidden" name="children" id="bw-children" value="0">
                <div class="flt-dropdown" data-dropdown="form">
                    <button type="button" class="flt-dropdown-toggle flt-dropdown-toggle--bare" data-hidden="bw-children" data-value="0" aria-haspopup="listbox" aria-expanded="false">
                        <span class="flt-dropdown-label"><?= e(noChildrenLabel()) ?></span>
                    </button>
                    <div class="flt-dropdown-menu flt-dropdown-menu--scroll d-none" role="listbox">
                        <button type="button" role="option" data-value="0" aria-selected="true" class="flt-option is-active"><?= e(noChildrenLabel()) ?></button>
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                        <button type="button" role="option" data-value="<?= $i ?>" aria-selected="false" class="flt-option"><?= $i ?> <?= e(childWord($i)) ?></button>
                        <?php endfor; ?>
                    </div>
                </div>
            </label>
            <div class="bw-action">
                <button type="submit" class="bw-submit">
                    <span data-inline-key="widget-button"><?= t(['ru'=>'Проверить доступность','en'=>'Check availability','de'=>'Verfügbarkeit prüfen']) ?></span>
                    <?= icon('arrow-ur') ?>
                </button>
                <div class="bw-note"><?= t(['ru'=>'Бронируйте напрямую — лучшая цена.','en'=>'Book direct for the best available rate.','de'=>'Direkt buchen zum besten Preis.']) ?></div>
            </div>
        </form>
    </div>
</section>

<!-- Key / contactless arrival -->
<section class="section bg-sand key-section">
    <?php $keyAddress = getSetting('address', 'Leithener Dorfstraße 9, 6103 Reith bei Seefeld, Tirol, Austria'); $keyEmail = getSetting('email', 'info@toptime.at'); $keyPhone = getSetting('phone', ''); ?>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <p class="key-eyebrow" data-inline-key="key-eyebrow"><?= t(['ru'=>'Полезно знать','en'=>'Good to know','de'=>'Gut zu wissen']) ?></p>
            <p class="key-note" data-inline-key="key-note"><?= t(['ru'=>'Без ресепшена. Без спешки.','en'=>'No front desk. No rush.','de'=>'Kein Empfang. Keine Hetze.']) ?></p>
        </div>
        <div class="row g-4 g-lg-5">
            <div class="col-lg-5">
                <h2 class="key-title" data-inline-key="key-title"><?= t(['ru'=>'Ключ<br><em>уже ждёт.</em>','en'=>'The key is<br><em>already waiting.</em>','de'=>'Der Schlüssel<br><em>wartet schon.</em>']) ?></h2>
                <p class="key-lead" data-inline-key="key-lead"><?= t(['ru'=>'Приезжайте в любое время, днём или ночью. Всё — от брони до выезда — оформляется онлайн.','en'=>'Arrive any time, day or night. Your stay is handled online, from booking to the moment you head home.','de'=>'Kommen Sie jederzeit, Tag und Nacht. Alles — von der Buchung bis zur Abreise — läuft online.']) ?></p>
                <a href="<?= url('stay.php') ?>" class="key-link" data-inline-key="key-link"><?= t(['ru'=>'Как устроен заезд','en'=>'How check-in works','de'=>'So funktioniert die Anreise']) ?> <?= icon('arrow-ur') ?></a>
            </div>
            <div class="col-lg-7">
                <div class="key-grid">
                    <div class="key-cell key-adv">
                        <div class="key-adv-icon"><?= icon('key') ?></div>
                        <h3 class="key-adv-title" data-inline-key="adv-1-title"><?= t(['ru'=>'Самозаселение 24/7','en'=>'Self check-in 24/7','de'=>'Self-Check-in 24/7']) ?></h3>
                        <p class="key-adv-text" data-inline-key="adv-1-text"><?= t(['ru'=>'Никаких стоек и очередей. Ключи, инструкции и поддержка — через телефон.','en'=>'No desks, no queues. Keys, instructions and support via phone.','de'=>'Keine Schalter, keine Schlangen. Schlüssel, Anleitungen und Support per Telefon.']) ?></p>
                    </div>
                    <div class="key-cell key-adv">
                        <div class="key-adv-icon"><?= icon('coffee') ?></div>
                        <h3 class="key-adv-title" data-inline-key="adv-2-title"><?= t(['ru'=>'Как дома','en'=>'Like home','de'=>'Wie zu Hause']) ?></h3>
                        <p class="key-adv-text" data-inline-key="adv-2-text"><?= t(['ru'=>'Полная кухня, посуда, кофемашина, холодильник. Всё для комфортной жизни.','en'=>'Full kitchen, dishes, coffee machine, fridge. Everything for comfortable living.','de'=>'Volle Küche, Geschirr, Kaffeemaschine, Kühlschrank. Alles für angenehmes Wohnen.']) ?></p>
                    </div>
                    <div class="key-cell key-adv">
                        <div class="key-adv-icon"><?= icon('mountain') ?></div>
                        <h3 class="key-adv-title" data-inline-key="adv-3-title"><?= t(['ru'=>'Горы рядом','en'=>'Mountains nearby','de'=>'Berge in der Nähe']) ?></h3>
                        <p class="key-adv-text" data-inline-key="adv-3-text"><?= t(['ru'=>'Трассы Зеефельда и Via Claudia Augusta — близко. Тихо, но рядом со всем.','en'=>'Seefeld slopes and Via Claudia Augusta close by. Quiet, yet close to everything.','de'=>'Seefelder Pisten und Via Claudia Augusta ganz nah. Ruhig, aber nah an allem.']) ?></p>
                    </div>
                    <div class="key-cell key-adv">
                        <div class="key-adv-icon"><?= icon('wifi') ?></div>
                        <h3 class="key-adv-title" data-inline-key="adv-4-title"><?= t(['ru'=>'Всё продумано','en'=>'Thought through','de'=>'Durchdacht']) ?></h3>
                        <p class="key-adv-text" data-inline-key="adv-4-text"><?= t(['ru'=>'Быстрый Wi-Fi, стиральная машина и мелочи, о которых уже позаботились.','en'=>'Fast Wi-Fi, washing machine and details already taken care of.','de'=>'Schnelles WLAN, Waschmaschine und Details, an die schon gedacht wurde.']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($featuredRooms): ?>
<!-- Featured Apartments -->
<section class="section">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
            <div>
                <h2 class="section-title" data-inline-key="rooms-title"><?= t(['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments']) ?></h2>
                <p class="section-subtitle mb-0" data-inline-key="rooms-sub">
                    <?= t(['ru'=>'Одиннадцать одинаково комфортных апартаментов. Отличаются площадью и планировкой.','en'=>'Eleven equally comfortable apartments. Differ in size and layout.','de'=>'Elf gleich komfortable Apartments. Unterschiedliche Größe und Grundriss.']) ?>
                </p>
            </div>
            <a href="<?= url('apartments.php') ?>" class="btn btn-outline-dark mt-3 mt-md-0" data-inline-key="rooms-all">
                <?= t(['ru'=>'Все апартаменты','en'=>'All apartments','de'=>'Alle Apartments']) ?>
                <?= icon('arrow-right', 'ms-1') ?>
            </a>
        </div>

        <div class="room-slider-wrap">
            <div class="room-slider" id="homeRoomSlider" data-no-inline-edit title="Карточки правятся в Админка → Апартаменты; состав — в Настройки → Слайдер главной">
                <?php foreach ($featuredRooms as $room): ?>
                <div class="room-slide">
                <a href="<?= url('apartment.php?slug=' . urlencode($room['slug'])) ?>" class="text-decoration-none text-dark">
                    <div class="room-card">
                        <div class="room-card-img img-placeholder">
                            <?php $cardImg = roomMainImageUrl($room); ?>
                            <?php if ($cardImg): ?>
                            <img src="<?= e($cardImg) ?>" alt="<?= e($room['name_ru']) ?>" class="w-100 h-100" style="object-fit:cover" loading="lazy">
                            <?php else: ?>
                            <span><?= e(t(['ru'=>$room['name_ru'],'en'=>$room['name_en'] ?? $room['name_ru']])) ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="room-card-body">
                            <h3 class="room-card-title">
                                <?= e(t(['ru'=>$room['name_ru'],'en'=>$room['name_en'] ?? $room['name_ru']])) ?>
                            </h3>
                            <p class="text-muted small mb-3">
                                <?= e($room['short_desc_ru'] ?? '') ?>
                            </p>
                            <?php $bedCount = (int)($room['beds'] ?? $room['max_guests']); ?>
                            <div class="room-meta mb-3">
                                <span><?= icon('area') ?> <?= (int)$room['area'] ?> м²</span>
                                <span><?= icon('bed') ?> <?= $bedCount ?> <?= e(bedWord($bedCount)) ?></span>
                                <span><?= icon('users') ?> <?= (int)$room['max_guests'] ?> <?= e(guestWord((int)$room['max_guests'])) ?></span>
                                <?php if ((int)($room['floor'] ?? 0) > 0): ?>
                                <span><?= icon('layers') ?> <?= e(floorLabel((int)$room['floor'])) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="room-price">
                                    от €<?= number_format((float)$room['price_from'], 0) ?>
                                    <small class="text-muted fw-normal fs-6">/ <?= t(['ru'=>'ночь','en'=>'night','de'=>'Nacht']) ?></small>
                                </div>
                                <span class="btn btn-outline-dark btn-sm"><?= t(['ru'=>'Подробнее','en'=>'Details','de'=>'Details']) ?> <?= icon('arrow-right', 'ms-1') ?></span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
                <?php endforeach; ?>
            </div>
            <button type="button" class="room-slider-arrow prev" data-target="homeRoomSlider" data-dir="-1" aria-label="<?= e(t(['ru'=>'Назад','en'=>'Previous','de'=>'Zurück'])) ?>"><?= icon('arrow-left') ?></button>
            <button type="button" class="room-slider-arrow next" data-target="homeRoomSlider" data-dir="1" aria-label="<?= e(t(['ru'=>'Далее','en'=>'Next','de'=>'Weiter'])) ?>"><?= icon('arrow-right') ?></button>
            <div class="room-slider-dots" role="tablist" aria-label="<?= e(t(['ru'=>'Слайды апартаментов','en'=>'Apartment slides','de'=>'Apartment-Folien'])) ?>" data-page-label="<?= e(t(['ru'=>'Экран','en'=>'Screen','de'=>'Seite'])) ?>">
                <!-- Dots are built by JS: one per scroll page (carousel style). -->
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
<script>
/* Homepage sliders (rooms + guide). Runs on DOMContentLoaded so EVERY
   .room-slider on the page is initialized, no matter where its markup sits. */
document.addEventListener('DOMContentLoaded', function () {
    var sliders = document.querySelectorAll('.room-slider');
    sliders.forEach(function (slider) {
        var wrap = slider.closest('.room-slider-wrap');
        var slides = Array.prototype.slice.call(slider.querySelectorAll('.room-slide'));
        if (slides.length < 2) return;
        // Measured stride (slide + real gap): immune to root font-size/zoom drift,
        // so arrows always land exactly on the next snap point.
        var stride = slides[1].offsetLeft - slides[0].offsetLeft;
        if (!(stride > 0)) stride = 320;
        // Arrow buttons
        if (wrap) {
            wrap.querySelectorAll('.room-slider-arrow').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    slider.scrollBy({left: stride * parseInt(btn.getAttribute('data-dir'), 10), behavior: 'smooth'});
                });
            });
        }
        // Edge fades depending on scroll position
        function updateFades() {
            if (!wrap) return;
            wrap.classList.toggle('can-left', slider.scrollLeft > 8);
            wrap.classList.toggle('can-right', slider.scrollLeft < slider.scrollWidth - slider.clientWidth - 8);
        }
        var ticking = false;
        slider.addEventListener('scroll', function () {
            if (ticking) return;
            ticking = true;
            requestAnimationFrame(function () { updateFades(); updateDots(); ticking = false; });
        }, {passive: true});
        updateFades();
        // Dot indicators: one per scroll page (carousel style), built from real metrics.
        var dotsWrap = wrap ? wrap.querySelector('.room-slider-dots') : null;
        var pageLabel = dotsWrap ? (dotsWrap.getAttribute('data-page-label') || 'Page') : 'Page';
        var pages = [0];
        var dots = [];
        function buildDots() {
            if (!dotsWrap) return;
            var max = slider.scrollWidth - slider.clientWidth;
            pages = [0];
            if (max > 8) {
                var pos = slider.clientWidth;
                while (pos < max - 8) { pages.push(pos); pos += slider.clientWidth; }
                pages.push(max);
            }
            if (pages.length < 2) { dotsWrap.style.display = 'none'; dots = []; return; }
            dotsWrap.style.display = '';
            dotsWrap.innerHTML = '';
            dots = pages.map(function (p, i) {
                var b = document.createElement('button');
                b.type = 'button';
                b.setAttribute('role', 'tab');
                b.setAttribute('aria-label', pageLabel + ' ' + (i + 1));
                b.addEventListener('click', function () {
                    slider.scrollTo({left: p, behavior: 'smooth'});
                });
                dotsWrap.appendChild(b);
                return b;
            });
            updateDots();
        }
        function updateDots() {
            if (!dots.length) return;
            var cur = slider.scrollLeft, best = 0, bestD = 1e9;
            pages.forEach(function (p, i) {
                var d = Math.abs(p - cur);
                if (d < bestD) { bestD = d; best = i; }
            });
            dots.forEach(function (dt, i) { dt.classList.toggle('active', i === best); });
        }
        buildDots();
        slider._rebuildDots = buildDots;
        // Drag to scroll with held mouse button (touch uses native swipe);
        // link clicks after a real drag are suppressed.
        var down = false, startX = 0, startScroll = 0, dragged = false;
        slider.addEventListener('pointerdown', function (ev) {
            if (ev.pointerType !== 'mouse' || ev.button !== 0) return;
            down = true; dragged = false;
            startX = ev.clientX; startScroll = slider.scrollLeft;
            slider.classList.add('is-dragging');
        });
        window.addEventListener('pointermove', function (ev) {
            if (!down) return;
            var dx = ev.clientX - startX;
            if (Math.abs(dx) > 6) dragged = true;
            slider.scrollLeft = startScroll - dx;
        });
        function stopDrag() { down = false; slider.classList.remove('is-dragging'); }
        window.addEventListener('pointerup', stopDrag);
        window.addEventListener('pointercancel', stopDrag);
        slider.addEventListener('dragstart', function (ev) { ev.preventDefault(); });
        slider.addEventListener('click', function (ev) {
            if (dragged) { ev.preventDefault(); ev.stopPropagation(); dragged = false; }
        }, true);
        // One-time nudge hint when the slider first scrolls into view
        var hinted = false;
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                if (hinted || !entries[0].isIntersecting) return;
                hinted = true; io.disconnect();
                if (slider.scrollWidth <= slider.clientWidth + 8) return;
                slider.scrollBy({left: 72, behavior: 'smooth'});
                setTimeout(function () { slider.scrollBy({left: -72, behavior: 'smooth'}); }, 450);
            }, {threshold: 0.4});
            io.observe(slider);
        }
    });
    function rebuildAllDots() {
        document.querySelectorAll('.room-slider').forEach(function (s) {
            if (typeof s._rebuildDots === 'function') s._rebuildDots();
        });
    }
    var resizeTimer = null;
    window.addEventListener('resize', function () {
        if (resizeTimer) clearTimeout(resizeTimer);
        resizeTimer = setTimeout(rebuildAllDots, 150);
    });
    window.addEventListener('load', rebuildAllDots);
    if (window.console && console.info) console.info('[sliders] initialized: ' + sliders.length);
});
</script>

<!-- Check-in steps -->
<section class="section steps-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <p class="steps-eyebrow" data-inline-key="steps-eyebrow"><?= t(['ru'=>'Как проходит заезд','en'=>'How check-in works','de'=>'So läuft die Anreise']) ?></p>
            <p class="steps-note" data-inline-key="steps-note"><?= t(['ru'=>'От брони до ключей','en'=>'From booking to keys','de'=>'Von der Buchung zum Schlüssel']) ?></p>
        </div>
        <div class="row g-4 align-items-end mb-5">
            <div class="col-lg-7">
                <h2 class="steps-title" data-inline-key="steps-title"><?= t(['ru'=>'Четыре шага,<br>и вы внутри.','en'=>"Four steps,<br>and you're in.",'de'=>'Vier Schritte,<br>und Sie sind drin.']) ?></h2>
            </div>
            <div class="col-lg-5">
                <p class="steps-intro" data-inline-key="steps-intro"><?= t(['ru'=>'Без звонков, очередей и «подождите администратора». Всё честно расписано заранее — сюрпризов не будет.','en'=>'No calls, queues or “please wait for the manager”. Everything is laid out honestly in advance — no surprises.','de'=>'Keine Anrufe, keine Schlangen, kein „warten Sie bitte“. Alles ist vorab ehrlich erklärt — keine Überraschungen.']) ?></p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="steps-photo">
                    <img src="<?= e(url('assets/img/hotel/common/hall-3.jpg')) ?>" alt="<?= e(t(['ru'=>'Стойка TOPTIME','en'=>'TOPTIME reception','de'=>'TOPTIME-Rezeption'])) ?>" loading="lazy">
                    <span class="steps-photo-cap">TOPTIME · Reith bei Seefeld</span>
                    <span class="steps-photo-cap right">24 / 7</span>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="steps-panel">
                    <div class="steps-grid">
                        <div class="step-card">
                            <span class="steps-num" aria-hidden="true">01</span>
                            <h3 data-inline-key="step-1-title"><?= t(['ru'=>'Даты','en'=>'Dates','de'=>'Termine']) ?></h3>
                            <p data-inline-key="step-1-text"><?= t(['ru'=>'Выбираете квартиру и ночи — цена видна сразу. Календарь общий для сайта и Booking.com, накладок не бывает.','en'=>'Pick your apartment and nights — the price shows up right away. One calendar for the website and Booking.com, so double bookings never happen.','de'=>'Apartment und Nächte wählen — der Preis steht sofort da. Ein Kalender für Website und Booking.com, Doppelbuchungen gibt es nicht.']) ?></p>
                        </div>
                        <div class="step-card">
                            <span class="steps-num" aria-hidden="true">02</span>
                            <h3 data-inline-key="step-2-title"><?= t(['ru'=>'Оплата','en'=>'Payment','de'=>'Zahlung']) ?></h3>
                            <p data-inline-key="step-2-text"><?= t(['ru'=>'Подтверждение и счёт приходят на почту из системы бронирования. Сайт карту не трогает.','en'=>'Confirmation and invoice arrive by email from the booking system. The website never touches your card.','de'=>'Bestätigung und Rechnung kommen per E-Mail aus dem Buchungssystem. Die Website rührt Ihre Karte nicht an.']) ?></p>
                        </div>
                        <div class="step-card">
                            <span class="steps-num" aria-hidden="true">03</span>
                            <h3 data-inline-key="step-3-title"><?= t(['ru'=>'Код','en'=>'Code','de'=>'Code']) ?></h3>
                            <p data-inline-key="step-3-text"><?= t(['ru'=>'Накануне приезда приходит письмо: двор, дверь, квартира — и правила дома про мусор и тишину. Заезд и выезд — когда удобно вам.','en'=>'The day before arrival you get an email: the yard, the door, the apartment — plus house rules on trash and quiet hours. Come and go whenever suits you.','de'=>'Am Tag vor der Anreise kommt eine E-Mail: Hof, Tür, Apartment — plus Hausregeln zu Müll und Ruhezeiten. Kommen und gehen Sie, wann es Ihnen passt.']) ?></p>
                        </div>
                        <div class="step-card">
                            <span class="steps-num" aria-hidden="true">04</span>
                            <h3 data-inline-key="step-4-title"><?= t(['ru'=>'Отзыв','en'=>'Review','de'=>'Bewertung']) ?></h3>
                            <p data-inline-key="step-4-text"><?= t(['ru'=>'После выезда система попросит пару слов о поездке. Самые живые отзывы публикуем на сайте.','en'=>'After check-out the system asks for a few words about your trip. The liveliest reviews get published here.','de'=>'Nach der Abreise bittet das System um ein paar Worte zu Ihrer Reise. Die lebendigsten Bewertungen veröffentlichen wir hier.']) ?></p>
                        </div>
                    </div>
                    <div class="steps-foot">
                        <p class="steps-foot-note" data-inline-key="steps-foot-note"><?= t(['ru'=>'Заезд и выезд — круглосуточно, без звонков.','en'=>'Check-in and check-out around the clock, no calls needed.','de'=>'An- und Abreise rund um die Uhr, ganz ohne Anrufe.']) ?></p>
                        <a href="<?= url('stay.php') ?>" class="steps-link" data-inline-key="steps-btn"><?= t(['ru'=>'Как устроен заезд','en'=>'How check-in works','de'=>'So funktioniert die Anreise']) ?> <?= icon('arrow-right') ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Statement + contacts -->
<section class="section statement-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <p class="statement-eyebrow" data-inline-key="st-eyebrow"><?= t(['ru'=>'Более человечное гостеприимство','en'=>'A more human kind of hospitality','de'=>'Menschlichere Gastfreundschaft']) ?></p>
            <p class="statement-note" data-inline-key="st-note"><?= t(['ru'=>'Райт-бай-Зеефельд · Тироль','en'=>'Reith bei Seefeld · Tyrol','de'=>'Reith bei Seefeld · Tirol']) ?></p>
        </div>
        <h2 class="statement-title" data-inline-key="st-title"><?= t(['ru'=>'Меньше заселения.<br><em>Больше гор.</em>','en'=>'Less check-in.<br><em>More check out there.</em>','de'=>'Weniger Check-in.<br><em>Mehr Draußen.</em>']) ?></h2>
        <p class="statement-text" data-inline-key="st-text"><?= t(['ru'=>'Никаких стоек, звонков и формальностей. Своя кухня, свои ключи, свои планы — а за окном Тироль.','en'=>'No desks, no calls, no formalities. Your own kitchen, your own keys, your own plans — with Tyrol outside the window.','de'=>'Keine Schalter, keine Anrufe, keine Formalitäten. Eigene Küche, eigene Schlüssel, eigene Pläne — und draußen Tirol.']) ?></p>
        <div class="contact-grid">
            <div class="key-cell">
                <p class="key-cell-label"><?= t(['ru'=>'Наш адрес','en'=>'Our address','de'=>'Unsere Adresse']) ?></p>
                <p class="key-cell-text"><?= e((string)($keyAddress ?? '')) ?></p>
                <a class="key-cell-link" href="https://www.google.com/maps/search/?api=1&query=<?= urlencode((string)($keyAddress ?? '')) ?>" target="_blank" rel="noopener"><?= t(['ru'=>'Открыть в картах','en'=>'Open in maps','de'=>'In Maps öffnen']) ?> <?= icon('arrow-ur') ?></a>
            </div>
            <div class="key-cell">
                <p class="key-cell-label"><?= t(['ru'=>'Почта','en'=>'Email','de'=>'E-Mail']) ?></p>
                <?php if (!empty($keyEmail)): ?>
                <p class="key-cell-text"><a href="mailto:<?= e($keyEmail) ?>"><?= e($keyEmail) ?></a></p>
                <?php else: ?>
                <p class="key-cell-text text-muted">—</p>
                <?php endif; ?>
            </div>
            <div class="key-cell">
                <p class="key-cell-label"><?= t(['ru'=>'Телефон','en'=>'Phone','de'=>'Telefon']) ?></p>
                <?php if (!empty($keyPhone)): ?>
                <p class="key-cell-text"><a href="tel:<?= e((string)preg_replace('/[^+0-9]/', '', $keyPhone)) ?>"><?= e($keyPhone) ?></a></p>
                <?php else: ?>
                <p class="key-cell-text text-muted">—</p>
                <?php endif; ?>
            </div>
            <div class="key-cell">
                <p class="key-cell-label"><?= t(['ru'=>'Мессенджеры','en'=>'Messengers','de'=>'Messenger']) ?></p>
                <?php $waDigits = (string)preg_replace('/[^0-9]/', '', (string)($keyPhone ?? '')); ?>
                <?php if ($waDigits !== ''): ?>
                <p class="key-cell-text"><a href="https://wa.me/<?= e($waDigits) ?>" target="_blank" rel="noopener">WhatsApp</a></p>
                <a class="key-cell-link" href="https://wa.me/<?= e($waDigits) ?>?text=<?= urlencode(t(['ru'=>'Здравствуйте! Вопрос про бронирование.','en'=>'Hello! A question about booking.','de'=>'Hallo! Eine Frage zur Buchung.'])) ?>" target="_blank" rel="noopener"><?= t(['ru'=>'Написать нам','en'=>'Message us','de'=>'Uns schreiben']) ?> <?= icon('arrow-ur') ?></a>
                <?php else: ?>
                <p class="key-cell-text text-muted">—</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- The house -->
<section class="section bg-sand" id="the-house">
    <div class="container">
        <div class="mb-5">
            <p class="house-kicker" data-inline-key="house-kicker"><?= t(['ru'=>'Отель','en'=>'The hotel','de'=>'Das Hotel']) ?></p>
            <h2 class="section-title" data-inline-key="house-title"><?= t(['ru'=>'Инновационный отель в Альпах','en'=>'An innovative hotel in the Alps','de'=>'Ein innovatives Hotel in den Alpen']) ?></h2>
            <p class="section-subtitle mb-0" data-inline-key="house-sub">
                <?= t([
                    'ru' => 'Светлые апартаменты с полной кухней и гостиной, тёплое дерево в отделке — и общая игровая комната для вечеров после дня в горах.',
                    'en' => 'Bright apartments with a full kitchen and living room, warm wood finishes — and a shared games room for evenings after a day in the mountains.',
                    'de' => 'Helle Apartments mit Vollküche und Wohnzimmer, warme Holzoptik — und ein gemeinsamer Spielraum für Abende nach einem Tag in den Bergen.'
                ]) ?>
            </p>
        </div>
        <div class="house-grid">
            <figure class="house-item house-main" data-inline-image="house-exterior">
                <img src="<?= e(url('assets/img/hotel/exterior.jpg')) ?>" alt="<?= t(['ru'=>'Дом в Райте у Зеефельда','en'=>'The house in Reith','de'=>'Das Haus in Reith']) ?>" loading="lazy">
                <figcaption data-inline-key="house-cap-1"><?= t(['ru'=>'Дом в Райте у Зеефельда','en'=>'The house in Reith','de'=>'Das Haus in Reith']) ?></figcaption>
            </figure>
            <figure class="house-item" data-inline-image="house-living">
                <img src="<?= e(url('assets/img/hotel/living.jpg')) ?>" alt="<?= t(['ru'=>'Гостиная','en'=>'Living room','de'=>'Wohnzimmer']) ?>" loading="lazy">
                <figcaption data-inline-key="house-cap-2"><?= t(['ru'=>'Гостиная','en'=>'Living room','de'=>'Wohnzimmer']) ?></figcaption>
            </figure>
            <figure class="house-item" data-inline-image="house-kitchen">
                <img src="<?= e(url('assets/img/hotel/kitchen.jpg')) ?>" alt="<?= t(['ru'=>'Кухня в каждом апартаменте','en'=>'Kitchen in every apartment','de'=>'Küche in jedem Apartment']) ?>" loading="lazy">
                <figcaption data-inline-key="house-cap-3"><?= t(['ru'=>'Кухня в каждом апартаменте','en'=>'Kitchen in every apartment','de'=>'Küche in jedem Apartment']) ?></figcaption>
            </figure>
            <figure class="house-item" data-inline-image="house-stair">
                <img src="<?= e(url('assets/img/hotel/stair.jpg')) ?>" alt="<?= t(['ru'=>'Лестница','en'=>'Staircase','de'=>'Treppe']) ?>" loading="lazy">
                <figcaption data-inline-key="house-cap-4"><?= t(['ru'=>'Лестница','en'=>'Staircase','de'=>'Treppe']) ?></figcaption>
            </figure>
            <figure class="house-item" data-inline-image="house-games">
                <img src="<?= e(url('assets/img/hotel/games.jpg')) ?>" alt="<?= t(['ru'=>'Игровая комната','en'=>'Games room','de'=>'Spielzimmer']) ?>" loading="lazy">
                <figcaption data-inline-key="house-cap-5"><?= t(['ru'=>'Игровая комната','en'=>'Games room','de'=>'Spielzimmer']) ?></figcaption>
            </figure>
        </div>
        <div class="mt-4">
            <a href="<?= url('hotel.php') ?>" class="btn btn-outline-dark" data-inline-key="house-more">
                <?= t(['ru'=>'Подробнее об отеле','en'=>'More about the hotel','de'=>'Mehr über das Hotel']) ?>
                <?= icon('arrow-right', 'ms-1') ?>
            </a>
        </div>
    </div>
</section>

<!-- Guide teaser -->
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <h2 class="section-title" data-inline-key="guide-title">
                    <?= t(['ru'=>'Помощь путешественнику','en'=>'Traveller\'s guide','de'=>'Reiseführer']) ?>
                </h2>
                <p class="section-subtitle mb-4" data-inline-key="guide-sub">
                    <?= t([
                        'ru' => 'Маршруты, озёра, трассы и римская дорога. Мы собрали самое важное о регионе, чтобы вы тратили время на впечатления, а не на поиск информации.',
                        'en' => 'Routes, lakes, slopes and the Roman road. We collected the essentials so you spend time on experiences, not searching for information.',
                        'de' => 'Routen, Seen, Pisten und die Römerstraße. Wir haben das Wichtigste gesammelt, damit Sie Zeit für Erlebnisse haben.'
                    ]) ?>
                </p>
                <a href="<?= url('guide.php') ?>" class="btn btn-dark" data-inline-key="guide-button">
                    <?= t(['ru'=>'Открыть путеводитель','en'=>'Open the guide','de'=>'Reiseführer öffnen']) ?>
                </a>
            </div>
            <div class="col-lg-7">
                <div class="room-slider-wrap">
                    <div class="room-slider" id="guideSlider" data-no-inline-edit title="Посты правятся в Админка → Путеводитель">
                        <div class="room-slide guide-slide">
                            <a href="<?= url('guide-post.php?slug=via-claudia-augusta') ?>" class="guide-card" data-inline-image="guide-via-claudia">
                                <img src="<?= e(url('assets/img/guide/cycle.jpg')) ?>" alt="Via Claudia Augusta" loading="lazy" draggable="false">
                                <div class="guide-card-content">
                                    <h5 class="mb-1">Via Claudia Augusta</h5>
                                    <small class="opacity-75"><?= t(['ru'=>'Веломаршрут','en'=>'Cycling route','de'=>'Radweg']) ?></small>
                                </div>
                            </a>
                        </div>
                        <div class="room-slide guide-slide">
                            <a href="<?= url('guide-post.php?slug=skiing-nearby') ?>" class="guide-card" data-inline-image="guide-ski">
                                <img src="<?= e(url('assets/img/guide/ski.jpg')) ?>" alt="<?= e(t(['ru'=>'Лыжи рядом','en'=>'Skiing nearby','de'=>'Ski in der Nähe'])) ?>" loading="lazy" draggable="false">
                                <div class="guide-card-content">
                                    <h5 class="mb-1"><?= t(['ru'=>'Лыжи рядом','en'=>'Skiing nearby','de'=>'Ski in der Nähe']) ?></h5>
                                    <small class="opacity-75">600+ км трасс</small>
                                </div>
                            </a>
                        </div>
                        <div class="room-slide guide-slide">
                            <a href="<?= url('guide-post.php?slug=hiking-paths') ?>" class="guide-card" data-inline-image="guide-trails">
                                <img src="<?= e(url('assets/img/guide/hike.jpg')) ?>" alt="<?= e(t(['ru'=>'Тропы над Зеефельдом','en'=>'Trails above Seefeld','de'=>'Wege über Seefeld'])) ?>" loading="lazy" draggable="false">
                                <div class="guide-card-content">
                                    <h5 class="mb-1"><?= t(['ru'=>'Тропы над Зеефельдом','en'=>'Trails above Seefeld','de'=>'Wege über Seefeld']) ?></h5>
                                    <small class="opacity-75"><?= t(['ru'=>'Тропы','en'=>'Hiking','de'=>'Wandern']) ?></small>
                                </div>
                            </a>
                        </div>
                        <div class="room-slide guide-slide">
                            <a href="<?= url('guide-post.php?slug=seefeld-nearby') ?>" class="guide-card" data-inline-image="guide-seefeld">
                                <img src="<?= e(url('assets/img/guide/seefeld.jpg')) ?>" alt="<?= e(t(['ru'=>'Зеефельд рядом','en'=>'Seefeld nearby','de'=>'Seefeld in der Nähe'])) ?>" loading="lazy" draggable="false">
                                <div class="guide-card-content">
                                    <h5 class="mb-1"><?= t(['ru'=>'Зеефельд рядом','en'=>'Seefeld nearby','de'=>'Seefeld in der Nähe']) ?></h5>
                                    <small class="opacity-75"><?= t(['ru'=>'Тирольский городок','en'=>'Tyrolean town','de'=>'Tiroler Städtchen']) ?></small>
                                </div>
                            </a>
                        </div>
                    </div>
                    <button type="button" class="room-slider-arrow prev" data-target="guideSlider" data-dir="-1" aria-label="<?= e(t(['ru'=>'Назад','en'=>'Previous','de'=>'Zurück'])) ?>"><?= icon('arrow-left') ?></button>
                    <button type="button" class="room-slider-arrow next" data-target="guideSlider" data-dir="1" aria-label="<?= e(t(['ru'=>'Далее','en'=>'Next','de'=>'Weiter'])) ?>"><?= icon('arrow-right') ?></button>
                    <div class="room-slider-dots" role="tablist" aria-label="<?= e(t(['ru'=>'Слайды путеводителя','en'=>'Guide slides','de'=>'Reiseführer-Folien'])) ?>" data-page-label="<?= e(t(['ru'=>'Экран','en'=>'Screen','de'=>'Seite'])) ?>">
                        <!-- Dots are built by JS: one per scroll page (carousel style). -->
                    </div>
                </div>
                        </div>
        </div>
    </div>
</section>

<!-- CTA Booking -->
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="section-title mb-3" data-inline-key="cta-title">
                    <?= t(['ru'=>'Готовы к поездке?','en'=>'Ready for the trip?','de'=>'Bereit für die Reise?']) ?>
                </h2>
                <p class="section-subtitle mx-auto mb-4" data-inline-key="cta-sub">
                    <?= t([
                        'ru' => 'Выберите даты и апартамент. Бронирование происходит через защищённую систему Smoobu. Подтверждение и инструкции придут на почту и телефон.',
                        'en' => 'Choose dates and apartment. Booking goes through the secure Smoobu system. Confirmation and instructions will arrive by email and phone.',
                        'de' => 'Wählen Sie Daten und Apartment. Die Buchung läuft über das sichere Smoobu-System. Bestätigung und Anweisungen kommen per E-Mail und Telefon.'
                    ]) ?>
                </p>
                <a href="<?= url('booking.php') ?>" class="btn btn-hero btn-lg px-5" data-inline-key="cta-button">
                    <?= icon('calendar', 'me-2') ?>
                    <?= t(['ru'=>'Перейти к бронированию','en'=>'Go to booking','de'=>'Zur Buchung']) ?>
                </a>
            </div>
        </div>
    </div>
</section>

<script src="<?= url('assets/js/hero-slider.js') ?>" defer></script>
<script src="<?= url('assets/js/date-picker.js') ?>" defer></script>
<script src="<?= url('assets/js/dropdown.js') ?>" defer></script>


<?php require_once __DIR__ . '/includes/footer.php'; ?>
