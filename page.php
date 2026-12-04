<?php
require_once __DIR__ . '/includes/config.php';
$slug = trim((string)($_GET['slug'] ?? ''));
if ($slug === '' || !preg_match('/^[a-z0-9-]{1,100}$/', $slug)) {
    http_response_code(404);
    exit('404 — Page not found');
}
$isAdminPreview = !empty($_SESSION['admin_logged_in']);
$stmt = getDB()->prepare('SELECT * FROM pages WHERE slug = ? AND (is_active = 1 OR ? = 1) LIMIT 1');
$stmt->execute([$slug, $isAdminPreview ? 1 : 0]);
$page = $stmt->fetch();
if (!$page) {
    http_response_code(404);
    exit('404 — Page not found');
}
$lang = currentLang();
$title = $lang === 'en' && !empty($page['title_en']) ? $page['title_en'] : $page['title_ru'];
$content = $lang === 'en' && !empty($page['content_en']) ? $page['content_en'] : (string)($page['content_ru'] ?? '');
$pageTitle = !empty($page['meta_title']) ? $page['meta_title'] : $title . ' · ' . getSetting('site_name', 'TOPTIME');
$pageDescription = (string)($page['meta_description'] ?? '');
$currentPage = 'custom-' . $slug;
$inlinePageKey = 'custom-' . $slug;
require __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(url()) ?>"><?= e(t(['ru'=>'Главная','en'=>'Home','de'=>'Startseite'])) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($title) ?></li>
            </ol>
        </nav>
        <article class="content-page">
            <?php if (!(int)$page['is_active']): ?><div class="alert alert-warning">Черновик — страницу видит только администратор</div><?php endif; ?>
            <h1 class="display-5 mb-4"><?= e($title) ?></h1>
            <?php if ($content !== ''): ?>
                <div class="page-content"><?= nl2br(e($content)) ?></div>
            <?php else: ?>
                <p class="text-muted">Страница создана. Включите режим редактирования на сайте, чтобы добавить содержание.</p>
            <?php endif; ?>
        </article>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
