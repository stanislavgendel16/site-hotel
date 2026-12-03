<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';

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

// Получаем избранные номера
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

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="hero-content col-lg-8">
            <div class="hero-badge">
                <?= t(['ru'=>'Бесконтактный отель · 24/7','en'=>'Contactless · 24/7','de'=>'Kontaktlos · 24/7']) ?>
            </div>
            <h1>
                <?= t([
                    'ru' => 'Апартаменты<br>в сердце Тироля',
                    'en' => 'Apartments<br>in the heart of Tyrol',
                    'de' => 'Apartments<br>im Herzen Tirols'
                ]) ?>
            </h1>
            <p class="hero-lead">
                <?= t([
                    'ru' => 'Десять современных апартаментов с полной кухней. Самостоятельное заселение в любое время. Тихий дом в Reith bei Seefeld — 20 минут до трасс и римской дороги Via Claudia Augusta.',
                    'en' => 'Ten modern apartments with full kitchen. Self check-in any time. Quiet house in Reith bei Seefeld — 20 minutes to the slopes and the Roman road Via Claudia Augusta.',
                    'de' => 'Zehn moderne Apartments mit voller Küche. Self-Check-in jederzeit. Ruhiges Haus in Reith bei Seefeld — 20 Minuten zu den Pisten und der Römerstraße Via Claudia Augusta.'
                ]) ?>
            </p>

            <!-- Feature pills -->
            <div class="d-flex flex-wrap gap-2 mb-4 justify-content-md-start justify-content-center">
                <span class="badge rounded-pill bg-white text-dark border px-3 py-2">10 квартир</span>
                <span class="badge rounded-pill bg-white text-dark border px-3 py-2">Кухня в каждой</span>
                <span class="badge rounded-pill bg-white text-dark border px-3 py-2">Двор и парковка</span>
                <span class="badge rounded-pill bg-white text-dark border px-3 py-2">Заезд круглосуточно</span>
                <span class="badge rounded-pill bg-white text-dark border px-3 py-2">Общая постирочная</span>
            </div>

            <!-- Mini booking widget -->
            <div class="booking-mini bg-white rounded-3 p-3 shadow-sm" style="max-width:560px">
                <form action="<?= url('booking.php') ?>" method="get" class="row g-2 align-items-end">
                    <div class="col-6 col-sm-3">
                        <label class="form-label small text-muted mb-1"><?= t(['ru'=>'Заезд','en'=>'Check-in','de'=>'Anreise']) ?></label>
                        <input type="date" name="inn" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6 col-sm-3">
                        <label class="form-label small text-muted mb-1"><?= t(['ru'=>'Выезд','en'=>'Check-out','de'=>'Abreise']) ?></label>
                        <input type="date" name="out" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6 col-sm-2">
                        <label class="form-label small text-muted mb-1"><?= t(['ru'=>'Гости','en'=>'Guests','de'=>'Gäste']) ?></label>
                        <select name="guests" class="form-select form-select-sm">
                            <?php for ($i = 1; $i <= 6; $i++): ?>
                            <option value="<?= $i ?>" <?= $i === 2 ? 'selected' : '' ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-6 col-sm-4">
                        <button type="submit" class="btn btn-hero w-100 btn-sm py-2">
                            <?= t(['ru'=>'Показать квартиры','en'=>'Show apartments','de'=>'Wohnungen zeigen']) ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="section bg-sand">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-key"></i></div>
                    <h4 class="h5 mb-2"><?= t(['ru'=>'Самозаселение 24/7','en'=>'Self check-in 24/7','de'=>'Self-Check-in 24/7']) ?></h4>
                    <p class="text-muted small mb-0">
                        <?= t(['ru'=>'Нет ресепшена. Ключи, инструкции и поддержка — через телефон.','en'=>'No reception. Keys, instructions and support via phone.','de'=>'Kein Empfang. Schlüssel, Anweisungen und Support per Telefon.']) ?>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-house-heart"></i></div>
                    <h4 class="h5 mb-2"><?= t(['ru'=>'Как дома','en'=>'Like home','de'=>'Wie zu Hause']) ?></h4>
                    <p class="text-muted small mb-0">
                        <?= t(['ru'=>'Полная кухня, посуда, кофемашина, холодильник, интернет. Всё для комфортной жизни.','en'=>'Full kitchen, dishes, coffee machine, fridge, internet. Everything for comfortable living.','de'=>'Volle Küche, Geschirr, Kaffeemaschine, Kühlschrank, Internet. Alles für angenehmes Wohnen.']) ?>
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-geo"></i></div>
                    <h4 class="h5 mb-2"><?= t(['ru'=>'Идеальная локация','en'=>'Perfect location','de'=>'Perfekte Lage']) ?></h4>
                    <p class="text-muted small mb-0">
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
                <h2 class="section-title"><?= t(['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments']) ?></h2>
                <p class="section-subtitle mb-0">
                    <?= t(['ru'=>'Десять одинаково комфортных апартаментов. Отличаются площадью и планировкой.','en'=>'Ten equally comfortable apartments. Differ in size and layout.','de'=>'Zehn gleich komfortable Apartments. Unterschiedliche Größe und Grundriss.']) ?>
                </p>
            </div>
            <a href="<?= url('apartments.php') ?>" class="btn btn-outline-dark mt-3 mt-md-0">
                <?= t(['ru'=>'Все апартаменты','en'=>'All apartments','de'=>'Alle Apartments']) ?> →
            </a>
        </div>
        
        <div class="row g-4">
            <?php foreach ($featuredRooms as $room): ?>
            <div class="col-md-4">
                <a href="<?= url('apartment.php?slug=' . urlencode($room['slug'])) ?>" class="text-decoration-none text-dark">
                    <div class="room-card">
                        <div class="room-card-img img-placeholder">
                            <span><?= e(t(['ru'=>$room['name_ru'],'en'=>$room['name_en'] ?? $room['name_ru']])) ?></span>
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
                <h2 class="section-title">
                    <?= t(['ru'=>'Помощь путешественнику','en'=>'Traveller\'s guide','de'=>'Reiseführer']) ?>
                </h2>
                <p class="section-subtitle mb-4">
                    <?= t([
                        'ru' => 'Маршруты, озёра, трассы и римская дорога. Мы собрали самое важное о регионе, чтобы вы тратили время на впечатления, а не на поиск информации.',
                        'en' => 'Routes, lakes, slopes and the Roman road. We collected the essentials so you spend time on experiences, not searching for information.',
                        'de' => 'Routen, Seen, Pisten und die Römerstraße. Wir haben das Wichtigste gesammelt, damit Sie Zeit für Erlebnisse haben.'
                    ]) ?>
                </p>
                <a href="<?= url('guide.php') ?>" class="btn btn-dark">
                    <?= t(['ru'=>'Открыть путеводитель','en'=>'Open the guide','de'=>'Reiseführer öffnen']) ?>
                </a>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="guide-card">
                            <div class="img-placeholder h-100">Via Claudia</div>
                            <div class="guide-card-content">
                                <h5 class="mb-1">Via Claudia Augusta</h5>
                                <small class="opacity-75"><?= t(['ru'=>'Веломаршрут','en'=>'Cycling route','de'=>'Radweg']) ?></small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="guide-card">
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
                <h2 class="section-title mb-3">
                    <?= t(['ru'=>'Готовы к поездке?','en'=>'Ready for the trip?','de'=>'Bereit für die Reise?']) ?>
                </h2>
                <p class="section-subtitle mx-auto mb-4">
                    <?= t([
                        'ru' => 'Выберите даты и апартамент. Бронирование происходит через защищённую систему Smoobu. Подтверждение и инструкции придут на почту и телефон.',
                        'en' => 'Choose dates and apartment. Booking goes through the secure Smoobu system. Confirmation and instructions will arrive by email and phone.',
                        'de' => 'Wählen Sie Daten und Apartment. Die Buchung läuft über das sichere Smoobu-System. Bestätigung und Anweisungen kommen per E-Mail und Telefon.'
                    ]) ?>
                </p>
                <a href="<?= url('booking.php') ?>" class="btn btn-hero btn-lg px-5">
                    <i class="bi bi-calendar-check me-2"></i>
                    <?= t(['ru'=>'Перейти к бронированию','en'=>'Go to booking','de'=>'Zur Buchung']) ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
