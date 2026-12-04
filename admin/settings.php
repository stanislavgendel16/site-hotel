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
$message = '';
$error = '';

// Rooms for the homepage slider selector.
$allRooms = [];
try {
    $allRooms = getDB()->query('SELECT id, name_ru, name_en, is_active, sort_order FROM rooms ORDER BY sort_order, id')->fetchAll();
} catch (Throwable $e) {
    $allRooms = [];
}
$homeSliderRooms = json_decode((string)getSetting('home_slider_rooms', ''), true);
$homeSliderRooms = is_array($homeSliderRooms) ? array_map('intval', $homeSliderRooms) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrfToken, (string)($_POST['csrf_token'] ?? ''))) {
        $error = adminT('form_expired');
    } else {
        $action = $_POST['action'] ?? 'save_settings';
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');

            if ($action === 'save_admin_language') {
                $language = (string)($_POST['admin_language'] ?? 'ru');
                if (!in_array($language, ['ru', 'en', 'de'], true)) $language = 'ru';
                $_SESSION['admin_lang'] = $language;
                $message = adminT('language_saved');
            } elseif ($action === 'upload_favicon') {
                if (empty($_FILES['favicon']['tmp_name']) || !is_uploaded_file($_FILES['favicon']['tmp_name'])) {
                    throw new RuntimeException(adminT('choose_file'));
                }
                $tmp = $_FILES['favicon']['tmp_name'];
                $size = (int)($_FILES['favicon']['size'] ?? 0);
                $head = file_get_contents($tmp, false, null, 0, 8);
                $isPng = $head === "\x89PNG\r\n\x1a\n" && @getimagesize($tmp) !== false;
                $ico = @unpack('vreserved/vtype/vcount', file_get_contents($tmp, false, null, 0, 6));
                $isIco = is_array($ico) && $ico['reserved'] === 0 && in_array($ico['type'], [1, 2], true) && $ico['count'] > 0;
                $extension = $isPng ? 'png' : ($isIco ? 'ico' : '');
                if ($extension === '' || $size < 8 || $size > 2097152) {
                    throw new RuntimeException(adminT('invalid_icon'));
                }
                if (!is_dir(UPLOADS_PATH) && !mkdir(UPLOADS_PATH, 0755, true) && !is_dir(UPLOADS_PATH)) {
                    throw new RuntimeException(adminT('upload_dir_error'));
                }
                $filename = 'favicon-' . bin2hex(random_bytes(8)) . '.' . $extension;
                if (!move_uploaded_file($tmp, UPLOADS_PATH . '/' . $filename)) {
                    throw new RuntimeException(adminT('upload_failed'));
                }
                $stmt->execute(['favicon_path', 'assets/uploads/' . $filename]);
                $message = adminT('favicon_updated');
            } elseif ($action === 'save_lobby') {
                $stmt->execute(['hotel_lobby_published', isset($_POST['hotel_lobby_published']) ? '1' : '0']);
                $message = 'Блок игрового зала обновлён';
            } elseif ($action === 'save_home_slider') {
                $ids = array_values(array_filter(array_map('intval', (array)($_POST['home_slider_rooms'] ?? []))));
                $stmt->execute(['home_slider_rooms', json_encode($ids)]);
                $homeSliderRooms = $ids;
                $message = 'Слайдер главной обновлён: выбрано ' . count($ids);
            } else {
                $keys = ['site_name', 'address', 'phone', 'email', 'smoobu_embed_code'];
                foreach ($keys as $key) {
                    $stmt->execute([$key, trim((string)($_POST[$key] ?? ''))]);
                }
                $message = 'Настройки сохранены';
            }
        } catch (Throwable $e) {
            $error = $e->getMessage();
        }
    }
}

function s($key, $default = '') {
    return getSetting($key, $default);
}
?>
<!DOCTYPE html>
<html lang="<?= e(adminLang()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../assets/img/favicon-admin.svg">
    <title>Настройки · TOPTIME</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f2eb; }
        .sidebar { min-height: 100vh; background: #1a1612; color: #fff; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 0.6rem 1rem; border-radius: 4px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .brand { padding: 1.5rem 1rem; font-weight: 600; letter-spacing: 0.1em; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .content { padding: 2rem; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php require __DIR__ . '/_sidebar.php'; ?>
        <div class="col-md-9 col-lg-10 content">
            <h1 class="h3 mb-4"><?= e(adminT('settings')) ?> сайта</h1>
            
            <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><?= e(adminT('admin_language')) ?></h2>
                    <form method="post" class="row align-items-end g-3">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="action" value="save_admin_language">
                        <div class="col-md-6">
                            <label class="form-label"><?= e(adminT('admin_language')) ?></label>
                            <select class="form-select" name="admin_language">
                                <option value="ru" <?= adminLang()==='ru'?'selected':'' ?>><?= e(adminT('russian')) ?></option>
                                <option value="en" <?= adminLang()==='en'?'selected':'' ?>><?= e(adminT('english')) ?></option>
                                <option value="de" <?= adminLang()==='de'?'selected':'' ?>><?= e(adminT('german')) ?></option>
                            </select>
                        </div>
                        <div class="col-md-3"><button class="btn btn-dark" type="submit"><?= e(adminT('save')) ?></button></div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5 mb-3"><?= e(adminT('favicon_title')) ?></h2>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="<?= e(url(s('favicon_path', 'assets/img/favicon.svg'))) ?>" alt="Favicon" width="48" height="48" style="object-fit:contain">
                        <span class="text-muted"><?= e(adminT('current_icon')) ?> <?= e(basename((string)s('favicon_path', 'assets/img/favicon.svg'))) ?></span>
                    </div>
                    <form method="post" enctype="multipart/form-data" class="row align-items-end g-3">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="action" value="upload_favicon">
                        <div class="col-md-8"><input class="form-control" type="file" name="favicon" accept=".png,.ico,image/png,image/x-icon" required></div>
                        <div class="col-md-4"><button class="btn btn-dark" type="submit"><?= e(adminT('upload_favicon')) ?></button></div>
                        <div class="form-text"><?= e(adminT('favicon_help')) ?></div>
                    </form>
                </div>
            </div>
            
            <form method="post" class="card border-0 shadow-sm mb-4">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <input type="hidden" name="action" value="save_home_slider">
                <div class="card-body">
                    <h2 class="h5 mb-1">Слайдер апартаментов на главной</h2>
                    <p class="text-muted small mb-3">Отметьте, какие апартаменты показывать в слайдере на главной (порядок — как в списке). Ничего не выбрано — показываются избранные («На главной» в карточке апартамента).</p>
                    <?php if ($allRooms): ?>
                    <div class="row g-2 mb-3">
                        <?php foreach ($allRooms as $r): ?>
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input home-slider-check" type="checkbox" name="home_slider_rooms[]" value="<?= (int)$r['id'] ?>" id="hsr<?= (int)$r['id'] ?>" <?= in_array((int)$r['id'], $homeSliderRooms, true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="hsr<?= (int)$r['id'] ?>">
                                    <?= e($r['name_ru']) ?>
                                    <?php if (empty($r['is_active'])): ?><span class="badge bg-secondary ms-1">скрыт</span><?php endif; ?>
                                </label>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mb-3">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.querySelectorAll('.home-slider-check').forEach(c=>c.checked=true)">Выбрать все</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="document.querySelectorAll('.home-slider-check').forEach(c=>c.checked=false)">Снять все</button>
                    </div>
                    <?php else: ?>
                    <p class="text-muted">Нет связи с БД — список недоступен.</p>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-dark">Сохранить слайдер</button>
                </div>
            </form>

            <form method="post" class="card border-0 shadow-sm mb-4">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <input type="hidden" name="action" value="save_lobby">
                <div class="card-body">
                    <h2 class="h5 mb-1">Лобби на странице «Отель»</h2>
                    <p class="text-muted small mb-3">Лобби (зал 150–170 м²) пока существует только в проекте. Пока галка стоит — блок виден на сайте; снимите, чтобы скрыть.</p>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="hotel_lobby_published" value="1" id="lobbyPub" <?= getSetting('hotel_lobby_published', '1') === '1' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="lobbyPub">Показывать блок лобби</label>
                    </div>
                    <button type="submit" class="btn btn-dark">Сохранить</button>
                </div>
            </form>

            <form method="post" class="card border-0 shadow-sm">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <input type="hidden" name="action" value="save_settings">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><?= e(adminT('site_name_label')) ?></label>
                        <input type="text" name="site_name" class="form-control" value="<?= e(s('site_name', 'TOPTIME Holiday Apartments')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= e(adminT('address_label')) ?></label>
                        <textarea name="address" class="form-control" rows="2"><?= e(s('address', 'Leithener Dorfstraße 9, 6103 Reith bei Seefeld, Tirol, Austria')) ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><?= e(adminT('phone_label')) ?></label>
                            <input type="text" name="phone" class="form-control" value="<?= e(s('phone')) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><?= e(adminT('email_label')) ?></label>
                            <input type="email" name="email" class="form-control" value="<?= e(s('email', 'info@toptime.at')) ?>">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label class="form-label"><?= e(adminT('smoobu_label')) ?></label>
                        <textarea name="smoobu_embed_code" class="form-control font-monospace" rows="6" placeholder="Вставьте сюда код из Configuration → Booking Engine → Embed in Website"><?= e(s('smoobu_embed_code')) ?></textarea>
                        <div class="form-text"><?= e(adminT('smoobu_help')) ?></div>
                    </div>
                    
                    <!-- Публикация и главная страница управляются в разделе «Страницы». -->
                    
                    <button type="submit" class="btn btn-dark"><?= e(adminT('save_settings_button')) ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
