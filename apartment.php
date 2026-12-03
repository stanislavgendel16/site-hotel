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
$gallery = getGallery($room['gallery'] ?? '[]');
$mainImage = $room['main_image'] ?? '';
if ($mainImage && !in_array($mainImage, $gallery, true)) {
    array_unshift($gallery, $mainImage);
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
                <div class="gallery-main mb-3">
                    <a href="<?= e(mediaUrl($gallery[0])) ?>" class="glightbox" data-gallery="room">
                        <img src="<?= e(mediaUrl($gallery[0])) ?>" alt="<?= e($room['name_ru']) ?>" class="w-100 rounded" style="aspect-ratio:16/10;object-fit:cover">
                    </a>
                </div>
                <?php if (count($gallery) > 1): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($gallery, 1) as $img): ?>
                    <div class="col-3">
                        <a href="<?= e(mediaUrl($img)) ?>" class="glightbox d-block" data-gallery="room">
                            <img src="<?= e(mediaUrl($img)) ?>" alt="" class="w-100 rounded" style="aspect-ratio:1;object-fit:cover">
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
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
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
