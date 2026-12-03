<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';
require_once dirname(__DIR__) . '/includes/version.php';
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$releaseNotes = require dirname(__DIR__) . '/includes/changelog.php';
$databaseVersion = null;
$installedAt = null;

try {
    $stmt = getDB()->prepare("SELECT meta_value FROM app_meta WHERE meta_key = 'app_version' LIMIT 1");
    $stmt->execute();
    $storedVersion = $stmt->fetchColumn();
    if ($storedVersion) {
        $databaseVersion = $storedVersion;
    }
    $installedAt = getDB()->query("SELECT updated_at FROM app_meta WHERE meta_key = 'app_version'")->fetchColumn();
} catch (Exception $e) {
    // app_meta is optional; the code version remains available without it.
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Версия и обновления · TOPTIME Desk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f2eb; }
        .sidebar { min-height: 100vh; background: #1a1612; color: #fff; }
        .sidebar a { color: rgba(255,255,255,.7); text-decoration: none; display: block; padding: .6rem 1rem; border-radius: 4px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,.1); color: #fff; }
        .sidebar .brand { padding: 1.5rem 1rem; font-weight: 600; letter-spacing: .1em; border-bottom: 1px solid rgba(255,255,255,.1); }
        .content { padding: 2rem; }
        .release { border-left: 3px solid #b7a88b; }
    </style>
</head>
<body><div class="container-fluid"><div class="row"><div class="col-12 px-3 pt-3"><?=adminLangSwitcher()?></div></div></div>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 sidebar p-0">
            <div class="brand">TOPTIME Desk</div>
            <nav class="p-3">
                <a href="index.php"><i class="bi bi-speedometer2 me-2"></i><?=e(adminT('dashboard'))?></a>
                <a href="rooms.php"><i class="bi bi-house me-2"></i><?=e(adminT('apartments'))?></a>
                <a href="posts.php"><i class="bi bi-journal-text me-2"></i><?=e(adminT('guide'))?></a>
                <a href="blocks.php"><i class="bi bi-layout-text-window me-2"></i>Блоки страниц</a>
                <a href="settings.php"><i class="bi bi-gear me-2"></i><?=e(adminT('settings'))?></a>
                <a href="version.php" class="active"><i class="bi bi-clock-history me-2"></i><?=e(adminT('version'))?></a>
                <hr class="border-secondary">
                <a href="<?= e(url()) ?>" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-2"></i><?=e(adminT('site'))?></a>
                <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i><?=e(adminT('logout'))?></a>
            </nav>
        </aside>
        <main class="col-md-9 col-lg-10 content">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 mb-1">Версия и обновления</h1>
                    <div class="text-muted small">История выпусков TOPTIME Desk</div>
                </div>
                <span class="badge text-bg-success">Текущая версия</span>
            </div>

            <section class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="text-muted small mb-1">Установленная версия</div>
                    <div class="display-5 fw-semibold"><?= e(APP_VERSION) ?></div>
                    <div class="small text-muted mt-2">
                        Версия приложения определяется файлами сайта.
                        <?php if ($databaseVersion): ?>
                            <div class="mt-2">Версия, записанная в БД: <strong><?= e($databaseVersion) ?></strong><?php if ($installedAt): ?> · обновлено <?= e($installedAt) ?><?php endif; ?></div>
                        <?php else: ?>
                            <div class="mt-2">Метаданные версии в БД пока не зарегистрированы. Это не мешает работе сайта.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <h2 class="h5 mb-3">История изменений</h2>
            <?php foreach ($releaseNotes as $release): ?>
            <article class="card border-0 shadow-sm mb-3 release">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <h3 class="h5 mb-0">Версия <?= e($release['version']) ?> — <?= e($release['title']) ?></h3>
                        <span class="text-muted small"><?= e($release['date']) ?></span>
                    </div>
                    <ul class="mb-0">
                        <?php foreach ($release['changes'] as $change): ?>
                        <li class="mb-1"><?= e($change) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </article>
            <?php endforeach; ?>

            <div class="small text-muted mt-4">
                Полный журнал изменений находится в файле <code>CHANGELOG.md</code> в репозитории.
            </div>
        </main>
    </div>
</div>
</body>
</html>
