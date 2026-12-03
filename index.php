<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';
require_once __DIR__ . '/includes/hero_slider.php';

// The homepage is selected in Admin → Pages. Keep the original homepage as fallback.
$homepageSlug = (string)getSetting('homepage_slug', 'home');
$homepageRoutes = [
    'apartments' => 'apartments.php',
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

// Featured rooms for the homepage cards.
$featuredRooms = [];
try {
    $stmt = getDB()->query('SELECT * FROM rooms WHERE is_active = 1 AND is_featured = 1 ORDER BY sort_order LIMIT 3');
    $featuredRooms = $stmt->fetchAll();
} catch (Exception $e) {
    // fallback data if DB not connected
    $featuredRooms = [
        ['slug' => 'alm', 'name_ru' => 'Alm', 'name_en' => 'Alm', 'short_desc_ru' => 'Уютный апартамент с видом на горы', 'area' => 45, 'bedrooms' => 1, 'max_guests' => 3, 'price_from' => 120],
        ['slug' => 'wetterstein', 'name_ru' => 'Wetterstein', 'name_en' => 'Wetterstein', 'short_desc_ru' => 'Премиум с сауной', 'area' => 75, 'bedrooms' => 2, 'max_guests' => 6, 'price_from' => 220],
        ['slug' => 'deluxe', 'name_ru' => 'Deluxe Suite', 'name_en' => 'Deluxe Suite', 'short_desc_ru' => 'Люкс: 2 спальни, сауна', 'area' => 85, 'bedrooms' => 2, 'max_guests' => 6, 'price_from' => 280],
    ];
}

// All active rooms for the booking widget selector.
$widgetRooms = [];
try {
    $stmt = getDB()->query('SELECT slug, name_ru, name_en, max_guests FROM rooms WHERE is_active = 1 ORDER BY sort_order, id');
    $widgetRooms = $stmt->fetchAll();
} catch (Exception $e) {
    $widgetRooms = [];
}

// Hero slider.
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
            <div class="hero-badge" data-inline-key="hero-badge">
                <?= t(['ru'=>'Бесконтактный отель · 24/7','en'=>'Contactless · 24/7','de'=>'Kontaktlos · 24/7']) ?>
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
                    'ru' => 'Десять современных апартаментов с полной кухней. Самостоятельное заселение в любое время. Тихий дом в Reith bei Seefeld — 20 минут до трасс и римской дороги Via Claudia Augusta.',
                    'en' => 'Ten modern apartments with full kitchen. Self check-in any time. Quiet house in Reith bei Seefeld — 20 minutes to the slopes and the Roman road Via Claudia Augusta.',
                    'de' => 'Zehn moderne Apartments mit voller Küche. Self-Check-in jederzeit. Ruhiges Haus in Reith bei Seefeld — 20 Minuten zu den Pisten und der Römerstraße Via Claudia Augusta.'
                ]) ?>
            </p>

            <!-- Feature pills -->
            <div class="hero-pills">
                <span class="hero-pill" data-inline-key="hero-pill-1"><?= t(['ru'=>'10 квартир','en'=>'10 apartments','de'=>'10 Wohnungen']) ?></span>
                <span class="hero-pill" data-inline-key="hero-pill-2"><?= t(['ru'=>'Кухня в каждой','en'=>'Kitchen in each','de'=>'Küche in jeder']) ?></span>
                <span class="hero-pill" data-inline-key="hero-pill-3"><?= t(['ru'=>'Двор и парковка','en'=>'Courtyard & parking','de'=>'Hof & Parkplatz']) ?></span>
                <span class="hero-pill" data-inline-key="hero-pill-4"><?= t(['ru'=>'Заезд круглосуточно','en'=>'24/7 check-in','de'=>'Check-in rund um die Uhr']) ?></span>
                <span class="hero-pill" data-inline-key="hero-pill-5"><?= t(['ru'=>'Общая постирочная','en'=>'Shared laundry','de'=>'Gemeinschaftswaschraum']) ?></span>
            </div>
        </div>
    </div>

    <?php if (count($heroSlides) > 1): ?>
    <div class="hero-slider-nav">
        <button type="button" class="hero-arrow hero-prev" aria-label="←">‹</button>
        <div class="hero-dots">
            <?php foreach ($heroSlides as $i => $slide): ?>
            <button type="button" class="hero-dot<?= $i === 0 ? ' is-active' : '' ?>" data-slide="<?= $i ?>" aria-label="Слайд <?= $i + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
        <button type="button" class="hero-arrow hero-next" aria-label="→">›</button>
    </div>
    <?php elseif ($isAdmin): ?>
    <div class="hero-slider-nav">
        <a class="hero-manage" href="<?= e(url('admin/slider.php')) ?>">
            <i class="bi bi-images me-1"></i> <?= $heroSlides ? 'Управлять слайдером' : 'Добавить фото в слайдер' ?>
        </a>
    </div>
    <?php endif; ?>
</section>

<!-- Booking widget -->
<section class="booking-widget-section">
    <div class="container">
        <form class="booking-widget" action="<?= url('booking.php') ?>" method="get" id="booking-widget-form">
            <div class="booking-widget-title">
                <i class="bi bi-calendar-check"></i>
                <span data-inline-key="widget-title"><?= t(['ru'=>'Проверьте доступность','en'=>'Check availability','de'=>'Verfügbarkeit prüfen']) ?></span>
                <span class="booking-nights d-none" id="booking-nights"></span>
            </div>
            <div class="booking-widget-grid">
                <label class="booking-field">
                    <span class="booking-label"><i class="bi bi-box-arrow-in-right"></i> <?= t(['ru'=>'Заезд','en'=>'Check-in','de'=>'Anreise']) ?></span>
                    <input type="date" name="inn" id="bw-inn" required>
                </label>
                <label class="booking-field">
                    <span class="booking-label"><i class="bi bi-box-arrow-right"></i> <?= t(['ru'=>'Выезд','en'=>'Check-out','de'=>'Abreise']) ?></span>
                    <input type="date" name="out" id="bw-out" required>
                </label>
                <label class="booking-field booking-field-sm">
                    <span class="booking-label"><i class="bi bi-people"></i> <?= t(['ru'=>'Гости','en'=>'Guests','de'=>'Gäste']) ?></span>
                    <select name="guests" id="bw-guests">
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                        <option value="<?= $i ?>" <?= $i === 2 ? 'selected' : '' ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </label>
                <label class="booking-field">
                    <span class="booking-label"><i class="bi bi-house"></i> <?= t(['ru'=>'Апартамент','en'=>'Apartment','de'=>'Apartment']) ?></span>
                    <select name="apartment" id="bw-apartment">
                        <option value=""><?= t(['ru'=>'Любой доступный','en'=>'Any available','de'=>'Beliebig verfügbar']) ?></option>
                        <?php foreach ($widgetRooms as $wr): ?>
                        <option value="<?= e($wr['slug']) ?>"><?= e(t(['ru' => $wr['name_ru'], 'en' => $wr['name_en'] ?? $wr['name_ru']])) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <button type="submit" class="booking-submit">
                    <i class="bi bi-search me-1"></i>
                    <span data-inline-key="widget-button"><?= t(['ru'=>'Показать квартиры','en'=>'Show apartments','de'=>'Wohnungen zeigen']) ?></span>
                </button>
            </div>
            <div class="booking-trust">
                <span><i class="bi bi-tag"></i> <?= t(['ru'=>'Лучшая цена — на сайте','en'=>'Best price on this website','de'=>'Bester Preis auf dieser Website']) ?></span>
                <span><i class="bi bi-lightning-charge"></i> <?= t(['ru'=>'Мгновенное подтверждение','en'=>'Instant confirmation','de'=>'Sofortige Bestätigung']) ?></span>
                <span><i class="bi bi-key"></i> <?= t(['ru'=>'Самозаселение 24/7','en'=>'Self check-in 24/7','de'=>'Self-Check-in 24/7']) ?></span>
            </div>
        </form>
    </div>
</section>

<!-- Features -->
<section class="section bg-sand">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-key"></i></div>
                    <h4 class="h5 mb-2" data-inline-key="feat-1-title"><?= t(['ru'=>'Самозаселение 24/7','en'=>'Self check-in 24/7','de'=>'Self-Check-in 24/7']) ?></h4>
                    <p class="text-muted small mb-0" data-inline-key="feat-1-text">
                        <?= t(['ru'=>'Нет ресепшена. Ключи, инструкции и поддержка — через телефон.','en'=>'No reception. Keys, instructions and support via phone.','de'=>'Kein Empfang. Schlüssel, Anweisungen und Support per Telefon.']) ?>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-house-heart"></i></div>
                    <h4 class="h5 mb-2" data-inline-key="feat-2-title"><?= t(['ru'=>'Как дома','en'=>'Like home','de'=>'Wie zu Hause']) ?></h4>
                    <p class="text-muted small mb-0" data-inline-key="feat-2-text">
                        <?= t(['ru'=>'Полная кухня, посуда, кофемашина, холодильник, интернет. Всё для комфортной жизни.','en'=>'Full kitchen, dishes, coffee machine, fridge, internet. Everything for comfortable living.','de'=>'Volle Küche, Geschirr, Kaffeemaschine, Kühlschrank, Internet. Alles für angenehmes Wohnen.']) ?>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-geo"></i></div>
                    <h4 class="h5 mb-2" data-inline-key="feat-3-title"><?= t(['ru'=>'Идеальная локация','en'=>'Perfect location','de'=>'Perfekte Lage']) ?></h4>
                    <p class="text-muted small mb-0" data-inline-key="feat-3-text">
                        <?= t(['ru'=>'Эпицентр лыжных трасс и Via Claudia Augusta. Тихо, но рядом со всем.','en'=>'Epicentre of ski slopes and Via Claudia Augusta. Quiet, yet close to everything.','de'=>'Zentrum der Skipisten und Via Claudia Augusta. Ruhig, aber nah an allem.']) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Apartments -->
<section class="section">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
            <div>
                <h2 class="section-title" data-inline-key="rooms-title"><?= t(['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments']) ?></h2>
                <p class="section-subtitle mb-0" data-inline-key="rooms-sub">
                    <?= t(['ru'=>'Десять одинаково комфортных апартаментов. Отличаются площадью и планировкой.','en'=>'Ten equally comfortable apartments. Differ in size and layout.','de'=>'Zehn gleich komfortable Apartments. Unterschiedliche Größe und Grundriss.']) ?>
                </p>
            </div>
            <a href="<?= url('apartments.php') ?>" class="btn btn-outline-dark mt-3 mt-md-0" data-inline-key="rooms-all">
                <?= t(['ru'=>'Все апартаменты','en'=>'All apartments','de'=>'Alle Apartments']) ?> →
            </a>
        </div>

        <div class="row g-4" data-no-inline-edit title="Карточки правятся в Админка → Апартаменты">
            <?php foreach ($featuredRooms as $room): ?>
            <div class="col-md-4">
                <a href="<?= url('apartment.php?slug=' . urlencode($room['slug'])) ?>" class="text-decoration-none text-dark">
                    <div class="room-card">
                        <div class="room-card-img img-placeholder">
                            <?php if (!empty($room['main_image'])): ?>
                            <img src="<?= e(mediaUrl($room['main_image'])) ?>" alt="<?= e($room['name_ru']) ?>" class="w-100 h-100" style="object-fit:cover" loading="lazy">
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
                            <div class="room-meta mb-3">
                                <span><i class="bi bi-rulers"></i> <?= (int)$room['area'] ?> м²</span>
                                <span><i class="bi bi-door-open"></i> <?= (int)$room['bedrooms'] ?> <?= t(['ru'=>'сп.','en'=>'bed','de'=>'SZ']) ?></span>
                                <span><i class="bi bi-people"></i> <?= (int)$room['max_guests'] ?></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="room-price">
                                    от €<?= number_format((float)$room['price_from'], 0) ?>
                                    <small class="text-muted fw-normal fs-6">/ <?= t(['ru'=>'ночь','en'=>'night','de'=>'Nacht']) ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Guide teaser -->
<section class="section bg-sand">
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
                <div class="row g-3">
                    <div class="col-6">
                        <div class="guide-card" data-inline-image="guide-via-claudia">
                            <div class="img-placeholder h-100">Via Claudia</div>
                            <div class="guide-card-content">
                                <h5 class="mb-1">Via Claudia Augusta</h5>
                                <small class="opacity-75"><?= t(['ru'=>'Веломаршрут','en'=>'Cycling route','de'=>'Radweg']) ?></small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="guide-card" data-inline-image="guide-ski">
                            <div class="img-placeholder h-100">Skiing</div>
                            <div class="guide-card-content">
                                <h5 class="mb-1"><?= t(['ru'=>'Лыжи рядом','en'=>'Skiing nearby','de'=>'Ski in der Nähe']) ?></h5>
                                <small class="opacity-75">600+ км трасс</small>
                            </div>
                        </div>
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
                    <i class="bi bi-calendar-check me-2"></i>
                    <?= t(['ru'=>'Перейти к бронированию','en'=>'Go to booking','de'=>'Zur Buchung']) ?>
                </a>
            </div>
        </div>
    </div>
</section>

<script src="<?= url('assets/js/hero-slider.js') ?>" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var inn = document.getElementById('bw-inn');
    var out = document.getElementById('bw-out');
    var nights = document.getElementById('booking-nights');
    if (!inn || !out) return;
    var today = new Date();
    function iso(d) { return d.toISOString().slice(0, 10); }
    inn.min = iso(today);
    var defOut = new Date(today.getTime() + 86400000);
    // Preselect: check-in = today + 7, check-out = + 10 (only as a hint).
    var hintIn = new Date(today.getTime() + 7 * 86400000);
    var hintOut = new Date(today.getTime() + 10 * 86400000);
    inn.value = iso(hintIn);
    out.min = iso(new Date(hintIn.getTime() + 86400000));
    out.value = iso(hintOut);
    function update() {
        if (!inn.value) { nights.classList.add('d-none'); return; }
        var dIn = new Date(inn.value + 'T12:00:00');
        out.min = iso(new Date(dIn.getTime() + 86400000));
        if (out.value && out.value <= inn.value) {
            out.value = iso(new Date(dIn.getTime() + 86400000));
        }
        if (out.value) {
            var dOut = new Date(out.value + 'T12:00:00');
            var n = Math.round((dOut - dIn) / 86400000);
            if (n > 0) {
                var word = 'ночей';
                if (n % 10 === 1 && n % 100 !== 11) word = 'ночь';
                else if (n % 10 >= 2 && n % 10 <= 4 && (n % 100 < 12 || n % 100 > 14)) word = 'ночи';
                nights.textContent = n + ' ' + word;
                nights.classList.remove('d-none');
                return;
            }
        }
        nights.classList.add('d-none');
    }
    inn.addEventListener('change', update);
    out.addEventListener('change', update);
    update();
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
