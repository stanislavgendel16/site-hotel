<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';
require_once dirname(__DIR__) . '/includes/hero_slider.php';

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

function dashCount(string $sql) {
    try {
        return (int)getDB()->query($sql)->fetchColumn();
    } catch (Exception $e) {
        return '—';
    }
}

$roomsCount = dashCount('SELECT COUNT(*) FROM rooms WHERE is_active=1');
$roomsTotal = dashCount('SELECT COUNT(*) FROM rooms');
$postsCount = dashCount('SELECT COUNT(*) FROM posts WHERE is_published=1');
$pagesCount = dashCount("SELECT COUNT(*) FROM pages WHERE is_active=1 AND slug NOT IN ('home_hero','about')");
$slidesCount = 0;
$slidesCustom = 0;
try {
    $slidesCustom = count(getHeroDbSlides());
    $slidesCount = count(getHeroSlides());
} catch (Exception $e) { $slidesCount = '—'; }

$smoobuOn = (bool)getSetting('smoobu_embed_code');
$uploadsWritable = is_dir(UPLOADS_PATH) ? is_writable(UPLOADS_PATH) : is_writable(dirname(UPLOADS_PATH));
$legalOk = is_file(dirname(__DIR__) . '/impressum.php') && is_file(dirname(__DIR__) . '/privacy.php') && is_file(dirname(__DIR__) . '/rules.php');
$debugOn = defined('DEBUG') && DEBUG === true;
$adminVersionFile = dirname(__DIR__) . '/VERSION';
$adminVersion = is_file($adminVersionFile) ? trim((string)file_get_contents($adminVersionFile)) : '';
?>
<!DOCTYPE html>
<html lang="<?= e(adminLang()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../assets/img/favicon-admin.svg">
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
        .stat-card { background: #fff; border-radius: 10px; padding: 1.25rem 1.5rem; border: 1px solid #e8e0d0; height: 100%; }
        .stat-card .num { font-size: 2rem; font-weight: 600; line-height: 1.1; }
        .status-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
        .status-ok { background: #28a745; }
        .status-warn { background: #e0a800; }
        .status-fail { background: #dc3545; }
        .action-card { background: #fff; border: 1px solid #e8e0d0; border-radius: 10px; padding: 1.25rem; height: 100%; text-decoration: none; color: inherit; display: block; transition: transform .2s, box-shadow .2s; }
        .action-card:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(26,22,18,.1); color: inherit; }
        .action-card i { font-size: 1.6rem; color: #8b6914; }
        .check-list { list-style: none; padding: 0; margin: 0; }
        .check-list li { padding: .45rem 0; border-bottom: 1px solid #f0e9d8; display: flex; gap: .6rem; align-items: flex-start; }
        .check-list li:last-child { border-bottom: 0; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php require __DIR__ . '/_sidebar.php'; ?>
        <div class="col-md-9 col-lg-10 content">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <h1 class="h3 mb-0">Дашборд <?php if ($adminVersion !== ''): ?><small class="text-muted fs-6">v<?= e($adminVersion) ?></small><?php endif; ?></h1>
                <div class="small">
                    База данных:
                    <span class="status-dot <?= $dbOk ? 'status-ok' : 'status-fail' ?>"></span>
                    <strong><?= $dbOk ? 'подключена' : 'нет связи' ?></strong>
                    <?php if (!$dbOk && $dbError): ?>
                    <span class="text-muted ms-1">(<?= e(mb_substr($dbError, 0, 80)) ?>)</span>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($debugOn): ?>
            <div class="alert alert-danger">
                <strong>DEBUG включён</strong> в <code>includes/config.php</code>. На боевом сайте поставьте <code>define('DEBUG', false);</code> — иначе посетители увидят технические ошибки.
            </div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="text-muted small">Апартаментов активно</div>
                        <div class="num"><?= e((string)$roomsCount) ?> <small class="text-muted fs-6">/ <?= e((string)$roomsTotal) ?></small></div>
                        <a href="rooms.php" class="small">Управлять →</a>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="text-muted small">Статей в гиде</div>
                        <div class="num"><?= e((string)$postsCount) ?></div>
                        <a href="posts.php" class="small">Управлять →</a>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="text-muted small">Слайдов на главной</div>
                        <div class="num"><?= e((string)$slidesCount) ?> <small class="text-muted fs-6"><?= $slidesCustom > 0 ? 'свои' : 'стандарт' ?></small></div>
                        <a href="slider.php" class="small">Управлять →</a>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card">
                        <div class="text-muted small">Бронирование</div>
                        <div class="num fs-4 pt-1"><?= $smoobuOn ? 'Smoobu ✓' : 'Демо-форма' ?></div>
                        <a href="settings.php" class="small">Настройки →</a>
                    </div>
                </div>
            </div>

            <h2 class="h5 mb-3">Быстрые действия</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <a class="action-card" href="<?= e(url()) ?>" target="_blank" rel="noopener">
                        <i class="bi bi-pencil-square"></i>
                        <div class="fw-semibold mt-2">Править главную на сайте</div>
                        <div class="small text-muted">Визуальный редактор: тексты, фото, блоки. Правки сохраняются отдельно для RU / EN / DE.</div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a class="action-card" href="slider.php">
                        <i class="bi bi-images"></i>
                        <div class="fw-semibold mt-2">Фото слайдера</div>
                        <div class="small text-muted">Загрузка, порядок и подписи фото первого экрана главной страницы.</div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a class="action-card" href="room-edit.php">
                        <i class="bi bi-house-add"></i>
                        <div class="fw-semibold mt-2">Новый апартамент</div>
                        <div class="small text-muted">Карточка, описания на RU/EN, фото и галерея, цена «от».</div>
                    </a>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">Состояние сайта</h5>
                            <ul class="check-list">
                                <li><span class="status-dot mt-1 <?= $uploadsWritable ? 'status-ok' : 'status-fail' ?>"></span><span>Папка загрузок <code>assets/uploads</code> — <?= $uploadsWritable ? 'доступна для записи' : '<strong>нет записи! Проверьте права (755/775)</strong>' ?></span></li>
                                <li><span class="status-dot mt-1 <?= $legalOk ? 'status-ok' : 'status-warn' ?>"></span><span>Юридические страницы (Impressum / Privacy / Rules) — <?= $legalOk ? 'на месте' : 'отсутствуют' ?></span></li>
                                <li><span class="status-dot mt-1 <?= $smoobuOn ? 'status-ok' : 'status-warn' ?>"></span><span>Smoobu — <?= $smoobuOn ? 'код вставлен, виджет живой' : 'показывается демо-форма (вставьте код в Настройках)' ?></span></li>
                                <li><span class="status-dot mt-1 <?= ($slidesCount > 0) ? 'status-ok' : 'status-warn' ?>"></span><span>Слайдер главной — <?= ($slidesCount > 0) ? ('фото: ' . e((string)$slidesCount) . ($slidesCustom > 0 ? '' : ' (стандартные, можно загрузить свои)')) : 'пуст, загрузите фото' ?></span></li>
                                <li><span class="status-dot mt-1 <?= $dbOk ? 'status-ok' : 'status-fail' ?>"></span><span>Пользовательских страниц опубликовано: <?= e((string)$pagesCount) ?></span></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="card-title">Чеклист запуска</h5>
                            <ol class="mb-0 small">
                                <li class="mb-2">Загрузите фото: слайдер главной + обложки и галереи апартаментов.</li>
                                <li class="mb-2">Проверьте 11-й апартамент: в каталоге должно быть 11 карточек (по ТЗ).</li>
                                <li class="mb-2">Вставьте код Smoobu в <a href="settings.php">Настройках</a> — демо-форма сменится живым виджетом.</li>
                                <li class="mb-2">Отдайте Impressum / Privacy / Rules юристу на проверку.</li>
                                <li class="mb-2">Смените пароль <code>admin</code> и выключите <code>DEBUG</code>.</li>
                                <li>Удалите с сервера файлы <code>install.php</code> и <code>install_update*.php</code>.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
