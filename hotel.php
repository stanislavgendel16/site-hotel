<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';
requirePublishedPage('hotel');
$currentPage = 'hotel';
$pageTitle = t(['ru'=>'Отель','en'=>'The hotel','de'=>'Das Hotel']) . ' · TOPTIME';
$pageDescription = t([
    'ru' => 'TOPTIME — инновационный отель в Альпах: самозаселение 24/7, 11 апартаментов, планы этажей.',
    'en' => 'TOPTIME — an innovative hotel in the Alps: 24/7 self check-in, 11 apartments, floor plans.',
    'de' => 'TOPTIME — ein innovatives Hotel in den Alpen: Self-Check-in 24/7, 11 Apartments, Etagenpläne.'
]);
$useLightbox = true;
$activeFloor = (int)($_GET['floor'] ?? 1);
if ($activeFloor < 1 || $activeFloor > 3) $activeFloor = 1;
$floorLabels = [
    1 => t(['ru'=>'1 этаж','en'=>'Floor 1','de'=>'1. Etage']),
    2 => t(['ru'=>'2 этаж','en'=>'Floor 2','de'=>'2. Etage']),
    3 => t(['ru'=>'3 этаж','en'=>'Floor 3','de'=>'3. Etage']),
];
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hotel concept -->
<section class="section">
    <div class="container">
        <p class="house-kicker" data-inline-key="hotel-kicker"><?= t(['ru'=>'Отель','en'=>'The hotel','de'=>'Das Hotel']) ?></p>
        <h1 class="section-title" data-inline-key="hotel-title"><?= t(['ru'=>'Инновационный отель в Альпах','en'=>'An innovative hotel in the Alps','de'=>'Ein innovatives Hotel in den Alpen']) ?></h1>
        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <p class="section-subtitle mb-0" data-inline-key="hotel-lead">
                    <?= t([
                        'ru' => 'TOPTIME — это дом в Райте у Зеефельда, где всё устроено без стоек и звонков: бронируете онлайн, получаете ключи на телефон и живёте как дома — с кухней, гостиной и тишиной альпийской деревни за окном.',
                        'en' => 'TOPTIME is a house in Reith bei Seefeld with no desks and no phone calls: book online, get your keys on your phone and live like at home — with a kitchen, a living room and the quiet of an alpine village outside the window.',
                        'de' => 'TOPTIME ist ein Haus in Reith bei Seefeld ohne Schalter und Anrufe: online buchen, Schlüssel aufs Telefon bekommen und wohnen wie zu Hause — mit Küche, Wohnzimmer und der Stille eines Alpendorfs vor dem Fenster.'
                    ]) ?>
                </p>
            </div>
            <div class="col-lg-6">
                <p class="section-subtitle mb-0" data-inline-key="hotel-lead-2">
                    <?= t([
                        'ru' => 'Одиннадцать апартаментов на трёх этажах — от уютных для двоих до люкса с сауной. Общая игровая комната, стиральная машина и всё, о чём обычно приходится просить, уже внутри.',
                        'en' => 'Eleven apartments across three floors — from cosy ones for two to a suite with sauna. A shared games room, a washing machine and everything you would normally have to ask for are already included.',
                        'de' => 'Elf Apartments auf drei Etagen — vom gemütlichen Apartment für zwei bis zur Suite mit Sauna. Gemeinsamer Spielraum, Waschmaschine und alles, worum man sonst bitten muss, ist schon dabei.'
                    ]) ?>
                </p>
            </div>
        </div>
        <div class="key-grid mb-5">
            <div class="key-cell key-adv">
                <div class="key-adv-icon"><?= icon('key') ?></div>
                <h3 class="key-adv-title" data-inline-key="hotel-f1-title"><?= t(['ru'=>'Самозаселение 24/7','en'=>'Self check-in 24/7','de'=>'Self-Check-in 24/7']) ?></h3>
                <p class="key-adv-text" data-inline-key="hotel-f1-text"><?= t(['ru'=>'Ключи и инструкции приходят на телефон — приезжайте хоть ночью.','en'=>'Keys and instructions arrive on your phone — arrive any time, even at night.','de'=>'Schlüssel und Anleitungen kommen aufs Telefon — anreisen, wann immer, auch nachts.']) ?></p>
            </div>
            <div class="key-cell key-adv">
                <div class="key-adv-icon"><?= icon('coffee') ?></div>
                <h3 class="key-adv-title" data-inline-key="hotel-f2-title"><?= t(['ru'=>'Как дома','en'=>'Like home','de'=>'Wie zu Hause']) ?></h3>
                <p class="key-adv-text" data-inline-key="hotel-f2-text"><?= t(['ru'=>'Полная кухня, кофемашина, посудомойка и стиральная машина.','en'=>'Full kitchen, coffee machine, dishwasher and washing machine.','de'=>'Volle Küche, Kaffeemaschine, Geschirrspüler und Waschmaschine.']) ?></p>
            </div>
            <div class="key-cell key-adv">
                <div class="key-adv-icon"><?= icon('mountain') ?></div>
                <h3 class="key-adv-title" data-inline-key="hotel-f3-title"><?= t(['ru'=>'Горы рядом','en'=>'Mountains nearby','de'=>'Berge in der Nähe']) ?></h3>
                <p class="key-adv-text" data-inline-key="hotel-f3-text"><?= t(['ru'=>'Трассы Зеефельда, тропы и Via Claudia Augusta — от порога.','en'=>'Seefeld slopes, trails and Via Claudia Augusta — from the doorstep.','de'=>'Seefelder Pisten, Wege und Via Claudia Augusta — ab der Haustür.']) ?></p>
            </div>
            <div class="key-cell key-adv">
                <div class="key-adv-icon"><?= icon('wifi') ?></div>
                <h3 class="key-adv-title" data-inline-key="hotel-f4-title"><?= t(['ru'=>'Всё продумано','en'=>'Thought through','de'=>'Durchdacht']) ?></h3>
                <p class="key-adv-text" data-inline-key="hotel-f4-text"><?= t(['ru'=>'Быстрый Wi-Fi, игровая комната и мелочи, о которых позаботились заранее.','en'=>'Fast Wi-Fi, a games room and details taken care of in advance.','de'=>'Schnelles WLAN, Spielraum und Details, an die im Voraus gedacht wurde.']) ?></p>
            </div>
        </div>
        <div class="house-grid">
            <figure class="house-item house-main" data-inline-image="hotel-exterior">
                <img src="<?= e(url('assets/img/hotel/exterior.jpg')) ?>" alt="<?= t(['ru'=>'Дом в Райте у Зеефельда','en'=>'The house in Reith','de'=>'Das Haus in Reith']) ?>" loading="lazy">
                <figcaption data-inline-key="hotel-cap-1"><?= t(['ru'=>'Дом в Райте у Зеефельда','en'=>'The house in Reith','de'=>'Das Haus in Reith']) ?></figcaption>
            </figure>
            <figure class="house-item" data-inline-image="hotel-living">
                <img src="<?= e(url('assets/img/hotel/living.jpg')) ?>" alt="<?= t(['ru'=>'Гостиная','en'=>'Living room','de'=>'Wohnzimmer']) ?>" loading="lazy">
                <figcaption data-inline-key="hotel-cap-2"><?= t(['ru'=>'Гостиная','en'=>'Living room','de'=>'Wohnzimmer']) ?></figcaption>
            </figure>
            <figure class="house-item" data-inline-image="hotel-kitchen">
                <img src="<?= e(url('assets/img/hotel/kitchen.jpg')) ?>" alt="<?= t(['ru'=>'Кухня в каждом апартаменте','en'=>'Kitchen in every apartment','de'=>'Küche in jedem Apartment']) ?>" loading="lazy">
                <figcaption data-inline-key="hotel-cap-3"><?= t(['ru'=>'Кухня в каждом апартаменте','en'=>'Kitchen in every apartment','de'=>'Küche in jedem Apartment']) ?></figcaption>
            </figure>
            <figure class="house-item" data-inline-image="hotel-stair">
                <img src="<?= e(url('assets/img/hotel/stair.jpg')) ?>" alt="<?= t(['ru'=>'Лестница','en'=>'Staircase','de'=>'Treppe']) ?>" loading="lazy">
                <figcaption data-inline-key="hotel-cap-4"><?= t(['ru'=>'Лестница','en'=>'Staircase','de'=>'Treppe']) ?></figcaption>
            </figure>
            <figure class="house-item" data-inline-image="hotel-games">
                <img src="<?= e(url('assets/img/hotel/games.jpg')) ?>" alt="<?= t(['ru'=>'Игровая комната','en'=>'Games room','de'=>'Spielzimmer']) ?>" loading="lazy">
                <figcaption data-inline-key="hotel-cap-5"><?= t(['ru'=>'Игровая комната','en'=>'Games room','de'=>'Spielzimmer']) ?></figcaption>
            </figure>
        </div>
    </div>
</section>

<?php if (getSetting('hotel_lobby_published', '1') === '1'): ?>
<!-- Games hall (planned, toggle in Admin → Settings) -->
<section class="section">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <figure class="lobby-photo" data-inline-image="hotel-lobby">
                    <img src="<?= e(url('assets/img/hotel/lobby-games.jpg')) ?>" alt="<?= e(t(['ru'=>'Проект игрового зала','en'=>'Games hall project','de'=>'Spielsaal-Projekt'])) ?>" loading="lazy">
                </figure>
            </div>
            <div class="col-lg-6">
                <p class="house-kicker" data-inline-key="lobby-kicker"><?= t(['ru'=>'Игровая','en'=>'Games room','de'=>'Spielraum']) ?></p>
                <h2 class="lobby-title" data-inline-key="lobby-title"><?= t(['ru'=>'Зал на 150–170 м². Пока на бумаге.','en'=>'A 150–170 m² hall. On paper for now.','de'=>'Ein Saal mit 150–170 m². Vorerst auf dem Papier.']) ?></h2>
                <p class="section-subtitle mb-4" data-inline-key="lobby-text">
                    <?= t([
                        'ru' => 'От настольных игр до экрана. Тот же зал можно накрыть для компании, учёбы или дня рождения.',
                        'en' => 'From board games to the big screen. The same hall can be set for a company evening, a workshop or a birthday.',
                        'de' => 'Von Brettspielen bis zur Leinwand. Derselbe Saal lässt sich für Firmenabende, Workshops oder Geburtstage eindecken.'
                    ]) ?>
                </p>
                <a href="<?= url('contacts.php') ?>" class="lobby-link" data-inline-key="lobby-link">
                    <?= t(['ru'=>'Спросить про зал','en'=>'Ask about the hall','de'=>'Nach dem Saal fragen']) ?>
                </a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Floor plans -->
<section class="section bg-sand" id="floors">
    <div class="container">
        <p class="house-kicker" data-inline-key="floors-kicker"><?= t(['ru'=>'Планы этажей','en'=>'Floor plans','de'=>'Etagenpläne']) ?></p>
        <h2 class="section-title" data-inline-key="floors-title"><?= t(['ru'=>'Три этажа гостиницы','en'=>'Three hotel floors','de'=>'Drei Hoteletagen']) ?></h2>
        <p class="section-subtitle mb-4" data-inline-key="floors-sub">
            <?= t([
                'ru' => 'В карточке каждого апартамента указан его этаж. Откройте схему, чтобы понять, где что находится.',
                'en' => 'Every apartment card shows its floor. Open the plan to see where everything is.',
                'de' => 'Jede Apartment-Karte zeigt die Etage. Öffnen Sie den Plan, um zu sehen, wo sich alles befindet.'
            ]) ?>
        </p>
        <div class="floor-tabs" role="tablist" data-no-inline-edit>
            <?php foreach ([1, 2, 3] as $f): ?>
            <button type="button" role="tab" data-floor="<?= $f ?>" class="<?= $f === $activeFloor ? 'active' : '' ?>" aria-selected="<?= $f === $activeFloor ? 'true' : 'false' ?>"><?= e($floorLabels[$f]) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="floor-view" data-no-inline-edit>
            <a href="<?= e(url('assets/img/hotel/floors/floor-' . $activeFloor . '.png')) ?>" class="glightbox" data-gallery="floors" data-floor-link aria-label="<?= e(t(['ru'=>'Увеличить схему','en'=>'Enlarge the plan','de'=>'Plan vergrößern'])) ?>">
                <img src="<?= e(url('assets/img/hotel/floors/floor-' . $activeFloor . '.png')) ?>" alt="<?= e($floorLabels[$activeFloor]) ?>" data-floor-img>
            </a>
        </div>
        <div class="floor-foot" data-no-inline-edit>
            <span class="floor-hint"><?= icon('info', 'me-1') ?><?= t(['ru'=>'Нажмите на схему, чтобы увеличить','en'=>'Click the plan to enlarge','de'=>'Für Details auf den Plan klicken']) ?></span>
            <a data-floor-pdf href="<?= e(url('assets/img/hotel/floors/floor-' . $activeFloor . '.pdf')) ?>" download class="floor-pdf"><?= icon('arrow-down', 'me-1') ?><?= t(['ru'=>'Скачать схему (PDF)','en'=>'Download plan (PDF)','de'=>'Plan laden (PDF)']) ?></a>
        </div>
    </div>
</section>

<!-- Seasons: nature around -->
<section class="seasons-section" data-no-inline-edit>
    <div class="row g-0">
        <div class="col-lg-6 seasons-photo">
            <img src="<?= e(url('assets/img/guide/seasons-trail.jpg')) ?>" alt="<?= e(t(['ru'=>'Осенняя тропа над долиной','en'=>'Autumn trail above the valley','de'=>'Herbstweg über dem Tal'])) ?>" loading="lazy">
            <span class="seasons-cap"><?= t(['ru'=>'Плато Зеефельд · 1 200 м','en'=>'The Seefeld Plateau · 1,200 m','de'=>'Das Seefelder Plateau · 1.200 m']) ?></span>
        </div>
        <div class="col-lg-6 seasons-body">
            <p class="seasons-eyebrow" data-inline-key="seasons-eyebrow"><?= t(['ru'=>'Гостиница на каждый сезон','en'=>'A hotel for every season','de'=>'Ein Hotel für jede Saison']) ?></p>
            <h2 class="seasons-title" data-inline-key="seasons-title"><?= t(['ru'=>'Горы начинаются <em>у порога.</em>','en'=>'The mountains start <em>at the doorstep.</em>','de'=>'Die Berge beginnen <em>an der Haustür.</em>']) ?></h2>
            <p class="seasons-text" data-inline-key="seasons-text">
                <?= t([
                    'ru' => 'Зимой — шестьсот километров трасс вокруг Зеефельда. Летом — тропы под любое настроение: от прогулки с кофе до подъёма до темноты. Всё начинается в минутах от дома — скажите, как любите вы, и мы подскажем, куда пойти.',
                    'en' => 'In winter — six hundred kilometres of slopes around Seefeld. In summer — trails for every mood, from a walk with coffee to a climb till dusk. Everything starts minutes from the house — tell us how you like it, and we will point you the right way.',
                    'de' => 'Im Winter — sechshundert Kilometer Pisten rund um Seefeld. Im Sommer — Wege für jede Stimmung, vom Spaziergang mit Kaffee bis zum Aufstieg bis in die Dämmerung. Alles beginnt wenige Minuten vom Haus — sagen Sie uns, wie Sie es mögen, und wir zeigen Ihnen den Weg.'
                ]) ?>
            </p>
            <div class="seasons-list" data-seasons-acc>
                <div class="seasons-item">
                    <button type="button" class="seasons-row" aria-expanded="false">
                        <span class="seasons-num" aria-hidden="true">01</span>
                        <span><?= t(['ru'=>'Снежные походы','en'=>'Snow hikes','de'=>'Schneewanderungen']) ?></span>
                        <?= icon('chev-down', 'ms-auto') ?>
                    </button>
                    <div class="seasons-desc">
                        <p><?= t(['ru'=>'Зимние тропы и снегоступы: долина в снегу, тишина и горячий чай после. Лыжи не обязательны.','en'=>'Winter trails and snowshoes: a valley in snow, silence and hot tea after. No skis required.','de'=>'Winterwege und Schneeschuhe: ein Tal im Schnee, Stille und heißer Tee danach. Ganz ohne Ski.']) ?></p>
                    </div>
                </div>
                <div class="seasons-item">
                    <button type="button" class="seasons-row" aria-expanded="false">
                        <span class="seasons-num" aria-hidden="true">02</span>
                        <span><?= t(['ru'=>'Трейл Раннинг','en'=>'Trail Running','de'=>'Trailrunning']) ?></span>
                        <?= icon('chev-down', 'ms-auto') ?>
                    </button>
                    <div class="seasons-desc">
                        <p><?= t(['ru'=>'Набор высоты, панорамы и ноги, которые гудят к вечеру. Маршруты на полдня и на весь день — от дома и обратно.','en'=>'Elevation gain, panoramas and legs that buzz by evening. Half-day and full-day routes — from the house and back.','de'=>'Höhenmeter, Panoramen und Beine, die abends summen. Halb- und Ganztagesrouten — vom Haus und zurück.']) ?></p>
                    </div>
                </div>
                <div class="seasons-item">
                    <button type="button" class="seasons-row" aria-expanded="false">
                        <span class="seasons-num" aria-hidden="true">03</span>
                        <span><?= t(['ru'=>'Расслабленные походы','en'=>'Slow hikes','de'=>'Gemütliche Wanderungen']) ?></span>
                        <?= icon('chev-down', 'ms-auto') ?>
                    </button>
                    <div class="seasons-desc">
                        <p><?= t(['ru'=>'Ровные дорожки вдоль озера и леса, скамейки с видом и никакого спешащего графика. Можно с детьми и собакой.','en'=>'Flat paths along the lake and forest, benches with a view and no rushing schedule. Fine with kids and a dog.','de'=>'Ebеne Wege an See und Wald, Bänke mit Aussicht und kein Zeitdruck. Auch mit Kindern und Hund.']) ?></p>
                    </div>
                </div>
            </div>
            <a href="<?= url('guide.php') ?>" class="seasons-link" data-inline-key="seasons-link">
                <?= t(['ru'=>'Открыть путеводитель','en'=>'Explore the guide','de'=>'Reiseführer öffnen']) ?>
                <?= icon('arrow-right', 'ms-1') ?>
            </a>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="section-title mb-4" data-inline-key="hotel-cta-title">
                    <?= t(['ru'=>'Увидимся в Райте.','en'=>'See you in Reith.','de'=>'Bis bald in Reith.']) ?>
                </h2>
                <a href="<?= url('apartments.php') ?>" class="btn btn-hero btn-lg px-5" data-inline-key="hotel-cta-button">
                    <?= t(['ru'=>'Выбрать апартамент','en'=>'Choose your apartment','de'=>'Apartment wählen']) ?>
                    <?= icon('arrow-right', 'ms-1') ?>
                </a>
            </div>
        </div>
    </div>
</section>

<script>
/* floor plan switcher */
document.addEventListener('DOMContentLoaded', function () {
    var tabs = document.querySelector('.floor-tabs');
    var img = document.querySelector('[data-floor-img]');
    var link = document.querySelector('[data-floor-link]');
    var pdf = document.querySelector('[data-floor-pdf]');
    if (!tabs || !img || !link) return;
    var plans = <?= json_encode([1 => url('assets/img/hotel/floors/floor-1.png'), 2 => url('assets/img/hotel/floors/floor-2.png'), 3 => url('assets/img/hotel/floors/floor-3.png')]) ?>;
    var pdfs = <?= json_encode([1 => url('assets/img/hotel/floors/floor-1.pdf'), 2 => url('assets/img/hotel/floors/floor-2.pdf'), 3 => url('assets/img/hotel/floors/floor-3.pdf')]) ?>;
    tabs.addEventListener('click', function (ev) {
        var btn = ev.target.closest('[data-floor]');
        if (!btn || !plans[btn.getAttribute('data-floor')]) return;
        var f = btn.getAttribute('data-floor');
        tabs.querySelectorAll('[data-floor]').forEach(function (b) {
            var on = b === btn;
            b.classList.toggle('active', on);
            b.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        img.setAttribute('src', plans[f]);
        img.setAttribute('alt', btn.textContent.trim());
        link.setAttribute('href', plans[f]);
        if (pdf && pdfs[f]) pdf.setAttribute('href', pdfs[f]);
    });
});

/* seasons accordion: one open at a time */
document.addEventListener('DOMContentLoaded', function () {
    var acc = document.querySelector('[data-seasons-acc]');
    if (!acc) return;
    acc.addEventListener('click', function (ev) {
        var btn = ev.target.closest('.seasons-row');
        if (!btn) return;
        var willOpen = btn.getAttribute('aria-expanded') !== 'true';
        acc.querySelectorAll('.seasons-row').forEach(function (b) {
            b.setAttribute('aria-expanded', 'false');
        });
        btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
