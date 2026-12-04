<?php
/**
 * Накопительное обновление схемы и настроек v2.3 (апартаменты: кровати + 11-й номер + фильтры).
 * Включает шаги v2.1, поэтому можно запускать поверх любой версии до v2.3.
 * Откройте один раз: /install_update_v23.php
 * Затем УДАЛИТЕ файл (и install_update_v21.php, если остался).
 */
require_once __DIR__ . '/includes/config.php';
header('Content-Type: text/html; charset=utf-8');

$messages = [];
$errors = [];

try {
    $pdo = getDB();

    // --- v2.1: default settings for the hero slider (only if missing) ---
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

    // --- v2.1 + v2.3: rooms columns ---
    try {
        $cols = $pdo->query('SHOW COLUMNS FROM rooms')->fetchAll(PDO::FETCH_COLUMN);
        $needCols = [
            'name_de' => 'ADD COLUMN name_de varchar(150) DEFAULT NULL AFTER name_en',
            'short_desc_en' => 'ADD COLUMN short_desc_en text AFTER short_desc_ru',
            'full_desc_en' => 'ADD COLUMN full_desc_en longtext AFTER full_desc_ru',
            'beds' => 'ADD COLUMN beds tinyint unsigned DEFAULT NULL AFTER bathrooms',
        ];
        foreach ($needCols as $col => $ddl) {
            if (!in_array($col, $cols, true)) {
                $pdo->exec("ALTER TABLE rooms $ddl");
                $messages[] = "rooms.$col — добавлено";
            } else {
                $messages[] = "rooms.$col — уже есть";
            }
        }
    } catch (Exception $e) {
        $errors[] = 'rooms columns: ' . $e->getMessage();
    }

    // --- v2.3: backfill beds from max_guests where unknown ---
    try {
        $cols = $pdo->query('SHOW COLUMNS FROM rooms')->fetchAll(PDO::FETCH_COLUMN);
        if (in_array('beds', $cols, true)) {
            $n = $pdo->exec('UPDATE rooms SET beds = max_guests WHERE beds IS NULL OR beds = 0');
            $messages[] = "Кровати заполнены по вместимости: $n шт.";
        }
    } catch (Exception $e) {
        $errors[] = 'beds backfill: ' . $e->getMessage();
    }

    // --- v2.3: 11th apartment Alpenrose (only if missing) ---
    try {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM rooms WHERE slug = ?');
        $stmt->execute(['alpenrose']);
        if ((int)$stmt->fetchColumn() === 0) {
            $pdo->prepare('INSERT INTO rooms (slug, name_ru, name_en, short_desc_ru, area, bedrooms, bathrooms, beds, max_guests, floor, has_sauna, amenities, price_from, sort_order, is_active, is_featured)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
                ->execute([
                    'alpenrose', 'Alpenrose', 'Alpenrose', 'С видом на цветущие луга и горы',
                    54.0, 2, 1, 4, 4, 1, 0,
                    '["kitchen","wifi","dishwasher","coffee","tv","balcony"]',
                    145.00, 11, 1, 0,
                ]);
            $messages[] = 'Апартамент Alpenrose — добавлен (11-й)';
        } else {
            $messages[] = 'Апартамент Alpenrose — уже есть';
        }
    } catch (Exception $e) {
        $errors[] = 'alpenrose: ' . $e->getMessage();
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
    <title>Обновление v2.3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:640px">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4">Обновление v2.3: кровати, 11-й апартамент, фильтры</h1>
            <?php foreach ($messages as $m): ?>
            <div class="alert alert-success py-2"><?= htmlspecialchars($m) ?></div>
            <?php endforeach; ?>
            <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
            <?php if (!$errors): ?>
            <p class="text-success fw-semibold">Готово. Удалите install_update_v23.php с сервера (и install_update_v21.php, если остался).</p>
            <div class="d-flex gap-2">
                <a href="admin/rooms.php" class="btn btn-dark">К апартаментам</a>
                <a href="admin/" class="btn btn-outline-dark">В админку</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
