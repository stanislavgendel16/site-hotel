<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['admin_csrf'];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$room = [
    'slug' => '', 'name_ru' => '', 'name_en' => '', 'name_de' => '',
    'short_desc_ru' => '', 'short_desc_en' => '', 'full_desc_ru' => '', 'full_desc_en' => '',
    'area' => 45, 'bedrooms' => 1, 'bathrooms' => 1, 'beds' => 2, 'max_guests' => 2, 'floor' => 0,
    'has_sauna' => 0, 'has_balcony' => 0, 'price_from' => 100, 'sort_order' => 0,
    'is_active' => 1, 'is_featured' => 0, 'amenities' => '[]', 'main_image' => '', 'gallery' => '[]', 'similar_room_ids' => ''
];
$message = '';
$error = '';

if ($id > 0) {
    try {
        $stmt = getDB()->prepare('SELECT * FROM rooms WHERE id = ?');
        $stmt->execute([$id]);
        $found = $stmt->fetch();
        if ($found) {
            $room = array_merge($room, $found);
        } else {
            $error = 'Апартамент не найден';
            $id = 0;
        }
    } catch (Exception $e) {
        $error = 'Ошибка БД: ' . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrfToken, (string)($_POST['csrf_token'] ?? ''))) {
        $error = adminT('form_expired');
    } else {
        $data = [
            'slug' => trim((string)($_POST['slug'] ?? '')),
            'name_ru' => trim((string)($_POST['name_ru'] ?? '')),
            'name_en' => trim((string)($_POST['name_en'] ?? '')),
            'name_de' => trim((string)($_POST['name_de'] ?? '')),
            'short_desc_ru' => trim((string)($_POST['short_desc_ru'] ?? '')),
            'short_desc_en' => trim((string)($_POST['short_desc_en'] ?? '')),
            'full_desc_ru' => trim((string)($_POST['full_desc_ru'] ?? '')),
            'full_desc_en' => trim((string)($_POST['full_desc_en'] ?? '')),
            'area' => (float)($_POST['area'] ?? 0),
            'bedrooms' => (int)($_POST['bedrooms'] ?? 1),
            'bathrooms' => (int)($_POST['bathrooms'] ?? 1),
            'beds' => (int)($_POST['beds'] ?? 2),
            'max_guests' => (int)($_POST['max_guests'] ?? 2),
            'floor' => (int)($_POST['floor'] ?? 0),
            'has_sauna' => isset($_POST['has_sauna']) ? 1 : 0,
            'has_balcony' => isset($_POST['has_balcony']) ? 1 : 0,
            'price_from' => (float)($_POST['price_from'] ?? 0),
            'sort_order' => (int)($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'main_image' => trim((string)($_POST['main_image'] ?? '')),
            'gallery' => (string)($_POST['gallery_json'] ?? '[]'),
        ];
        $amenityList = $_POST['amenities'] ?? [];
        if (!is_array($amenityList)) $amenityList = [];
        $data['amenities'] = json_encode(array_values($amenityList), JSON_UNESCAPED_UNICODE);
        $simIds = $_POST['similar_ids'] ?? [];
        if (!is_array($simIds)) $simIds = [];
        $simIds = array_values(array_unique(array_filter(array_map('intval', $simIds), function ($v) use ($id) { return $v > 0 && $v !== $id; })));
        $data['similar_room_ids'] = $simIds ? json_encode(array_slice($simIds, 0, 4)) : '';

        // Remove main photo if requested.
        if (isset($_POST['remove_main_image'])) {
            $data['main_image'] = '';
        }

        // New main photo upload.
        $up = uploadImage('main_image_file', 'room');
        if ($up) {
            $data['main_image'] = $up;
            try { saveMediaRecord($up, (string)($_FILES['main_image_file']['name'] ?? ''), 'room', $id ?: null); } catch (Exception $e) {}
        }

        // Gallery uploads (append to the kept ones).
        if (!empty($_FILES['gallery_files']['name'][0])) {
            $gal = getGallery($data['gallery']);
            $count = count($_FILES['gallery_files']['name']);
            for ($i = 0; $i < $count; $i++) {
                if (($_FILES['gallery_files']['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) continue;
                $_FILES['_gal_tmp'] = [
                    'name' => $_FILES['gallery_files']['name'][$i],
                    'type' => $_FILES['gallery_files']['type'][$i],
                    'tmp_name' => $_FILES['gallery_files']['tmp_name'][$i],
                    'error' => $_FILES['gallery_files']['error'][$i],
                    'size' => $_FILES['gallery_files']['size'][$i],
                ];
                $fn = uploadImage('_gal_tmp', 'room_gal');
                if ($fn) {
                    $gal[] = $fn;
                    try { saveMediaRecord($fn, (string)$_FILES['gallery_files']['name'][$i], 'room', $id ?: null); } catch (Exception $e) {}
                }
            }
            $data['gallery'] = json_encode(array_values($gal), JSON_UNESCAPED_UNICODE);
        }

        if ($data['slug'] === '' || $data['name_ru'] === '') {
            $error = 'Заполните обязательные поля: Slug и название (RU).';
        } elseif (!preg_match('/^[a-z0-9-]{1,100}$/', $data['slug'])) {
            $error = 'Slug: только латиница, цифры и дефис (например: wetterstein).';
        } else {
            try {
                $pdo = getDB();
                if ($id > 0) {
                    $sql = 'UPDATE rooms SET slug=?, name_ru=?, name_en=?, name_de=?, short_desc_ru=?, short_desc_en=?, full_desc_ru=?, full_desc_en=?,
                            area=?, bedrooms=?, bathrooms=?, beds=?, max_guests=?, floor=?, has_sauna=?, has_balcony=?,
                            amenities=?, price_from=?, sort_order=?, is_active=?, is_featured=?, main_image=?, gallery=?, similar_room_ids=? WHERE id=?';
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        $data['slug'], $data['name_ru'], $data['name_en'], $data['name_de'],
                        $data['short_desc_ru'], $data['short_desc_en'], $data['full_desc_ru'], $data['full_desc_en'],
                        $data['area'], $data['bedrooms'], $data['bathrooms'], $data['beds'], $data['max_guests'], $data['floor'],
                        $data['has_sauna'], $data['has_balcony'], $data['amenities'], $data['price_from'],
                        $data['sort_order'], $data['is_active'], $data['is_featured'], $data['main_image'], $data['gallery'], $data['similar_room_ids'], $id
                    ]);
                    $message = 'Апартамент сохранён';
                } else {
                    $sql = 'INSERT INTO rooms (slug, name_ru, name_en, name_de, short_desc_ru, short_desc_en, full_desc_ru, full_desc_en, area, bedrooms, bathrooms, beds,
                            max_guests, floor, has_sauna, has_balcony, amenities, price_from, sort_order, is_active, is_featured, main_image, gallery, similar_room_ids)
                            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        $data['slug'], $data['name_ru'], $data['name_en'], $data['name_de'],
                        $data['short_desc_ru'], $data['short_desc_en'], $data['full_desc_ru'], $data['full_desc_en'],
                        $data['area'], $data['bedrooms'], $data['bathrooms'], $data['beds'], $data['max_guests'], $data['floor'],
                        $data['has_sauna'], $data['has_balcony'], $data['amenities'], $data['price_from'],
                        $data['sort_order'], $data['is_active'], $data['is_featured'], $data['main_image'], $data['gallery'], $data['similar_room_ids']
                    ]);
                    $id = (int)$pdo->lastInsertId();
                    $message = 'Апартамент создан. Можно добавить фото в галерею.';
                }
                $room = array_merge($room, $data);
            } catch (Exception $e) {
                $error = 'Ошибка сохранения: ' . $e->getMessage();
            }
        }
    }
}

$currentAmenities = [];
if (!empty($room['amenities'])) {
    $decoded = is_string($room['amenities']) ? json_decode($room['amenities'], true) : $room['amenities'];
    $currentAmenities = is_array($decoded) ? $decoded : [];
}
$gallery = getGallery((string)($room['gallery'] ?? '[]'));
$allRooms = [];
try { $allRooms = getDB()->query('SELECT id, name_ru, slug FROM rooms ORDER BY sort_order, name_ru')->fetchAll(); } catch (Exception $e) {}
$currentSimilar = [];
if (!empty($room['similar_room_ids'])) {
    $dSim = is_string($room['similar_room_ids']) ? json_decode($room['similar_room_ids'], true) : $room['similar_room_ids'];
    if (is_array($dSim)) $currentSimilar = array_map('intval', $dSim);
}
$allAmenities = [
    'kitchen' => 'Кухня',
    'wifi' => 'Wi-Fi',
    'dishwasher' => 'Посудомойка',
    'coffee' => 'Кофемашина',
    'tv' => 'ТВ',
    'balcony' => 'Балкон',
    'sauna' => 'Сауна',
    'washer' => 'Стиральная машина',
];
$pageH1 = $id > 0 ? 'Редактировать апартамент' : 'Новый апартамент';
?>
<!DOCTYPE html>
<html lang="<?= e(adminLang()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../assets/img/favicon-admin.svg">
    <title><?= e($pageH1) ?> · TOPTIME Desk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f2eb; }
        .sidebar { min-height: 100vh; background: #1a1612; color: #fff; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 0.6rem 1rem; border-radius: 4px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .brand { padding: 1.5rem 1rem; font-weight: 600; letter-spacing: 0.1em; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .content { padding: 2rem; }
        .gal-item { position: relative; width: 110px; height: 82px; border-radius: 8px; overflow: hidden; background: #e8e0d0; border: 1px solid #d9cfba; }
        .gal-item img { width: 100%; height: 100%; object-fit: cover; }
        .gal-item .rm { position: absolute; top: 4px; right: 4px; background: rgba(0,0,0,.7); color: #fff; border: 0; border-radius: 6px; width: 24px; height: 24px; font-size: 14px; line-height: 1; cursor: pointer; }
        .gal-item .rm:hover { background: #c0392b; }
        .main-preview { max-width: 260px; max-height: 170px; object-fit: cover; border-radius: 8px; background: #e8e0d0; border: 1px solid #d9cfba; }
        .section-title { font-size: .8rem; letter-spacing: .12em; text-transform: uppercase; color: #8b6914; font-weight: 600; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php require __DIR__ . '/_sidebar.php'; ?>
        <div class="col-md-9 col-lg-10 content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0"><?= e($pageH1) ?></h1>
                <div class="d-flex gap-2">
                    <?php if ($id > 0 && !empty($room['slug'])): ?>
                    <a href="<?= e(url('apartment.php?slug=' . urlencode($room['slug']))) ?>" target="_blank" rel="noopener" class="btn btn-outline-dark">
                        <i class="bi bi-eye me-1"></i> Открыть на сайте
                    </a>
                    <?php endif; ?>
                    <a href="rooms.php" class="btn btn-outline-secondary">← К списку</a>
                </div>
            </div>
            <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="card border-0 shadow-sm">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <div class="card-body">
                    <p class="section-title">Основное</p>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Slug (адрес URL) *</label>
                            <input type="text" name="slug" class="form-control" required pattern="[a-z0-9-]+" value="<?= e($room['slug']) ?>" placeholder="wetterstein">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Название (RU) *</label>
                            <input type="text" name="name_ru" class="form-control" required value="<?= e($room['name_ru']) ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Название (EN)</label>
                            <input type="text" name="name_en" class="form-control" value="<?= e((string)($room['name_en'] ?? '')) ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Название (DE)</label>
                            <input type="text" name="name_de" class="form-control" value="<?= e((string)($room['name_de'] ?? '')) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Краткое описание (RU) — для карточек</label>
                            <input type="text" name="short_desc_ru" class="form-control" value="<?= e((string)($room['short_desc_ru'] ?? '')) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Краткое описание (EN)</label>
                            <input type="text" name="short_desc_en" class="form-control" value="<?= e((string)($room['short_desc_en'] ?? '')) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Полное описание (RU)</label>
                            <textarea name="full_desc_ru" class="form-control" rows="4"><?= e((string)($room['full_desc_ru'] ?? '')) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Полное описание (EN)</label>
                            <textarea name="full_desc_en" class="form-control" rows="4"><?= e((string)($room['full_desc_en'] ?? '')) ?></textarea>
                        </div>
                    </div>

                    <p class="section-title">Фото</p>
                    <div class="row g-3 mb-4">
                        <div class="col-md-5">
                            <label class="form-label">Главное фото (обложка карточки)</label>
                            <input type="hidden" name="main_image" value="<?= e((string)($room['main_image'] ?? '')) ?>">
                            <?php if (!empty($room['main_image'])): ?>
                            <div class="mb-2"><img src="<?= e(mediaUrl($room['main_image'])) ?>" class="main-preview" alt=""></div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="remove_main_image" id="rm_main" value="1">
                                <label class="form-check-label" for="rm_main">Удалить главное фото</label>
                            </div>
                            <?php endif; ?>
                            <?php $bundledPreview = roomBundledPhotos($room); ?>
                            <?php if (empty($room['main_image']) && $bundledPreview): ?>
                            <div class="mb-2"><img src="<?= e(url($bundledPreview[0])) ?>" class="main-preview" alt=""></div>
                            <div class="form-text mb-2">Стандартное фото из папки assets/img/rooms/<?= e(roomPhotoSlug($room)) ?>/ (<?= count($bundledPreview) ?> шт.). Загрузка своего фото заменит его.</div>
                            <?php endif; ?>
                            <input type="file" name="main_image_file" class="form-control" accept="image/jpeg,image/png,image/webp">
                            <div class="form-text">Загрузка нового фото заменит текущее после сохранения.</div>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label">Галерея (все фото апартамента)</label>
                            <input type="hidden" name="gallery_json" id="gallery_json" value="<?= e(json_encode($gallery, JSON_UNESCAPED_UNICODE)) ?>">
                            <div class="d-flex flex-wrap gap-2 mb-2" id="gallery_list">
                                <?php if (!$gallery): ?>
                                <span class="text-muted small" id="gallery_empty">Пока нет фото — добавьте ниже.</span>
                                <?php endif; ?>
                                <?php foreach ($gallery as $g): ?>
                                <div class="gal-item" data-file="<?= e($g) ?>">
                                    <img src="<?= e(mediaUrl($g)) ?>" alt="" loading="lazy">
                                    <button type="button" class="rm" title="Убрать из галереи">&times;</button>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <input type="file" name="gallery_files[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
                            <div class="form-text">Чтобы удалить фото: нажмите × на миниатюре, затем «Сохранить». Новые файлы добавятся к оставшимся.</div>
                        </div>
                    </div>

                    <p class="section-title">Параметры и цена</p>
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-2"><label class="form-label">Площадь, м²</label><input type="number" step="0.1" min="0" name="area" class="form-control" value="<?= e((string)$room['area']) ?>"></div>
                        <div class="col-6 col-md-2"><label class="form-label">Спальни</label><input type="number" min="0" max="10" name="bedrooms" class="form-control" value="<?= (int)$room['bedrooms'] ?>"></div>
                        <div class="col-6 col-md-2"><label class="form-label">Кровати</label><input type="number" min="1" max="20" name="beds" class="form-control" value="<?= (int)($room['beds'] ?? 2) ?>"></div>
                        <div class="col-6 col-md-2"><label class="form-label">Санузлы</label><input type="number" min="0" max="10" name="bathrooms" class="form-control" value="<?= (int)($room['bathrooms'] ?? 1) ?>"></div>
                        <div class="col-6 col-md-2"><label class="form-label">Гостей</label><input type="number" min="1" max="20" name="max_guests" class="form-control" value="<?= (int)$room['max_guests'] ?>"></div>
                        <div class="col-6 col-md-2"><label class="form-label">Этаж</label><input type="number" name="floor" class="form-control" value="<?= (int)($room['floor'] ?? 0) ?>"></div>
                        <div class="col-6 col-md-2"><label class="form-label">Цена от, €</label><input type="number" step="1" min="0" name="price_from" class="form-control" value="<?= e((string)$room['price_from']) ?>"></div>
                        <div class="col-md-3"><label class="form-label">Порядок (меньше — раньше)</label><input type="number" name="sort_order" class="form-control" value="<?= (int)$room['sort_order'] ?>"></div>
                        <div class="col-12">
                            <label class="form-label d-block">Удобства</label>
                            <div class="d-flex flex-wrap gap-3">
                                <?php foreach ($allAmenities as $key => $label): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="amenities[]" value="<?= e($key) ?>" id="am_<?= e($key) ?>" <?= in_array($key, $currentAmenities, true) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="am_<?= e($key) ?>"><?= e($label) ?></label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="has_sauna" id="has_sauna" <?= !empty($room['has_sauna']) ? 'checked' : '' ?>><label class="form-check-label" for="has_sauna">Сауна (бейдж)</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="has_balcony" id="has_balcony" <?= !empty($room['has_balcony']) ? 'checked' : '' ?>><label class="form-check-label" for="has_balcony">Балкон</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?= !empty($room['is_active']) ? 'checked' : '' ?>><label class="form-check-label" for="is_active">Показывать на сайте</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" <?= !empty($room['is_featured']) ? 'checked' : '' ?>><label class="form-check-label" for="is_featured">На главной (избранный)</label></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label d-block">Похожие апартаменты (вручную)</label>
                            <p class="text-muted small mb-2">Отметьте до 4 — они покажутся внизу страницы номера. Если ничего не отмечено, похожие подберутся автоматически: тот же этаж, близкие площадь и цена.</p>
                            <div class="d-flex flex-wrap gap-3">
                                <?php foreach ($allRooms as $ar): ?>
                                <?php if ((int)$ar['id'] === (int)$id) continue; ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="similar_ids[]" value="<?= (int)$ar['id'] ?>" id="sim_<?= (int)$ar['id'] ?>" <?= in_array((int)$ar['id'], $currentSimilar, true) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="sim_<?= (int)$ar['id'] ?>"><?= e($ar['name_ru']) ?></label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-dark px-4"><i class="bi bi-check-lg me-1"></i> Сохранить</button>
                        <a href="rooms.php" class="btn btn-outline-secondary">Отмена</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
(function () {
    var list = document.getElementById('gallery_list');
    var input = document.getElementById('gallery_json');
    function sync() {
        var files = [];
        list.querySelectorAll('.gal-item').forEach(function (el) { files.push(el.getAttribute('data-file')); });
        input.value = JSON.stringify(files);
        var empty = document.getElementById('gallery_empty');
        if (empty) empty.style.display = files.length ? 'none' : '';
    }
    list.addEventListener('click', function (e) {
        if (e.target.classList.contains('rm')) {
            e.target.closest('.gal-item').remove();
            sync();
        }
    });
})();
</script>
</body>
</html>
