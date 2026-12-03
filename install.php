<?php
/**
 * Одноразовая установка таблиц TOPTIME
 * Откройте в браузере: https://ваш-сайт/install.php
 * После успешной установки — УДАЛИТЕ этот файл!
 */
require_once __DIR__ . '/includes/config.php';

header('Content-Type: text/html; charset=utf-8');

$done = false;
$errors = [];
$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['install'])) {
    $sqlFile = __DIR__ . '/sql/schema.sql';
    if (!file_exists($sqlFile)) {
        $errors[] = 'Файл sql/schema.sql не найден';
    } else {
        try {
            $pdo = getDB();
            $sql = file_get_contents($sqlFile);

            // Разбиваем на отдельные запросы
            // Убираем комментарии --
            $sql = preg_replace('/^--.*$/m', '', $sql);
            $statements = array_filter(array_map('trim', explode(';', $sql)));

            $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
            foreach ($statements as $stmt) {
                if ($stmt === '' || stripos($stmt, 'SET NAMES') === 0 || stripos($stmt, 'SET FOREIGN') === 0) {
                    continue;
                }
                // Seed data may be encountered again when an operator reruns the installer.
                $stmt = preg_replace('/^INSERT\\s+INTO\\s+/i', 'INSERT IGNORE INTO ', $stmt);
                try {
                    $pdo->exec($stmt);
                } catch (PDOException $e) {
                    // Игнорируем "table already exists"
                    if (strpos($e->getMessage(), 'already exists') === false) {
                        $errors[] = $e->getMessage() . ' — SQL: ' . mb_substr($stmt, 0, 80) . '…';
                    }
                }
            }
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

            // Register the installed application release.
            $pdo->exec("CREATE TABLE IF NOT EXISTS app_meta (
                meta_key varchar(100) NOT NULL,
                meta_value varchar(255) NOT NULL,
                updated_at timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (meta_key)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $meta = $pdo->prepare("INSERT INTO app_meta (meta_key, meta_value) VALUES ('app_version', ?) ON DUPLICATE KEY UPDATE meta_value = VALUES(meta_value)");
            $meta->execute([APP_VERSION]);

            // Проверка
            $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
            $messages[] = 'Таблицы в БД: ' . implode(', ', $tables);

            $roomCount = $pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
            $messages[] = "Апартаментов в базе: $roomCount";

            $userCount = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
            $messages[] = "Пользователей админки: $userCount";

            $done = empty($errors);
            if ($done) {
                $messages[] = '✅ Установка завершена успешно!';
                $messages[] = '⚠️ Удалите файл install.php с сервера после проверки установки!';
            }
        } catch (Exception $e) {
            $errors[] = 'Ошибка подключения/выполнения: ' . $e->getMessage();
        }
    }
}

// Проверка текущего состояния
$currentTables = [];
$dbOk = false;
try {
    $pdo = getDB();
    $dbOk = true;
    $currentTables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    $errors[] = 'Не удалось подключиться к БД: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Установка TOPTIME</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f2eb; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { max-width: 640px; width: 100%; }
    </style>
</head>
<body>
<div class="card shadow border-0">
    <div class="card-body p-4">
        <h1 class="h4 mb-3">Установка базы TOPTIME</h1>

        <div class="mb-3 small">
            <strong>БД:</strong> <?= e(DB_NAME) ?><br>
            <strong>Хост:</strong> <?= e(DB_HOST) ?><br>
            <strong>Пользователь:</strong> <?= e(DB_USER) ?><br>
            <strong>Статус:</strong>
            <?php if ($dbOk): ?>
                <span class="text-success">подключено</span>
            <?php else: ?>
                <span class="text-danger">ошибка подключения</span>
            <?php endif; ?>
        </div>

        <?php if ($currentTables): ?>
        <div class="alert alert-info py-2">
            Уже есть таблицы: <code><?= e(implode(', ', $currentTables)) ?></code>
        </div>
        <?php else: ?>
        <div class="alert alert-warning py-2">
            Таблиц пока нет. Нажмите кнопку ниже, чтобы создать их.
        </div>
        <?php endif; ?>

        <?php foreach ($errors as $err): ?>
        <div class="alert alert-danger py-2"><?= e($err) ?></div>
        <?php endforeach; ?>

        <?php foreach ($messages as $msg): ?>
        <div class="alert alert-success py-2"><?= e($msg) ?></div>
        <?php endforeach; ?>

        <?php if (!$done): ?>
        <form method="post">
            <button type="submit" name="install" value="1" class="btn btn-dark w-100">
                Создать таблицы и заполнить начальными данными
            </button>
        </form>
        <p class="text-muted small mt-3 mb-0">
            Будут созданы таблицы: users, settings, rooms, pages, posts, reviews, media<br>
            и добавлены начальные данные. При повторном запуске существующие записи не дублируются.
        </p>
        <?php else: ?>
        <a href="/admin/" class="btn btn-success w-100">Перейти в админку</a>
        <p class="text-danger small mt-3 mb-0 fw-semibold">
            Удалите файл install.php с сервера прямо сейчас!
        </p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
