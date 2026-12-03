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
                    'ru' => 'Десять современных апартаментов с полной кухней. Самостоятельное заселение в любое время. Тихий дом в Reith bei Seefeld — 20 минут до трасс и римской дороги Via Claudia Augusta.',
                    'en' => 'Ten modern apartments with full kitchen. Self check-in any time. Quiet house in Reith bei Seefeld — 20 minutes to the slopes and the Roman road Via Claudia Augusta.',
                    'de' => 'Zehn moderne Apartments mit voller Küche. Self-Check-in jederzeit. Ruhiges Haus in Reith bei Seefeld — 20 Minuten zu den Pisten und der Römerstraße Via Claudia Augusta.'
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
                <input type="date" name="inn" id="bw-inn" class="bw-control bw-date" required>
            </label>
            <label class="bw-field">
                <span class="bw-label"><?= t(['ru'=>'Выезд','en'=>'Departure','de'=>'Abreise']) ?></span>
                <input type="date" name="out" id="bw-out" class="bw-control bw-date" required>
            </label>
            <label class="bw-field">
                <span class="bw-label"><?= t(['ru'=>'Взрослые','en'=>'Adults','de'=>'Erwachsene']) ?></span>
                <select name="adults" id="bw-adults" class="bw-control bw-select">
                    <?php for ($i = 1; $i <= 8; $i++): ?>
                    <option value="<?= $i ?>" <?= $i === 2 ? 'selected' : '' ?>><?= $i ?> <?= e(adultWord($i)) ?></option>
                    <?php endfor; ?>
                </select>
            </label>
            <label class="bw-field">
                <span class="bw-label"><?= t(['ru'=>'Дети','en'=>'Children','de'=>'Kinder']) ?></span>
                <select name="children" id="bw-children" class="bw-control bw-select">
                    <option value="0" selected><?= e(noChildrenLabel()) ?></option>
                    <?php for ($i = 1; $i <= 4; $i++): ?>
                    <option value="<?= $i ?>"><?= $i ?> <?= e(childWord($i)) ?></option>
                    <?php endfor; ?>
                </select>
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

<!-- Features -->
<section class="section bg-sand">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon"><?= icon('key') ?></div>
                    <h4 class="h5 mb-2" data-inline-key="feat-1-title"><?= t(['ru'=>'Самозаселение 24/7','en'=>'Self check-in 24/7','de'=>'Self-Check-in 24/7']) ?></h4>
                    <p class="text-muted small mb-0" data-inline-key="feat-1-text">
                        <?= t(['ru'=>'Нет ресепшена. Ключи, инструкции и поддержка — через телефон.','en'=>'No reception. Keys, instructions and support via phone.','de'=>'Kein Empfang. Schlüssel, Anweisungen und Support per Telefon.']) ?>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon"><?= icon('home') ?></div>
                    <h4 class="h5 mb-2" data-inline-key="feat-2-title"><?= t(['ru'=>'Как дома','en'=>'Like home','de'=>'Wie zu Hause']) ?></h4>
                    <p class="text-muted small mb-0" data-inline-key="feat-2-text">
                        <?= t(['ru'=>'Полная кухня, посуда, кофемашина, холодильник, интернет. Всё для комфортной жизни.','en'=>'Full kitchen, dishes, coffee machine, fridge, internet. Everything for comfortable living.','de'=>'Volle Küche, Geschirr, Kaffeemaschine, Kühlschrank, Internet. Alles für angenehmes Wohnen.']) ?>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon"><?= icon('mountain') ?></div>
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
                <?= t(['ru'=>'Все апартаменты','en'=>'All apartments','de'=>'Alle Apartments']) ?>
                <?= icon('arrow-right', 'ms-1') ?>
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
                                <span><?= icon('area') ?> <?= (int)$room['area'] ?> м²</span>
                                <span><?= icon('bed') ?> <?= (int)$room['bedrooms'] ?> <?= t(['ru'=>'сп.','en'=>'bed','de'=>'SZ']) ?></span>
                                <span><?= icon('users') ?> <?= (int)$room['max_guests'] ?></span>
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

<!-- The house -->
<section class="section bg-sand" id="the-house">
    <div class="container">
        <div class="mb-5">
            <p class="house-kicker" data-inline-key="house-kicker"><?= t(['ru'=>'Дом','en'=>'The house','de'=>'Das Haus']) ?></p>
            <h2 class="section-title" data-inline-key="house-title"><?= t(['ru'=>'Продуманная база в Альпах','en'=>'A thoughtful alpine base','de'=>'Eine durchdachte Basis in den Alpen']) ?></h2>
            <p class="section-subtitle mb-0" data-inline-key="house-sub">
                <?= t([
                    'ru' => 'Светлые апартаменты с полной кухней, деревянная лестница и общая игровая — дом для медленных утр и долгих прогулок.',
                    'en' => 'Bright apartments with full kitchens, a wooden staircase and a shared games room — a house for slow mornings and long walks.',
                    'de' => 'Helle Apartments mit voller Küche, Holztreppe und gemeinsamem Spielzimmer — ein Haus für langsame Morgen und lange Spaziergänge.'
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
                    <?= icon('calendar', 'me-2') ?>
                    <?= t(['ru'=>'Перейти к бронированию','en'=>'Go to booking','de'=>'Zur Buchung']) ?>
                </a>
            </div>
        </div>
    </div>
</section>

<script src="<?= url('assets/js/hero-slider.js') ?>" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('booking-widget-form');
    var inn = document.getElementById('bw-inn');
    var out = document.getElementById('bw-out');
    var nights = document.getElementById('booking-nights');
    if (!inn || !out) return;
    var lang = form ? form.getAttribute('data-lang') : 'ru';
    function nightWord(n) {
        if (lang === 'de') return n === 1 ? 'Nacht' : 'Nächte';
        if (lang === 'en') return n === 1 ? 'night' : 'nights';
        if (n % 10 === 1 && n % 100 !== 11) return 'ночь';
        if (n % 10 >= 2 && n % 10 <= 4 && (n % 100 < 12 || n % 100 > 14)) return 'ночи';
        return 'ночей';
    }
    var today = new Date();
    function iso(d) { return d.toISOString().slice(0, 10); }
    inn.min = iso(today);
    out.min = iso(new Date(today.getTime() + 86400000));
    // No preselected dates: the nights counter appears only after the guest picks both dates.
    function update() {
        if (!inn.value || !out.value) { nights.classList.add('d-none'); return; }
        var dIn = new Date(inn.value + 'T12:00:00');
        out.min = iso(new Date(dIn.getTime() + 86400000));
        if (out.value && out.value <= inn.value) {
            out.value = iso(new Date(dIn.getTime() + 86400000));
        }
        if (out.value) {
            var dOut = new Date(out.value + 'T12:00:00');
            var n = Math.round((dOut - dIn) / 86400000);
            if (n > 0) {
                nights.textContent = '· ' + n + ' ' + nightWord(n);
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
