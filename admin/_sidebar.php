<?php
/**
 * Единая боковая навигация админки.
 * Подключается после проверки авторизации.
 */
require_once __DIR__ . '/i18n.php';
$adminCurrentFile = basename($_SERVER['PHP_SELF'] ?? '');
$adminVersionFile = dirname(__DIR__) . '/VERSION';
$adminVersion = is_file($adminVersionFile) ? trim((string)file_get_contents($adminVersionFile)) : '';
$adminNavItems = [
    ['file' => 'index.php', 'icon' => 'speedometer2', 'label' => adminT('dashboard')],
    ['file' => 'pages.php', 'icon' => 'files', 'label' => adminT('pages')],
    ['file' => 'slider.php', 'icon' => 'images', 'label' => adminT('slider')],
    ['file' => 'rooms.php', 'icon' => 'house', 'label' => adminT('apartments')],
    ['file' => 'posts.php', 'icon' => 'journal-text', 'label' => adminT('guide')],
    ['file' => 'settings.php', 'icon' => 'gear', 'label' => adminT('settings')],
    ['file' => 'password.php', 'icon' => 'key', 'label' => adminT('password')],
];
?>
<div class="col-md-3 col-lg-2 sidebar p-0">
    <div class="brand">TOPTIME Desk<?php if ($adminVersion !== ''): ?><small class="d-block mt-1 text-white-50">v<?= e($adminVersion) ?></small><?php endif; ?></div>
    <nav class="p-3" aria-label="<?= e(adminT('settings')) ?>">
        <?php foreach ($adminNavItems as $item): ?>
            <a href="<?= e($item['file']) ?>" class="<?= $adminCurrentFile === $item['file'] ? 'active' : '' ?>">
                <i class="bi bi-<?= e($item['icon']) ?> me-2" aria-hidden="true"></i><?= e($item['label']) ?>
            </a>
        <?php endforeach; ?>
        <hr class="border-secondary">
        <a href="<?= e(url()) ?>" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-2" aria-hidden="true"></i><?= e(adminT('site')) ?></a>
        <a href="logout.php"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i><?= e(adminT('logout')) ?></a>
    </nav>
</div>
