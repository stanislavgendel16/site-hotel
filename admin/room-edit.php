<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: login.php'); exit; }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$room = [
    'slug' => '', 'name_ru' => '', 'name_en' => '', 'short_desc_ru' => '', 'full_desc_ru' => '',
    'area' => 45, 'bedrooms' => 1, 'bathrooms' => 1, 'max_guests' => 2, 'floor' => 0,
    'has_sauna' => 0, 'has_balcony' => 0, 'price_from' => 100, 'sort_order' => 0,
    'is_active' => 1, 'is_featured' => 0, 'amenities' => '[]', 'main_image' => '', 'gallery' => '[]'
];
$message = '';
$error = '';

if ($id > 0) {
    try {
        $stmt = getDB()->prepare('SELECT * FROM rooms WHERE id = ?');
        $stmt->execute([$id]);
        $found = $stmt->fetch();
        if ($found) $room = $found;
        else { $error = 'Апартамент не найден'; $id = 0; }
    } catch (Exception $e) { $error = 'Ошибка БД: ' . $e->getMessage(); }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'slug' => trim($_POST['slug'] ?? ''),
        'name_ru' => trim($_POST['name_ru'] ?? ''),
        'name_en' => trim($_POST['name_en'] ?? ''),
        'short_desc_ru' => trim($_POST['short_desc_ru'] ?? ''),
        'full_desc_ru' => trim($_POST['full_desc_ru'] ?? ''),
        'area' => (float)($_POST['area'] ?? 0),
        'bedrooms' => (int)($_POST['bedrooms'] ?? 1),
        'bathrooms' => (int)($_POST['bathrooms'] ?? 1),
        'max_guests' => (int)($_POST['max_guests'] ?? 2),
        'floor' => (int)($_POST['floor'] ?? 0),
        'has_sauna' => isset($_POST['has_sauna']) ? 1 : 0,
        'has_balcony' => isset($_POST['has_balcony']) ? 1 : 0,
        'price_from' => (float)($_POST['price_from'] ?? 0),
        'sort_order' => (int)($_POST['sort_order'] ?? 0),
        'is_active' => isset($_POST['is_active']) ? 1 : 0,
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'main_image' => trim($_POST['main_image'] ?? ''),
        'gallery' => $_POST['gallery_json'] ?? '[]',
    ];
    $amenityList = $_POST['amenities'] ?? [];
    $data['amenities'] = json_encode(array_values($amenityList));

    $up = uploadImage('main_image_file', 'room');
    if ($up) {
        $data['main_image'] = $up;
        try { saveMediaRecord($up, $_FILES['main_image_file']['name'] ?? '', 'room', $id ?: null); } catch (Exception $e) {}
    }

    if (!empty($_FILES['gallery_files']['name'][0])) {
        $gal = getGallery($data['gallery']);
        $count = count($_FILES['gallery_files']['name']);
        for ($i = 0; $i < $count; $i++) {
            if ($_FILES['gallery_files']['error'][$i] !== UPLOAD_ERR_OK) continue;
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
                try { saveMediaRecord($fn, $_FILES['gallery_files']['name'][$i], 'room', $id ?: null); } catch (Exception $e) {}
            }
        }
        $data['gallery'] = json_encode(array_values($gal));
    }

    if ($data['slug'] === '' || $data['name_ru'] === '') {
        $error = 'Slug и название обязательны';
    } else {
        try {
            $pdo = getDB();
            if ($id > 0) {
                $sql = 'UPDATE rooms SET slug=?, name_ru=?, name_en=?, short_desc_ru=?, full_desc_ru=?,
                        area=?, bedrooms=?, bathrooms=?, max_guests=?, floor=?, has_sauna=?, has_balcony=?,
                        amenities=?, price_from=?, sort_order=?, is_active=?, is_featured=?, main_image=?, gallery=? WHERE id=?';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $data['slug'], $data['name_ru'], $data['name_en'], $data['short_desc_ru'], $data['full_desc_ru'],
                    $data['area'], $data['bedrooms'], $data['bathrooms'], $data['max_guests'], $data['floor'],
                    $data['has_sauna'], $data['has_balcony'], $data['amenities'], $data['price_from'],
                    $data['sort_order'], $data['is_active'], $data['is_featured'], $data['main_image'], $data['gallery'], $id
                ]);
                $message = 'Сохранено';
            } else {
                $sql = 'INSERT INTO rooms (slug, name_ru, name_en, short_desc_ru, full_desc_ru, area, bedrooms, bathrooms,
                        max_guests, floor, has_sauna, has_balcony, amenities, price_from, sort_order, is_active, is_featured, main_image, gallery)
                        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $data['slug'], $data['name_ru'], $data['name_en'], $data['short_desc_ru'], $data['full_desc_ru'],
                    $data['area'], $data['bedrooms'], $data['bathrooms'], $data['max_guests'], $data['floor'],
                    $data['has_sauna'], $data['has_balcony'], $data['amenities'], $data['price_from'],
                    $data['sort_order'], $data['is_active'], $data['is_featured'], $data['main_image'], $data['gallery']
                ]);
                $id = (int)$pdo->lastInsertId();
                $message = 'Апартамент создан';
            }
            $room = array_merge($room, $data);
        } catch (Exception $e) {
            $error = 'Ошибка сохранения: ' . $e->getMessage();
        }
    }
}

$currentAmenities = [];
if (!empty($room['amenities'])) {
    $decoded = is_string($room['amenities']) ? json_decode($room['amenities'], true) : $room['amenities'];
    $currentAmenities = is_array($decoded) ? $decoded : [];
}
$gallery = getGallery($room['gallery'] ?? '[]');
$allAmenities = [
    'kitchen' => 'Кухня', 'wifi' => 'Wi-Fi', 'dishwasher' => 'Посудомойка',
    'coffee' => 'Кофемашина', 'tv' => 'ТВ', 'balcony' => 'Балкон',
    'sauna' => 'Сауна', 'washer' => 'Стиральная машина',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id ? 'Редактировать' : 'Новый' ?> апартамент · TOPTIME</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f2eb; }
        .sidebar { min-height: 100vh; background: #1a1612; color: #fff; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 0.6rem 1rem; border-radius: 4px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .brand { padding: 1.5rem 1rem; font-weight: 600; letter-spacing: 0.1em; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .content { padding: 2rem; }
        .gal-item { position: relative; width: 100px; height: 75px; border-radius: 6px; overflow: hidden; background: #e8e0d0; }
        .gal-item img { width: 100%; height: 100%; object-fit: cover; }
        .gal-item .rm { position: absolute; top: 2px; right: 2px; background: rgba(0,0,0,.7); color: #fff; border: 0; border-radius: 4px; width: 22px; height: 22px; font-size: 12px; cursor: pointer; }
        .main-preview { max-width: 240px; max-height: 160px; object-fit: cover; border-radius: 6px; background: #e8e0d0; }
    </style>
</head>
<body><div class="container-fluid"><div class="row"><div class="col-12 px-3 pt-3"><?=adminLangSwitcher()?></div></div></div>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 sidebar p-0">
            <div class="brand">TOPTIME Desk</div>
            <nav class="p-3">
                <a href="index.php"><i class="bi bi-speedometer2 me-2"></i><?=e(adminT('dashboard'))?></a>
                <a href="rooms.php" class="active"><i class="bi bi-house me-2"></i><?=e(adminT('apartments'))?></a>
                <a href="posts.php"><i class="bi bi-journal-text me-2"></i><?=e(adminT('guide'))?></a>
                <a href="blocks.php"><i class="bi bi-layout-text-window me-2"></i>Блоки страниц</a>
                <a href="settings.php"><i class="bi bi-gear me-2"></i><?=e(adminT('settings'))?></a>
                <a href="version.php"><i class="bi bi-clock-history me-2"></i><?=e(adminT('version'))?></a>
                <hr class="border-secondary">
                <a href="<?= url() ?>" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i><?=e(adminT('site'))?></a>
                <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i><?=e(adminT('logout'))?></a>
            </nav>
        </div>
        <div class="col-md-9 col-lg-10 content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0"><?= $id ? 'Редактировать апартамент' : 'Новый апартамент' ?></h1>
                <a href="rooms.php" class="btn btn-outline-secondary">← К списку</a>
            </div>
            <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Slug (URL) *</label>
                            <input type="text" name="slug" class="form-control" required value="<?= e($room['slug']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Название (RU) *</label>
                            <input type="text" name="name_ru" class="form-control" required value="<?= e($room['name_ru']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Название (EN)</label>
                            <input type="text" name="name_en" class="form-control" value="<?= e($room['name_en'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Краткое описание (анонс)</label>
                            <input type="text" name="short_desc_ru" class="form-control" value="<?= e($room['short_desc_ru'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Полное описание</label>
                            <textarea name="full_desc_ru" class="form-control" rows="4"><?= e($room['full_desc_ru'] ?? '') ?></textarea>
                        </div>

                        <div class="col-12"><hr><h2 class="h6 text-muted">Фото</h2></div>

                        <div class="col-md-6">
                            <label class="form-label">Главное фото (анонс)</label>
                            <input type="hidden" name="main_image" value="<?= e($room['main_image'] ?? '') ?>">
                            <?php if (!empty($room['main_image'])): ?>
                            <div class="mb-2"><img src="<?= e(mediaUrl($room['main_image'])) ?>" class="main-preview" alt=""></div>
                            <?php endif; ?>
                            <input type="file" name="main_image_file" class="form-control" accept="image/*">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Галерея</label>
                            <input type="hidden" name="gallery_json" id="gallery_json" value="<?= e(json_encode($gallery)) ?>">
                            <div class="d-flex flex-wrap gap-2 mb-2" id="gallery_list">
                                <?php foreach ($gallery as $g): ?>
                                <div class="gal-item" data-file="<?= e($g) ?>">
                                    <img src="<?= e(mediaUrl($g)) ?>" alt="">
                                    <button type="button" class="rm" title="Удалить">&times;</button>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <input type="file" name="gallery_files[]" class="form-control" accept="image/*" multiple>
                            <div class="form-text">Можно выбрать несколько файлов. Нажмите крестик, чтобы удалить фото из галереи.</div>
                        </div>

                        <div class="col-md-2"><label class="form-label">Площадь (м²)</label><input type="number" step="0.1" name="area" class="form-control" value="<?= e($room['area']) ?>"></div>
                        <div class="col-md-2"><label class="form-label">Спальни</label><input type="number" name="bedrooms" class="form-control" value="<?= (int)$room['bedrooms'] ?>"></div>
                        <div class="col-md-2"><label class="form-label">Санузлы</label><input type="number" name="bathrooms" class="form-control" value="<?= (int)($room['bathrooms'] ?? 1) ?>"></div>
                        <div class="col-md-2"><label class="form-label">Гостей</label><input type="number" name="max_guests" class="form-control" value="<?= (int)$room['max_guests'] ?>"></div>
                        <div class="col-md-2"><label class="form-label">Этаж</label><input type="number" name="floor" class="form-control" value="<?= (int)($room['floor'] ?? 0) ?>"></div>
                        <div class="col-md-2"><label class="form-label">Цена от (€)</label><input type="number" name="price_from" class="form-control" value="<?= e($room['price_from']) ?>"></div>
                        <div class="col-md-3"><label class="form-label">Порядок</label><input type="number" name="sort_order" class="form-control" value="<?= (int)$room['sort_order'] ?>"></div>

                        <div class="col-12">
                            <label class="form-label d-block">Удобства</label>
                            <div class="d-flex flex-wrap gap-3">
                                <?php foreach ($allAmenities as $key => $label): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="amenities[]" value="<?= $key ?>" id="am_<?= $key ?>" <?= in_array($key, $currentAmenities) ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="am_<?= $key ?>"><?= e($label) ?></label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="has_sauna" id="has_sauna" <?= !empty($room['has_sauna']) ? 'checked' : '' ?>><label class="form-check-label" for="has_sauna">Сауна</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="has_balcony" id="has_balcony" <?= !empty($room['has_balcony']) ? 'checked' : '' ?>><label class="form-check-label" for="has_balcony">Балкон</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="is_active" id="is_active" <?= !empty($room['is_active']) ? 'checked' : '' ?>><label class="form-check-label" for="is_active">Активен</label></div>
                            <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" <?= !empty($room['is_featured']) ? 'checked' : '' ?>><label class="form-check-label" for="is_featured">На главной</label></div>
                        </div>
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-dark px-4">Сохранить</button>
                            <a href="rooms.php" class="btn btn-outline-secondary ms-2">Отмена</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
(function(){
    const list = document.getElementById('gallery_list');
    const input = document.getElementById('gallery_json');
    function sync() {
        input.value = JSON.stringify([...list.querySelectorAll('.gal-item')].map(el => el.dataset.file));
    }
    list.addEventListener('click', function(e) {
        if (e.target.classList.contains('rm')) { e.target.closest('.gal-item').remove(); sync(); }
    });
})();
</script>
</body>
</html>
