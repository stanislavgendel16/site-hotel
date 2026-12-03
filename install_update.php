<?php
/**
 * Обновление схемы v2 (блоки + media)
 * Откройте один раз: /install_update.php
 * Затем УДАЛИТЕ файл.
 */
require_once __DIR__ . '/includes/config.php';
header('Content-Type: text/html; charset=utf-8');

$messages = [];
$errors = [];

try {
    $pdo = getDB();

    // blocks table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `blocks` (
      `id` int unsigned NOT NULL AUTO_INCREMENT,
      `page` varchar(50) NOT NULL,
      `block_key` varchar(80) NOT NULL,
      `title_ru` varchar(255) DEFAULT NULL,
      `title_en` varchar(255) DEFAULT NULL,
      `content_ru` longtext,
      `content_en` longtext,
      `image` varchar(255) DEFAULT NULL,
      `link_url` varchar(255) DEFAULT NULL,
      `link_text_ru` varchar(100) DEFAULT NULL,
      `sort_order` int DEFAULT 0,
      `is_visible` tinyint(1) DEFAULT 1,
      `block_type` varchar(40) DEFAULT 'text',
      `settings` json DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      KEY `page_sort` (`page`, `sort_order`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $messages[] = 'Таблица blocks — OK';

    // media columns (MySQL 5.7 compatible)
    $cols = $pdo->query("SHOW COLUMNS FROM media")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('entity_type', $cols, true)) {
        $pdo->exec("ALTER TABLE media ADD COLUMN entity_type varchar(40) DEFAULT NULL");
        $messages[] = 'media.entity_type — добавлено';
    }
    if (!in_array('entity_id', $cols, true)) {
        $pdo->exec("ALTER TABLE media ADD COLUMN entity_id int unsigned DEFAULT NULL");
        $messages[] = 'media.entity_id — добавлено';
    }
    if (!in_array('sort_order', $cols, true)) {
        $pdo->exec("ALTER TABLE media ADD COLUMN sort_order int DEFAULT 0");
        $messages[] = 'media.sort_order — добавлено';
    }

    // seed blocks if empty
    $count = (int)$pdo->query("SELECT COUNT(*) FROM blocks")->fetchColumn();
    if ($count === 0) {
        $seeds = [
            ['home', 'hero_title', 'Заголовок hero', 'Апартаменты<br>в сердце Тироля', 10, 'text'],
            ['home', 'hero_lead', 'Подзаголовок hero', 'Десять современных апартаментов с полной кухней. Самостоятельное заселение в любое время.', 20, 'text'],
            ['home', 'features', 'Преимущества', '', 30, 'features'],
            ['home', 'featured_rooms', 'Избранные апартаменты', 'Десять одинаково комфортных апартаментов.', 40, 'text'],
            ['home', 'guide_teaser', 'Путеводитель на главной', 'Маршруты, озёра, трассы и римская дорога.', 50, 'text'],
            ['home', 'cta', 'Призыв к бронированию', 'Готовы к поездке?', 60, 'cta'],
            ['stay', 'intro', 'Вступление — Заезд', 'Мы работаем без ресепшена. Всё происходит онлайн и через телефон.', 10, 'text'],
            ['services', 'intro', 'Вступление — Услуги', 'Всё, что нужно для комфортного самостоятельного проживания.', 10, 'text'],
            ['contacts', 'intro', 'Вступление — Контакты', 'Все вопросы — через email, телефон или сообщения после бронирования.', 10, 'text'],
        ];
        $stmt = $pdo->prepare('INSERT INTO blocks (page, block_key, title_ru, content_ru, sort_order, is_visible, block_type) VALUES (?,?,?,?,?,1,?)');
        foreach ($seeds as $s) {
            $stmt->execute($s);
        }
        $messages[] = 'Начальные блоки созданы (' . count($seeds) . ')';
    } else {
        $messages[] = "Блоки уже есть: $count";
    }

    // Release metadata and migration registry.
    $pdo->exec("CREATE TABLE IF NOT EXISTS app_meta (
        meta_key varchar(100) NOT NULL,
        meta_value varchar(255) NOT NULL,
        updated_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (meta_key)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $meta = $pdo->prepare("INSERT INTO app_meta (meta_key, meta_value) VALUES ('app_version', ?) ON DUPLICATE KEY UPDATE meta_value = VALUES(meta_value)");
    $meta->execute([APP_VERSION]);
    $pdo->exec("CREATE TABLE IF NOT EXISTS app_migrations (
        migration varchar(120) NOT NULL,
        applied_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (migration)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $migration = $pdo->prepare("INSERT IGNORE INTO app_migrations (migration) VALUES (?)");
    $migration->execute(['1.1.0']);
    $messages[] = 'Версия приложения ' . APP_VERSION . ' зарегистрирована';

    ensureUploadsDir();
    $messages[] = 'Папка uploads готова: ' . UPLOADS_PATH;

} catch (Exception $e) {
    $errors[] = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обновление TOPTIME</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:640px">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4">Обновление TOPTIME до версии <?= e(APP_VERSION) ?></h1>
            <?php foreach ($messages as $m): ?>
            <div class="alert alert-success py-2"><?= htmlspecialchars($m) ?></div>
            <?php endforeach; ?>
            <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
            <?php if (!$errors): ?>
            <p class="text-success fw-semibold">Готово. Удалите install_update.php с сервера.</p>
            <a href="/admin/" class="btn btn-dark">В админку</a>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
