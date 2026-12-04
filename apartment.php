<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';
requirePublishedPage('apartments');

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') {
    header('Location: ' . url('apartments.php'));
    exit;
}

$room = null;
try {
    $stmt = getDB()->prepare('SELECT * FROM rooms WHERE slug = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$slug]);
    $room = $stmt->fetch();
} catch (Exception $e) {
    $room = null;
}

if (!$room) {
    header('Location: ' . url('apartments.php'));
    exit;
}

$amenitiesMap = [
    'kitchen' => ['ru'=>'Кухня','en'=>'Kitchen','de'=>'Küche'],
    'wifi' => ['ru'=>'Wi-Fi','en'=>'Wi-Fi','de'=>'WLAN'],
    'dishwasher' => ['ru'=>'Посудомойка','en'=>'Dishwasher','de'=>'Geschirrspüler'],
    'coffee' => ['ru'=>'Кофемашина','en'=>'Coffee machine','de'=>'Kaffeemaschine'],
    'tv' => ['ru'=>'ТВ','en'=>'TV','de'=>'TV'],
    'balcony' => ['ru'=>'Балкон','en'=>'Balcony','de'=>'Balkon'],
    'sauna' => ['ru'=>'Сауна','en'=>'Sauna','de'=>'Sauna'],
    'washer' => ['ru'=>'Стиральная машина','en'=>'Washing machine','de'=>'Waschmaschine'],
];
$amenities = [];
if (!empty($room['amenities'])) {
    $decoded = is_string($room['amenities']) ? json_decode($room['amenities'], true) : $room['amenities'];
    if (is_array($decoded)) $amenities = $decoded;
}
$gallery = roomGalleryUrls($room);
$mainImage = roomMainImageUrl($room);
if ($mainImage && !in_array($mainImage, $gallery, true)) {
    array_unshift($gallery, $mainImage);
}

// Similar apartments: manual admin selection first, automatic fallback
// (same floor, then closest area and price).
$similarRooms = [];
try {
    $manualIds = [];
    if (!empty($room['similar_room_ids'])) {
        $decodedSim = is_string($room['similar_room_ids']) ? json_decode($room['similar_room_ids'], true) : $room['similar_room_ids'];
        if (is_array($decodedSim)) $manualIds = array_values(array_filter(array_map('intval', $decodedSim)));
    }
    if ($manualIds) {
        $ph = implode(',', array_fill(0, count($manualIds), '?'));
        $stSim = getDB()->prepare("SELECT * FROM rooms WHERE is_active = 1 AND id IN ($ph) AND id != ? ORDER BY FIELD(id, $ph)");
        $stSim->execute(array_merge($manualIds, [(int)$room['id']], $manualIds));
        $similarRooms = array_slice($stSim->fetchAll(), 0, 4);
    }
    if (!$similarRooms) {
        $stSim = getDB()->prepare('SELECT * FROM rooms WHERE is_active = 1 AND id != ? ORDER BY (floor = ?) DESC, ABS(area - ?), ABS(price_from - ?) LIMIT 4');
        $stSim->execute([(int)$room['id'], (int)($room['floor'] ?? 0), (float)$room['area'], (float)$room['price_from']]);
        $similarRooms = $stSim->fetchAll();
    }
} catch (Exception $e) {
    $similarRooms = [];
}

$currentPage = 'apartments';
$inlinePageKey = 'apartment-' . $room['slug'];
$pageTitle = e(t(['ru'=>$room['name_ru'],'en'=>$room['name_en'] ?? $room['name_ru']])) . ' · TOPTIME';
$pageDescription = $room['short_desc_ru'] ?? '';
$useLightbox = true;

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url() ?>"><?= t(['ru'=>'Главная','en'=>'Home','de'=>'Start']) ?></a></li>
                <li class="breadcrumb-item"><a href="<?= url('apartments.php') ?>"><?= t(['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments']) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e(t(['ru'=>$room['name_ru'],'en'=>$room['name_en'] ?? $room['name_ru']])) ?></li>
            </ol>
        </nav>

        <div class="row g-5">
            <div class="col-lg-7">
<?php if ($gallery): ?>
                <div class="apt-gallery" data-apt-gallery>
                    <div class="apt-main">
                        <a href="<?= e($gallery[0]) ?>" class="glightbox" data-gallery="room" data-apt-main-link>
                            <img src="<?= e($gallery[0]) ?>" alt="<?= e($room['name_ru']) ?>" data-apt-main-img>
                        </a>
                        <?php if (count($gallery) > 1): ?>
                        <button type="button" class="apt-arrow prev" data-apt-prev aria-label="<?= e(t(['ru'=>'Предыдущее фото','en'=>'Previous photo','de'=>'Vorheriges Foto'])) ?>"><?= icon('arrow-left') ?></button>
                        <button type="button" class="apt-arrow next" data-apt-next aria-label="<?= e(t(['ru'=>'Следующее фото','en'=>'Next photo','de'=>'Nächstes Foto'])) ?>"><?= icon('arrow-right') ?></button>
                        <span class="apt-counter"><span data-apt-index>1</span> / <?= count($gallery) ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if (count($gallery) > 1): ?>
                    <div class="apt-thumbs" data-apt-thumbs>
                        <?php foreach ($gallery as $i => $img): ?>
                        <button type="button" class="apt-thumb<?= $i === 0 ? ' active' : '' ?>" data-apt-thumb="<?= $i ?>" data-full="<?= e($img) ?>" aria-label="<?= e(t(['ru'=>'Фото','en'=>'Photo','de'=>'Foto'])) ?> <?= $i + 1 ?>">
                            <img src="<?= e($img) ?>" alt="" loading="lazy" draggable="false">
                        </button>
                        <?php endforeach; ?>
                    </div>
                    <?php foreach (array_slice($gallery, 1) as $img): ?>
                    <a href="<?= e($img) ?>" class="glightbox apt-hidden-link" data-gallery="room" aria-hidden="true" tabindex="-1"></a>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                                <?php else: ?>
                <div class="img-placeholder rounded mb-3" style="aspect-ratio:16/10;min-height:320px">
                    <span class="fs-4"><?= e(t(['ru'=>$room['name_ru'],'en'=>$room['name_en'] ?? $room['name_ru']])) ?></span>
                </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-5">
                <h1 class="section-title mb-2">
                    <?= e(t(['ru'=>$room['name_ru'],'en'=>$room['name_en'] ?? $room['name_ru']])) ?>
                </h1>
                <p class="text-muted mb-4"><?= e($room['short_desc_ru'] ?? '') ?></p>

                <?php $bedCount = (int)($room['beds'] ?? $room['max_guests']); ?>
                <ul class="list-unstyled d-flex flex-wrap gap-3 mb-4 room-meta">
                    <li><?= icon('area') ?> <?= (int)$room['area'] ?> м²</li>
                    <li><?= icon('bed') ?> <?= (int)$room['bedrooms'] ?> <?= e(bedroomWord((int)$room['bedrooms'])) ?> · <?= $bedCount ?> <?= e(bedWord($bedCount)) ?></li>
                    <li><?= icon('bath') ?> <?= (int)($room['bathrooms'] ?? 1) ?> <?= e(bathroomWord((int)($room['bathrooms'] ?? 1))) ?></li>
                    <li><?= icon('users') ?> <?= (int)$room['max_guests'] ?> <?= e(guestWord((int)$room['max_guests'])) ?></li>
                    <?php $floorNum = (int)($room['floor'] ?? 0); ?>
                    <?php if ($floorNum >= 1 && $floorNum <= 3): ?>
                    <li><?= icon('layers') ?> <a href="<?= url('hotel.php?floor=' . $floorNum . '#floors') ?>"><?= e(floorLabel($floorNum)) ?> · <?= e(t(['ru'=>'схема','en'=>'plan','de'=>'Plan'])) ?></a></li>
                    <?php endif; ?>
                    <?php if (!empty($room['has_sauna'])): ?>
                    <li><span class="badge bg-dark">Sauna</span></li>
                    <?php endif; ?>
                </ul>

                <p class="room-price mb-4">
                    от €<?= number_format((float)$room['price_from'], 0) ?>
                    <small class="text-muted fw-normal fs-6">/ <?= t(['ru'=>'ночь','en'=>'night','de'=>'Nacht']) ?></small>
                </p>

                <p>
                    <a href="<?= url('booking.php?apartment=' . urlencode($room['slug'])) ?>" class="btn btn-hero btn-lg w-100">
                        <?= icon('calendar', 'me-2') ?>
                        <?= t(['ru'=>'Забронировать','en'=>'Book this apartment','de'=>'Dieses Apartment buchen']) ?>
                    </a>
                </p>

                <?php if ($amenities): ?>
                <h2 class="h5 mb-3"><?= t(['ru'=>'Удобства','en'=>'Amenities','de'=>'Ausstattung']) ?></h2>
                <ul class="list-unstyled d-flex flex-wrap gap-2">
                    <?php foreach ($amenities as $a): ?>
                        <?php if (isset($amenitiesMap[$a])): ?>
                        <li><span class="badge rounded-pill bg-sand text-dark border px-3 py-2"><?= e(t($amenitiesMap[$a])) ?></span></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($room['full_desc_ru'])): ?>
        <div class="row mt-5">
            <div class="col-lg-8">
                <h2 class="h4 mb-3"><?= t(['ru'=>'Описание','en'=>'Description','de'=>'Beschreibung']) ?></h2>
                <div class="text-muted" data-no-inline-edit>
                    <?= nl2br(e($room['full_desc_ru'])) ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($similarRooms): ?>
        <div class="mt-5" data-no-inline-edit>
            <div class="d-flex justify-content-between align-items-end mb-4">
                <h2 class="h4 mb-0"><?= t(['ru'=>'Похожие апартаменты','en'=>'Similar apartments','de'=>'Ähnliche Apartments']) ?></h2>
                <a href="<?= url('apartments.php') ?>" class="content-link text-nowrap ms-3"><?= t(['ru'=>'Все апартаменты','en'=>'All apartments','de'=>'Alle Apartments']) ?> <?= icon('arrow-right', 'ms-1') ?></a>
            </div>
            <div class="row g-4">
                <?php foreach ($similarRooms as $sr): ?>
                <div class="col-md-6 col-lg-3">
                    <a href="<?= url('apartment.php?slug=' . urlencode($sr['slug'])) ?>" class="text-decoration-none text-dark">
                        <div class="room-card">
                            <div class="room-card-img img-placeholder">
                                <?php $srImg = roomMainImageUrl($sr); ?>
                                <?php if ($srImg): ?>
                                <img src="<?= e($srImg) ?>" alt="<?= e($sr['name_ru']) ?>" class="w-100 h-100" style="object-fit:cover" loading="lazy">
                                <?php else: ?>
                                <span><?= e(t(['ru'=>$sr['name_ru'],'en'=>$sr['name_en'] ?? $sr['name_ru']])) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="room-card-body">
                                <h3 class="room-card-title fs-5"><?= e(t(['ru'=>$sr['name_ru'],'en'=>$sr['name_en'] ?? $sr['name_ru']])) ?></h3>
                                <?php $srBeds = (int)($sr['beds'] ?? $sr['max_guests']); ?>
                                <div class="room-meta small mb-3">
                                    <span><?= icon('area') ?> <?= (int)$sr['area'] ?> м²</span>
                                    <span><?= icon('bed') ?> <?= $srBeds ?></span>
                                    <span><?= icon('users') ?> <?= (int)$sr['max_guests'] ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="room-price">от €<?= number_format((float)$sr['price_from'], 0) ?></div>
                                    <span class="btn btn-outline-dark btn-sm"><?= t(['ru'=>'Подробнее','en'=>'Details','de'=>'Details']) ?> <?= icon('arrow-right', 'ms-1') ?></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
/* apt-gallery */
(function () {
    document.querySelectorAll('[data-apt-gallery]').forEach(function (gal) {
        var link = gal.querySelector('[data-apt-main-link]');
        var img = gal.querySelector('[data-apt-main-img]');
        var thumbs = Array.prototype.slice.call(gal.querySelectorAll('[data-apt-thumb]'));
        var indexEl = gal.querySelector('[data-apt-index]');
        var current = 0;
        if (!link || !img || !thumbs.length) return;
        function show(i) {
            current = (i + thumbs.length) % thumbs.length;
            var full = thumbs[current].getAttribute('data-full');
            img.setAttribute('src', full);
            link.setAttribute('href', full);
            if (indexEl) indexEl.textContent = String(current + 1);
            thumbs.forEach(function (t, k) {
                t.classList.toggle('active', k === current);
                if (k === current && t.scrollIntoView) t.scrollIntoView({block: 'nearest', inline: 'nearest'});
            });
        }
        thumbs.forEach(function (t, i) { t.addEventListener('click', function () { show(i); }); });
        var prev = gal.querySelector('[data-apt-prev]');
        var next = gal.querySelector('[data-apt-next]');
        if (prev) prev.addEventListener('click', function () { show(current - 1); });
        if (next) next.addEventListener('click', function () { show(current + 1); });
    });
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
