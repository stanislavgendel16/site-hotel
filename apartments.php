<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';
requirePublishedPage('apartments');

$currentPage = 'apartments';
$pageTitle = t(['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments']) . ' · TOPTIME';
$pageDescription = t([
    'ru' => 'Все 10 апартаментов TOPTIME в Reith bei Seefeld. Полная кухня, самозаселение 24/7.',
    'en' => 'All 10 TOPTIME apartments in Reith bei Seefeld. Full kitchen, self check-in 24/7.',
    'de' => 'Alle 10 TOPTIME Apartments in Reith bei Seefeld. Volle Küche, Self-Check-in 24/7.'
]);

$rooms = [];
try {
    $stmt = getDB()->query('SELECT * FROM rooms WHERE is_active = 1 ORDER BY sort_order, id');
    $rooms = $stmt->fetchAll();
} catch (Exception $e) {
    $rooms = [
        ['slug'=>'alm','name_ru'=>'Alm','name_en'=>'Alm','short_desc_ru'=>'Уютный апартамент с видом на горы','area'=>45,'bedrooms'=>1,'bathrooms'=>1,'max_guests'=>3,'price_from'=>120,'has_sauna'=>0],
        ['slug'=>'gipfel','name_ru'=>'Gipfel','name_en'=>'Gipfel','short_desc_ru'=>'Просторный апартамент на верхнем этаже','area'=>55,'bedrooms'=>1,'bathrooms'=>1,'max_guests'=>4,'price_from'=>140,'has_sauna'=>0],
        ['slug'=>'karwendel','name_ru'=>'Karwendel','name_en'=>'Karwendel','short_desc_ru'=>'Светлый апартамент с большой гостиной','area'=>52,'bedrooms'=>1,'bathrooms'=>1,'max_guests'=>4,'price_from'=>135,'has_sauna'=>0],
        ['slug'=>'kiefer','name_ru'=>'Kiefer','name_en'=>'Kiefer','short_desc_ru'=>'Компактный и функциональный','area'=>42,'bedrooms'=>1,'bathrooms'=>1,'max_guests'=>3,'price_from'=>110,'has_sauna'=>0],
        ['slug'=>'laerche','name_ru'=>'Lärche','name_en'=>'Lärche','short_desc_ru'=>'Тёплый деревянный интерьер','area'=>48,'bedrooms'=>1,'bathrooms'=>1,'max_guests'=>3,'price_from'=>125,'has_sauna'=>0],
        ['slug'=>'rosshuette','name_ru'=>'Rosshütte','name_en'=>'Rosshütte','short_desc_ru'=>'С видом на долину','area'=>50,'bedrooms'=>1,'bathrooms'=>1,'max_guests'=>4,'price_from'=>130,'has_sauna'=>0],
        ['slug'=>'wetterstein','name_ru'=>'Wetterstein','name_en'=>'Wetterstein','short_desc_ru'=>'Премиум с сауной','area'=>75,'bedrooms'=>2,'bathrooms'=>3,'max_guests'=>6,'price_from'=>220,'has_sauna'=>1],
        ['slug'=>'wildsee','name_ru'=>'Wildsee','name_en'=>'Wildsee','short_desc_ru'=>'Семейный апартамент','area'=>58,'bedrooms'=>2,'bathrooms'=>1,'max_guests'=>5,'price_from'=>155,'has_sauna'=>0],
        ['slug'=>'zirbe','name_ru'=>'Zirbe','name_en'=>'Zirbe','short_desc_ru'=>'Аромат цедры, спокойствие','area'=>46,'bedrooms'=>1,'bathrooms'=>1,'max_guests'=>3,'price_from'=>118,'has_sauna'=>0],
        ['slug'=>'deluxe','name_ru'=>'Deluxe Suite','name_en'=>'Deluxe Suite','short_desc_ru'=>'Люкс: 2 спальни, 3 санузла, сауна','area'=>85,'bedrooms'=>2,'bathrooms'=>3,'max_guests'=>6,'price_from'=>280,'has_sauna'=>1],
    ];
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="mb-5">
            <h1 class="section-title"><?= t(['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments']) ?></h1>
            <p class="section-subtitle">
                <?= t([
                    'ru' => 'Все апартаменты оборудованы одинаково комфортно: полная кухня, посуда, кофемашина, холодильник, интернет, постельное бельё и полотенца. Отличаются площадью, количеством спален и наличием сауны.',
                    'en' => 'All apartments are equally comfortable: full kitchen, dishes, coffee machine, fridge, internet, linens and towels. They differ in size, number of bedrooms and sauna.',
                    'de' => 'Alle Apartments sind gleich komfortabel ausgestattet: volle Küche, Geschirr, Kaffeemaschine, Kühlschrank, Internet, Bettwäsche und Handtücher. Unterschiedliche Größe, Schlafzimmer und Sauna.'
                ]) ?>
            </p>
        </div>
        
        <div class="row g-4" data-no-inline-edit title="Карточки правятся в Админка → Апартаменты">
            <?php foreach ($rooms as $room): ?>
            <div class="col-md-6 col-lg-4">
                <a href="<?= url('apartment.php?slug=' . urlencode($room['slug'])) ?>" class="text-decoration-none text-dark">
                    <div class="room-card">
                        <div class="room-card-img position-relative">
                            <?php if (!empty($room['main_image'])): ?>
                            <img src="<?= e(mediaUrl($room['main_image'])) ?>" alt="<?= e($room['name_ru']) ?>" class="w-100 h-100" style="object-fit:cover;aspect-ratio:4/3">
                            <?php else: ?>
                            <div class="img-placeholder w-100 h-100" style="aspect-ratio:4/3">
                                <span><?= e(t(['ru'=>$room['name_ru'],'en'=>$room['name_en'] ?? $room['name_ru']])) ?></span>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($room['has_sauna'])): ?>
                            <span class="badge bg-dark position-absolute top-0 end-0 m-2">Sauna</span>
                            <?php endif; ?>
                        </div>
                        <div class="room-card-body">
                            <h3 class="room-card-title">
                                <?= e(t(['ru'=>$room['name_ru'],'en'=>$room['name_en'] ?? $room['name_ru']])) ?>
                            </h3>
                            <p class="text-muted small mb-3"><?= e($room['short_desc_ru'] ?? '') ?></p>
                            <div class="room-meta mb-3">
                                <span><i class="bi bi-rulers"></i> <?= (int)$room['area'] ?> м²</span>
                                <span><i class="bi bi-door-open"></i> <?= (int)$room['bedrooms'] ?></span>
                                <span><i class="bi bi-droplet"></i> <?= (int)($room['bathrooms'] ?? 1) ?></span>
                                <span><i class="bi bi-people"></i> <?= (int)$room['max_guests'] ?></span>
                            </div>
                            <div class="room-price">
                                от €<?= number_format((float)$room['price_from'], 0) ?>
                                <small class="text-muted fw-normal fs-6">/ <?= t(['ru'=>'ночь','en'=>'night','de'=>'Nacht']) ?></small>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
