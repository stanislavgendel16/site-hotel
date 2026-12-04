<?php
/**
 * Обновление схемы v2.6 (похожие апартаменты + этажи).
 * Безопасно запускать поверх любой версии: каждая операция проверяет,
 * не выполнена ли она уже.
 * Откройте один раз: /install_update_v26.php
 * Затем УДАЛИТЕ файл с сервера.
 */
require_once __DIR__ . '/includes/config.php';
header('Content-Type: text/html; charset=utf-8');

$messages = [];
$errors = [];

try {
    $pdo = getDB();

    // --- v2.6: rooms columns (similar rooms manual selection, floor) ---
    try {
        $cols = $pdo->query('SHOW COLUMNS FROM rooms')->fetchAll(PDO::FETCH_COLUMN);
        $needCols = [
            'floor' => 'ADD COLUMN floor tinyint DEFAULT 0',
            'similar_room_ids' => 'ADD COLUMN similar_room_ids text DEFAULT NULL',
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
} catch (Exception $e) {
    $errors[] = 'Подключение к БД: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обновление v2.6</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:640px">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4">Обновление v2.6: похожие апартаменты, этажи</h1>
            <?php foreach ($messages as $m): ?>
            <div class="alert alert-success py-2"><?= htmlspecialchars($m) ?></div>
            <?php endforeach; ?>
            <?php foreach ($errors as $e): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
            <?php if (!$errors): ?>
            <p class="text-success fw-semibold">Готово. Удалите install_update_v26.php с сервера.</p>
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
