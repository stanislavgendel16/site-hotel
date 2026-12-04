<?php
/**
 * Обновление схемы и настроек v2.1 (слайдер hero + виджет + редактор).
 * Откройте один раз: /install_update_v21.php
 * Затем УДАЛИТЕ файл.
 */
require_once __DIR__ . '/includes/config.php';
header('Content-Type: text/html; charset=utf-8');

$messages = [];
$errors = [];

try {
    $pdo = getDB();

    // Default settings for the hero slider (only if missing).
    $defaults = [
        'hero_slides' => '[]',
        'hero_slider_autoplay' => '1',
        'hero_slider_interval' => '6',
    ];
    $check = $pdo->prepare('SELECT COUNT(*) FROM settings WHERE setting_key = ?');
    $ins = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)');
    foreach ($defaults as $k => $v) {
        $check->execute([$k]);
        if ((int)$check->fetchColumn() === 0) {
            $ins->execute([$k, $v]);
            $messages[] = "Настройка $k — создана";
        } else {
            $messages[] = "Настройка $k — уже есть";
        }
    }

    // rooms.name_de column (older installs may miss it).
    try {
        $cols = $pdo->query('SHOW COLUMNS FROM rooms')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('name_de', $cols, true)) {
            $pdo->exec('ALTER TABLE rooms ADD COLUMN name_de varchar(150) DEFAULT NULL AFTER name_en');
            $messages[] = 'rooms.name_de — добавлено';
        }
        if (!in_array('short_desc_en', $cols, true)) {
            $pdo->exec('ALTER TABLE rooms ADD COLUMN short_desc_en text AFTER short_desc_ru');
            $messages[] = 'rooms.short_desc_en — добавлено';
        }
        if (!in_array('full_desc_en', $cols, true)) {
            $pdo->exec('ALTER TABLE rooms ADD COLUMN full_desc_en longtext AFTER full_desc_ru');
            $messages[] = 'rooms.full_desc_en — добавлено';
        }
    } catch (Exception $e) {
        $errors[] = 'rooms: ' . $e->getMessage();
    }

    ensureUploadsDir();
    $messages[] = 'Папка uploads готова: ' . UPLOADS_PATH;
    $messages[] = is_writable(UPLOADS_PATH) ? 'Папка uploads доступна для записи' : 'ВНИМАНИЕ: нет записи в uploads — выставьте права 755/775';
} catch (Exception $e) {
    $errors[] = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обновление v2.1</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:640px">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4">Обновление v2.1: слайдер, виджет, редактор</h1>
            <?php foreach ($messages as $m): ?>
            <div class="alert alert-success py-2"><?= htmlspecialchars($m) ?></div>
            <?php endforeach; ?>
            <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
            <?php if (!$errors): ?>
            <p class="text-success fw-semibold">Готово. Удалите install_update_v21.php с сервера.</p>
            <div class="d-flex gap-2">
                <a href="admin/slider.php" class="btn btn-dark">Загрузить фото слайдера</a>
                <a href="admin/" class="btn btn-outline-dark">В админку</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
