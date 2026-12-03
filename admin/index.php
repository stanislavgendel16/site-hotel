<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';
require_once dirname(__DIR__) . '/includes/version.php';

// Простая проверка авторизации
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$pageTitle = 'Админка · TOPTIME';

// Check DB connection
$dbOk = false;
$dbError = '';
try {
    getDB()->query('SELECT 1');
    $dbOk = true;
} catch (Exception $e) {
    $dbError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f2eb; font-family: system-ui, sans-serif; }
        .sidebar { min-height: 100vh; background: #1a1612; color: #fff; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 0.6rem 1rem; border-radius: 4px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .brand { padding: 1.5rem 1rem; font-weight: 600; letter-spacing: 0.1em; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .content { padding: 2rem; }
        .stat-card { background: #fff; border-radius: 8px; padding: 1.5rem; border: 1px solid #e8e0d0; }
        .status-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
        .status-ok { background: #28a745; }
        .status-fail { background: #dc3545; }
    </style>
</head>
<body><div class="container-fluid"><div class="row"><div class="col-12 px-3 pt-3"><?=adminLangSwitcher()?></div></div></div>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 sidebar p-0">
            <div class="brand">TOPTIME Desk</div>
            <nav class="p-3">
                <a href="index.php" class="active"><i class="bi bi-speedometer2 me-2"></i>Дашборд</a>
                <a href="rooms.php"><i class="bi bi-house me-2"></i>Апартаменты</a>
                <a href="posts.php"><i class="bi bi-journal-text me-2"></i>Путеводитель</a>
                <a href="pages.php"><i class="bi bi-file-earmark-richtext me-2"></i><?=e(adminT('pages'))?></a>
                <a href="menu.php"><i class="bi bi-list me-2"></i><?=e(adminT('menu'))?></a>
                <a href="favicon.php"><i class="bi bi-image me-2"></i><?=e(adminT('favicon'))?></a>
                <a href="settings.php"><i class="bi bi-gear me-2"></i>Настройки</a>
                <a href="version.php"><i class="bi bi-clock-history me-2"></i>Версия и обновления <span class="badge bg-secondary ms-1"><?= e(APP_VERSION) ?></span></a>
                <hr class="border-secondary">
                <a href="<?= url() ?>" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i>Сайт</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Выход</a>
            </nav>
        </div>
        <div class="col-md-9 col-lg-10 content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div><h1 class="h3 mb-1"><?=e(adminT('dashboard'))?></h1><div class="small text-muted">TOPTIME Desk · версия <?= e(APP_VERSION) ?></div></div>
                <div class="small">
                    База данных:
                    <span class="status-dot <?= $dbOk ? 'status-ok' : 'status-fail' ?>"></span>
                    <strong><?= $dbOk ? 'подключена' : 'нет связи' ?></strong>
                    <?php if (!$dbOk && $dbError): ?>
                    <span class="text-muted ms-1">(<?= e(mb_substr($dbError, 0, 80)) ?>)</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="text-muted small">Апартаментов</div>
                        <div class="fs-3 fw-semibold">
                            <?php
                            try {
                                echo getDB()->query('SELECT COUNT(*) FROM rooms WHERE is_active=1')->fetchColumn();
                            } catch (Exception $e) { echo '—'; }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="text-muted small">Статей в гиде</div>
                        <div class="fs-3 fw-semibold">
                            <?php
                            try {
                                echo getDB()->query('SELECT COUNT(*) FROM posts WHERE is_published=1')->fetchColumn();
                            } catch (Exception $e) { echo '—'; }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="text-muted small">Игровая комната</div>
                        <div class="fs-3 fw-semibold">
                            <?= getSetting('games_room_enabled') == '1' ? 'Вкл' : 'Выкл' ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="text-muted small">Smoobu</div>
                        <div class="fs-3 fw-semibold">
                            <?= getSetting('smoobu_embed_code') ? 'Подключён' : 'Заглушка' ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Быстрый старт</h5>
                    <ol class="mb-0">
                        <li class="mb-2">Создайте базу данных в панели Beget и импортируйте файл <code>sql/schema.sql</code></li>
                        <li class="mb-2">Пропишите данные подключения в <code>includes/config.php</code></li>
                        <li class="mb-2">Зайдите в <strong>Настройки</strong> и вставьте код виджета Smoobu (когда получите доступ)</li>
                        <li class="mb-2">Загрузите реальные фото апартаментов в раздел <strong>Медиа</strong> и привяжите к номерам</li>
                        <li>Включите блок «Игровая» когда будет готов контент</li>
                    </ol>
                </div>
            </div>

            <div class="alert alert-info mt-4">
                <strong>Безопасность:</strong> используйте индивидуальный пароль администратора и не оставляйте установочные файлы на сервере.
            </div>
        </div>
    </div>
</div>
</body>
</html>
