<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';
require_once dirname(__DIR__) . '/includes/version.php';

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $keys = ['site_name', 'address', 'phone', 'email', 'smoobu_embed_code', 'games_room_enabled'];
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        foreach ($keys as $key) {
            $val = $_POST[$key] ?? '';
            $stmt->execute([$key, $val]);
        }
        $message = 'Настройки сохранены';
    } catch (Exception $e) {
        $message = 'Ошибка сохранения (проверьте подключение к БД): ' . $e->getMessage();
    }
}

function s($key, $default = '') {
    return getSetting($key, $default);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
<body><div class="container-fluid"><div class="row"><div class="col-12 px-3 pt-3"><?=adminLangSwitcher()?></div></div></div>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 sidebar p-0">
            <div class="brand">TOPTIME Desk</div>
            <nav class="p-3">
                <a href="index.php"><i class="bi bi-speedometer2 me-2"></i>Дашборд</a>
                <a href="rooms.php"><i class="bi bi-house me-2"></i>Апартаменты</a>
                <a href="posts.php"><i class="bi bi-journal-text me-2"></i>Путеводитель</a>
                <a href="pages.php"><i class="bi bi-file-earmark-richtext me-2"></i><?=e(adminT('pages'))?></a>
                <a href="menu.php"><i class="bi bi-list me-2"></i><?=e(adminT('menu'))?></a>
                <a href="favicon.php"><i class="bi bi-image me-2"></i><?=e(adminT('favicon'))?></a>
                <a href="settings.php" class="active"><i class="bi bi-gear me-2"></i>Настройки</a>
                <a href="version.php"><i class="bi bi-clock-history me-2"></i>Версия и обновления</a>
                <a href="media.php"><i class="bi bi-images me-2"></i>Медиа</a>
                <hr class="border-secondary">
                <a href="<?= url() ?>" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>Сайт</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Выход</a>
            </nav>
        </div>
        <div class="col-md-9 col-lg-10 content">
            <h1 class="h3 mb-4"><?=e(adminT('settings_title'))?></h1>
            
            <?php if ($message): ?>
            <div class="alert alert-success"><?= e($message) ?></div>
            <?php endif; ?>
            
            <form method="post" class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Название сайта</label>
                        <input type="text" name="site_name" class="form-control" value="<?= e(s('site_name', 'TOPTIME Holiday Apartments')) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Адрес</label>
                        <textarea name="address" class="form-control" rows="2"><?= e(s('address', 'Leithener Dorfstraße 9, 6103 Reith bei Seefeld, Tirol, Austria')) ?></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Телефон</label>
                            <input type="text" name="phone" class="form-control" value="<?= e(s('phone')) ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= e(s('email', 'info@toptime.at')) ?>">
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label class="form-label">Код вставки Smoobu (HTML/JS)</label>
                        <textarea name="smoobu_embed_code" class="form-control font-monospace" rows="6" placeholder="Вставьте сюда код из Configuration → Booking Engine → Embed in Website"><?= e(s('smoobu_embed_code')) ?></textarea>
                        <div class="form-text">Если поле пустое — на сайте показывается демо-форма бронирования.</div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Игровая комната</label>
                        <select name="games_room_enabled" class="form-select">
                            <option value="0" <?= s('games_room_enabled') != '1' ? 'selected' : '' ?>>Выключена (скрыта в меню)</option>
                            <option value="1" <?= s('games_room_enabled') == '1' ? 'selected' : '' ?>>Включена</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-dark">Сохранить настройки</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
