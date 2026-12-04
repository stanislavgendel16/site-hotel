<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';
requirePublishedPage('apartments');

$currentPage = 'apartments';
$pageTitle = t(['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments']) . ' · TOPTIME';
$pageDescription = t([
    'ru' => 'Все 11 апартаментов TOPTIME в Reith bei Seefeld. Полная кухня, самозаселение 24/7.',
    'en' => 'All 11 TOPTIME apartments in Reith bei Seefeld. Full kitchen, self check-in 24/7.',
    'de' => 'Alle 11 TOPTIME Apartments in Reith bei Seefeld. Volle Küche, Self-Check-in 24/7.'
]);

$rooms = [];
try {
    $stmt = getDB()->query('SELECT * FROM rooms WHERE is_active = 1 ORDER BY sort_order, id');
    $rooms = $stmt->fetchAll();
} catch (Exception $e) {
    $baseAm = ['kitchen', 'wifi', 'dishwasher', 'coffee', 'tv'];
    $balcAm = ['kitchen', 'wifi', 'dishwasher', 'coffee', 'tv', 'balcony'];
    $rooms = [
        ['slug'=>'alm','floor'=>1,'name_ru'=>'Alm','name_en'=>'Alm','short_desc_ru'=>'Уютный апартамент с видом на горы','area'=>45,'bedrooms'=>1,'bathrooms'=>1,'beds'=>3,'max_guests'=>3,'price_from'=>120,'has_sauna'=>0,'amenities'=>$balcAm],
        ['slug'=>'gipfel','floor'=>3,'name_ru'=>'Gipfel','name_en'=>'Gipfel','short_desc_ru'=>'Просторный апартамент на верхнем этаже','area'=>55,'bedrooms'=>1,'bathrooms'=>1,'beds'=>4,'max_guests'=>4,'price_from'=>140,'has_sauna'=>0,'amenities'=>$balcAm],
        ['slug'=>'karwendel','floor'=>2,'name_ru'=>'Karwendel','name_en'=>'Karwendel','short_desc_ru'=>'Светлый апартамент с большой гостиной','area'=>52,'bedrooms'=>1,'bathrooms'=>1,'beds'=>3,'max_guests'=>4,'price_from'=>135,'has_sauna'=>0,'amenities'=>$baseAm],
        ['slug'=>'kiefer','floor'=>1,'name_ru'=>'Kiefer','name_en'=>'Kiefer','short_desc_ru'=>'Компактный и функциональный','area'=>42,'bedrooms'=>1,'bathrooms'=>1,'beds'=>2,'max_guests'=>3,'price_from'=>110,'has_sauna'=>0,'amenities'=>$baseAm],
        ['slug'=>'laerche','floor'=>2,'name_ru'=>'Lärche','name_en'=>'Lärche','short_desc_ru'=>'Тёплый деревянный интерьер','area'=>48,'bedrooms'=>1,'bathrooms'=>1,'beds'=>3,'max_guests'=>3,'price_from'=>125,'has_sauna'=>0,'amenities'=>$balcAm],
        ['slug'=>'rosshuette','floor'=>3,'name_ru'=>'Rosshütte','name_en'=>'Rosshütte','short_desc_ru'=>'С видом на долину','area'=>50,'bedrooms'=>1,'bathrooms'=>1,'beds'=>4,'max_guests'=>4,'price_from'=>130,'has_sauna'=>0,'amenities'=>$balcAm],
        ['slug'=>'wetterstein','floor'=>3,'name_ru'=>'Wetterstein','name_en'=>'Wetterstein','short_desc_ru'=>'Премиум с сауной','area'=>75,'bedrooms'=>2,'bathrooms'=>3,'beds'=>6,'max_guests'=>6,'price_from'=>220,'has_sauna'=>1,'amenities'=>['kitchen','wifi','dishwasher','coffee','tv','sauna','balcony']],
        ['slug'=>'wildsee','floor'=>2,'name_ru'=>'Wildsee','name_en'=>'Wildsee','short_desc_ru'=>'Семейный апартамент','area'=>58,'bedrooms'=>2,'bathrooms'=>1,'beds'=>5,'max_guests'=>5,'price_from'=>155,'has_sauna'=>0,'amenities'=>$baseAm],
        ['slug'=>'zirbe','floor'=>1,'name_ru'=>'Zirbe','name_en'=>'Zirbe','short_desc_ru'=>'Аромат цедры, спокойствие','area'=>46,'bedrooms'=>1,'bathrooms'=>1,'beds'=>2,'max_guests'=>3,'price_from'=>118,'has_sauna'=>0,'amenities'=>$baseAm],
        ['slug'=>'deluxe','floor'=>3,'name_ru'=>'Deluxe Suite','name_en'=>'Deluxe Suite','short_desc_ru'=>'Люкс: 2 спальни, 3 санузла, сауна','area'=>85,'bedrooms'=>2,'bathrooms'=>3,'beds'=>6,'max_guests'=>6,'price_from'=>280,'has_sauna'=>1,'amenities'=>['kitchen','wifi','dishwasher','coffee','tv','sauna','balcony','washer']],
        ['slug'=>'alpenrose','floor'=>2,'name_ru'=>'Alpenrose','name_en'=>'Alpenrose','short_desc_ru'=>'С видом на цветущие луга и горы','area'=>54,'bedrooms'=>2,'bathrooms'=>1,'beds'=>4,'max_guests'=>4,'price_from'=>145,'has_sauna'=>0,'amenities'=>$balcAm],
    ];
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="mb-4">
            <h1 class="section-title"><?= t(['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments']) ?></h1>
            <p class="section-subtitle">
                <?= t([
                    'ru' => 'Все апартаменты оборудованы одинаково комфортно: полная кухня, посуда, кофемашина, холодильник, интернет, постельное бельё и полотенца. Отличаются площадью, количеством спален и наличием сауны.',
                    'en' => 'All apartments are equally comfortable: full kitchen, dishes, coffee machine, fridge, internet, linens and towels. They differ in size, number of bedrooms and sauna.',
                    'de' => 'Alle Apartments sind gleich komfortabel ausgestattet: volle Küche, Geschirr, Kaffeemaschine, Kühlschrank, Internet, Bettwäsche und Handtücher. Unterschiedliche Größe, Schlafzimmer und Sauna.'
                ]) ?>
            </p>
        </div>

        <form class="flt-bar mb-4" id="room-filters" onsubmit="return false">
            <div class="flt-field">
                <span class="flt-label" id="flt-guests-label"><?= t(['ru'=>'Гости','en'=>'Guests','de'=>'Gäste']) ?></span>
                <div class="flt-dropdown" data-dropdown>
                    <button type="button" class="flt-dropdown-toggle" id="flt-guests" data-value="0" aria-haspopup="listbox" aria-expanded="false" aria-labelledby="flt-guests-label flt-guests">
                        <span class="flt-dropdown-label"><?= t(['ru'=>'Любое число','en'=>'Any','de'=>'Alle']) ?></span>
                    </button>
                    <div class="flt-dropdown-menu d-none" role="listbox" aria-labelledby="flt-guests-label">
                        <button type="button" role="option" data-value="0" aria-selected="true" class="flt-option is-active"><?= t(['ru'=>'Любое число','en'=>'Any','de'=>'Alle']) ?></button>
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                        <button type="button" role="option" data-value="<?= $i ?>" aria-selected="false" class="flt-option"><?= $i ?>+</button>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
            <div class="flt-field">
                <span class="flt-label" id="flt-bedrooms-label"><?= t(['ru'=>'Спальни','en'=>'Bedrooms','de'=>'Schlafzimmer']) ?></span>
                <div class="flt-dropdown" data-dropdown>
                    <button type="button" class="flt-dropdown-toggle" id="flt-bedrooms" data-value="0" aria-haspopup="listbox" aria-expanded="false" aria-labelledby="flt-bedrooms-label flt-bedrooms">
                        <span class="flt-dropdown-label"><?= t(['ru'=>'Любые','en'=>'Any','de'=>'Alle']) ?></span>
                    </button>
                    <div class="flt-dropdown-menu d-none" role="listbox" aria-labelledby="flt-bedrooms-label">
                        <button type="button" role="option" data-value="0" aria-selected="true" class="flt-option is-active"><?= t(['ru'=>'Любые','en'=>'Any','de'=>'Alle']) ?></button>
                        <button type="button" role="option" data-value="1" aria-selected="false" class="flt-option">1</button>
                        <button type="button" role="option" data-value="2" aria-selected="false" class="flt-option">2+</button>
                    </div>
                </div>
            </div>
            <div class="flt-field">
                <span class="flt-label" id="flt-price-label"><?= t(['ru'=>'Цена до','en'=>'Price up to','de'=>'Preis bis']) ?></span>
                <div class="flt-dropdown" data-dropdown>
                    <button type="button" class="flt-dropdown-toggle" id="flt-price" data-value="0" aria-haspopup="listbox" aria-expanded="false" aria-labelledby="flt-price-label flt-price">
                        <span class="flt-dropdown-label"><?= t(['ru'=>'Любая','en'=>'Any','de'=>'Alle']) ?></span>
                    </button>
                    <div class="flt-dropdown-menu d-none" role="listbox" aria-labelledby="flt-price-label">
                        <button type="button" role="option" data-value="0" aria-selected="true" class="flt-option is-active"><?= t(['ru'=>'Любая','en'=>'Any','de'=>'Alle']) ?></button>
                        <button type="button" role="option" data-value="130" aria-selected="false" class="flt-option">€130</button>
                        <button type="button" role="option" data-value="160" aria-selected="false" class="flt-option">€160</button>
                        <button type="button" role="option" data-value="200" aria-selected="false" class="flt-option">€200</button>
                        <button type="button" role="option" data-value="300" aria-selected="false" class="flt-option">€300</button>
                    </div>
                </div>
            </div>
            <div class="flt-field flt-floors">
                <span class="flt-label" id="flt-floor-label"><?= t(['ru'=>'Этаж','en'=>'Floor','de'=>'Etage']) ?></span>
                <div class="flt-dropdown" id="flt-floor-dd" data-dropdown>
                    <button type="button" class="flt-dropdown-toggle" id="flt-floor-toggle" aria-haspopup="true" aria-expanded="false" aria-labelledby="flt-floor-label flt-floor-toggle">
                        <span class="flt-dropdown-label" id="flt-floor-text"><?= t(['ru'=>'Все этажи','en'=>'All floors','de'=>'Alle Etagen']) ?></span>
                    </button>
                    <div class="flt-dropdown-menu flt-dropdown-menu--row d-none" id="flt-floor-menu" role="group" aria-labelledby="flt-floor-label">
                        <?php for ($f = 1; $f <= 3; $f++): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input flt-floor" type="checkbox" id="flt-floor-<?= $f ?>" value="<?= $f ?>">
                            <label class="form-check-label" for="flt-floor-<?= $f ?>"><?= $f ?></label>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
            <div class="flt-checks">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="flt-sauna" value="1">
                    <label class="form-check-label" for="flt-sauna"><?= t(['ru'=>'Сауна','en'=>'Sauna','de'=>'Sauna']) ?></label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="flt-balcony" value="1">
                    <label class="form-check-label" for="flt-balcony"><?= t(['ru'=>'Балкон','en'=>'Balcony','de'=>'Balkon']) ?></label>
                </div>
            </div>
            <button type="button" class="btn btn-outline-dark btn-sm flt-reset" id="flt-reset">
                <?= t(['ru'=>'Сбросить','en'=>'Reset','de'=>'Zurücksetzen']) ?>
            </button>
            <div class="flt-count" id="flt-count" data-total="<?= count($rooms) ?>"></div>
        </form>
        <div class="alert alert-light border d-none" id="flt-empty" role="status">
            <?= t([
                'ru' => 'Ничего не найдено — ослабьте фильтры или сбросьте их.',
                'en' => 'Nothing found — loosen the filters or reset them.',
                'de' => 'Nichts gefunden — lockern Sie die Filter oder setzen Sie sie zurück.'
            ]) ?>
        </div>

        <div class="row g-4" id="rooms-grid" data-no-inline-edit title="Карточки правятся в Админка → Апартаменты">
            <?php foreach ($rooms as $room):
                $roomAm = [];
                if (!empty($room['amenities'])) {
                    $roomAm = is_string($room['amenities']) ? (json_decode($room['amenities'], true) ?: []) : (array)$room['amenities'];
                }
                $hasKitchen = in_array('kitchen', $roomAm, true);
                $hasBalcony = !empty($room['has_balcony']) || in_array('balcony', $roomAm, true);
                $hasSauna = !empty($room['has_sauna']) || in_array('sauna', $roomAm, true);
                $beds = (int)($room['beds'] ?? $room['max_guests']);
                $feats = [];
                if ($hasKitchen) $feats[] = t(['ru'=>'Кухня','en'=>'Kitchen','de'=>'Küche']);
                if ($hasBalcony) $feats[] = t(['ru'=>'Балкон','en'=>'Balcony','de'=>'Balkon']);
                if ($hasSauna) $feats[] = t(['ru'=>'Сауна','en'=>'Sauna','de'=>'Sauna']);
            ?>
            <div class="col-md-6 col-lg-4 room-col"
                 data-guests="<?= (int)$room['max_guests'] ?>"
                 data-bedrooms="<?= (int)$room['bedrooms'] ?>"
                 data-price="<?= (int)$room['price_from'] ?>"
                 data-sauna="<?= $hasSauna ? 1 : 0 ?>"
                 data-balcony="<?= $hasBalcony ? 1 : 0 ?>"
                 data-floor="<?= (int)($room['floor'] ?? 0) ?>">
                <a href="<?= url('apartment.php?slug=' . urlencode($room['slug'])) ?>" class="text-decoration-none text-dark">
                    <div class="room-card">
                        <div class="room-card-img position-relative">
                            <?php $cardImg = roomMainImageUrl($room); ?>
                            <?php if ($cardImg): ?>
                            <img src="<?= e($cardImg) ?>" alt="<?= e($room['name_ru']) ?>" class="w-100 h-100" style="object-fit:cover;aspect-ratio:4/3">
                            <?php else: ?>
                            <div class="img-placeholder w-100 h-100" style="aspect-ratio:4/3">
                                <span><?= e(t(['ru'=>$room['name_ru'],'en'=>$room['name_en'] ?? $room['name_ru']])) ?></span>
                            </div>
                            <?php endif; ?>
                            <?php if ($hasSauna): ?>
                            <span class="badge bg-dark position-absolute top-0 end-0 m-2">Sauna</span>
                            <?php endif; ?>
                        </div>
                        <div class="room-card-body">
                            <h3 class="room-card-title">
                                <?= e(t(['ru'=>$room['name_ru'],'en'=>$room['name_en'] ?? $room['name_ru']])) ?>
                            </h3>
                            <p class="text-muted small mb-3"><?= e($room['short_desc_ru'] ?? '') ?></p>
                            <div class="room-meta mb-2">
                                <span><?= icon('area') ?> <?= (int)$room['area'] ?> м²</span>
                                <span><?= icon('bed') ?> <?= $beds ?></span>
                                <span><?= icon('bath') ?> <?= (int)($room['bathrooms'] ?? 1) ?></span>
                                <span><?= icon('users') ?> <?= (int)$room['max_guests'] ?></span>
                                <?php if ((int)($room['floor'] ?? 0) > 0): ?>
                                <span><?= icon('layers') ?> <?= e(floorLabel((int)$room['floor'])) ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if ($feats): ?>
                            <p class="room-features"><?= e(implode(' · ', $feats)) ?></p>
                            <?php endif; ?>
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
    </div>
</section>

<script src="<?= url('assets/js/apartment-filters.js') ?>" defer></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
