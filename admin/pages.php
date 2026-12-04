<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';
require_once dirname(__DIR__) . '/includes/page_status.php';

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['admin_csrf'];
$message = '';
$error = '';

$systemContentSlugs = ['home_hero', 'about'];
$builtInPages = [
    'home' => ['title' => 'Главная', 'file' => 'index.php'],
    'apartments' => ['title' => 'Апартаменты', 'file' => 'apartments.php'],
    'hotel' => ['title' => 'Отель', 'file' => 'hotel.php'],
    'guide' => ['title' => 'Путеводитель', 'file' => 'guide.php'],
    'services' => ['title' => 'Услуги', 'file' => 'services.php'],
    'stay' => ['title' => 'Заезд', 'file' => 'stay.php'],
    'contacts' => ['title' => 'Контакты', 'file' => 'contacts.php'],
    'booking' => ['title' => 'Бронирование', 'file' => 'booking.php'],
];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!hash_equals($csrfToken, (string)($_POST['csrf_token'] ?? ''))) {
            throw new RuntimeException(adminT('form_expired'));
        }
        $action = (string)($_POST['action'] ?? '');
        $pdo = getDB();

        if ($action === 'set_home') {
            $slug = trim((string)($_POST['slug'] ?? ''));
            $exists = isset($builtInPages[$slug]);
            if ($exists && !pageIsPublished($slug)) $exists = false;
            if (!$exists) {
                $check = $pdo->prepare("SELECT id,is_active FROM pages WHERE slug = ? AND slug NOT IN ('home_hero','about') LIMIT 1");
                $check->execute([$slug]);
                $custom = $check->fetch(PDO::FETCH_ASSOC);
                $exists = $custom && (int)$custom['is_active'] === 1;
            }
            if (!$exists) throw new RuntimeException(adminT('page_unpublished_error'));
            $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
            $stmt->execute(['homepage_slug', $slug]);
            $message = adminT('homepage_updated');
        } elseif ($action === 'toggle_builtin') {
            $slug = trim((string)($_POST['slug'] ?? ''));
            if (!isset($builtInPages[$slug]) || $slug === 'home') throw new RuntimeException(adminT('cannot_change_home_publish'));
            $key = 'page_published_' . $slug;
            $current = getSetting($key, '1') === '1' ? '1' : '0';
            $next = $current === '1' ? '0' : '1';
            if ($next === '0' && getSetting('homepage_slug', 'home') === $slug) {
                $pdo->prepare("INSERT INTO settings (setting_key,setting_value) VALUES ('homepage_slug','home') ON DUPLICATE KEY UPDATE setting_value='home'")->execute();
            }
            $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
            $stmt->execute([$key, $next]);
            $message = $next === '1' ? 'Страница опубликована.' : 'Страница снята с публикации.';
        } elseif ($action === 'toggle_custom') {
            $id = (int)($_POST['id'] ?? 0);
            $stmt = $pdo->prepare("SELECT slug,is_active FROM pages WHERE id = ? AND slug NOT IN ('home_hero','about')");
            $stmt->execute([$id]);
            $customPage = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$customPage) throw new RuntimeException(adminT('page_not_found'));
            $nextActive = (int)$customPage['is_active'] === 1 ? 0 : 1;
            $pdo->prepare('UPDATE pages SET is_active = ? WHERE id = ?')->execute([$nextActive, $id]);
            if ($nextActive === 0 && getSetting('homepage_slug', 'home') === $customPage['slug']) {
                $pdo->prepare("INSERT INTO settings (setting_key,setting_value) VALUES ('homepage_slug','home') ON DUPLICATE KEY UPDATE setting_value='home'")->execute();
            }
            $message = adminT('page_status_updated');
        } elseif ($action === 'delete_custom') {
            $id = (int)($_POST['id'] ?? 0);
            $stmt = $pdo->prepare("SELECT slug FROM pages WHERE id = ? AND slug NOT IN ('home_hero','about')");
            $stmt->execute([$id]);
            $slug = (string)$stmt->fetchColumn();
            if ($slug === '') throw new RuntimeException(adminT('page_not_found'));
            if (getSetting('homepage_slug', 'home') === $slug) {
                $pdo->prepare("INSERT INTO settings (setting_key,setting_value) VALUES ('homepage_slug','home') ON DUPLICATE KEY UPDATE setting_value='home'")->execute();
            }
            // Remove page-specific live-editor data so recreating the same slug starts clean.
            $pdo->prepare('DELETE FROM settings WHERE setting_key = ?')->execute(['inline_content_custom-' . $slug]);
            $pdo->prepare('DELETE FROM pages WHERE id = ?')->execute([$id]);
            $message = adminT('page_deleted');
        } elseif ($action === 'create_custom') {
            $title = trim((string)($_POST['title_ru'] ?? ''));
            $slug = strtolower(trim((string)($_POST['slug'] ?? '')));
            $slug = trim(preg_replace('~[^a-z0-9-]+~', '-', $slug), '-');
            if ($title === '' || $slug === '') throw new RuntimeException(adminT('page_name_slug_required'));
            if (isset($builtInPages[$slug]) || in_array($slug, $systemContentSlugs, true)) throw new RuntimeException(adminT('reserved_slug'));
            $stmt = $pdo->prepare('INSERT INTO pages (slug,title_ru,title_en,content_ru,content_en,meta_title,meta_description,is_active) VALUES (?,?,NULL,?,NULL,NULL,?,0)');
            $stmt->execute([$slug, $title, '', '']);
            $newId = (int)$pdo->lastInsertId();
            header('Location: ../page.php?slug=' . rawurlencode($slug));
            exit;
        }
    }
} catch (Throwable $e) {
    $error = $e->getMessage();
}

$customPages = [];
try {
    $customPages = getDB()->query("SELECT id,slug,title_ru,is_active,updated_at FROM pages WHERE slug NOT IN ('home_hero','about') ORDER BY updated_at DESC,id DESC")->fetchAll();
} catch (Throwable $e) {
    $error = $error ?: 'Не удалось загрузить список страниц: ' . $e->getMessage();
}
$homepageSlug = (string)getSetting('homepage_slug', 'home');
?>
<!DOCTYPE html>
<html lang="<?= e(adminLang()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../assets/img/favicon-admin.svg">
    <title>Страницы сайта · TOPTIME Desk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body{background:#f5f2eb}.sidebar{min-height:100vh;background:#1a1612;color:#fff}
        .sidebar a{color:rgba(255,255,255,.7);text-decoration:none;display:block;padding:.6rem 1rem;border-radius:4px}
        .sidebar a:hover,.sidebar a.active{background:rgba(255,255,255,.1);color:#fff}
        .sidebar .brand{padding:1.5rem 1rem;font-weight:600;letter-spacing:.1em;border-bottom:1px solid rgba(255,255,255,.1)}
        .content{padding:2rem}.page-row{background:#fff;border:1px solid #e8e0d0;border-radius:10px;padding:1rem}
    </style>
</head>
<body>
<div class="container-fluid"><div class="row">
    <?php require __DIR__ . '/_sidebar.php'; ?>
    <main class="col-md-9 col-lg-10 content">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div><h1 class="h3 mb-1"><?= e(adminT('page_title')) ?></h1><p class="text-muted mb-0"><?= e(adminT('page_manager_intro')) ?></p></div>
            <a class="btn btn-dark" href="#new-page"><i class="bi bi-plus-lg me-1"></i><?= e(adminT('add_page_button')) ?></a>
        </div>
        <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

        <section class="mb-4">
            <h2 class="h5 mb-3"><?= e(adminT('page_list')) ?></h2>
            <div class="d-grid gap-2">
                <?php foreach ($builtInPages as $slug => $page): 
                    $published = $slug === 'home' || getSetting('page_published_' . $slug, '1') === '1';
                    $isHome = $homepageSlug === $slug;
                ?>
                <div class="page-row d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-file-earmark-text fs-4 text-secondary"></i>
                        <div><div class="fw-semibold"><?= e($page['title']) ?><?php if($isHome): ?> <span class="badge text-bg-warning ms-1"><?= e(adminT('homepage_badge')) ?></span><?php endif; ?></div><small class="text-muted"><?= e($page['file']) ?> · <?= e(adminT('built_in_page')) ?></small></div>
                    </div>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="badge <?= $published?'text-bg-success':'text-bg-secondary' ?>"><?= e($published ? adminT('page_status_published') : adminT('page_status_unpublished')) ?></span>
                        <?php if (!$isHome): ?>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>"><input type="hidden" name="action" value="set_home"><input type="hidden" name="slug" value="<?= e($slug) ?>">
                            <button class="btn btn-sm btn-outline-dark" type="submit"><?= e(adminT('set_homepage')) ?></button>
                        </form>
                        <?php endif; ?>
                        <?php if ($slug !== 'home'): ?>
                        <form method="post" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>"><input type="hidden" name="action" value="toggle_builtin"><input type="hidden" name="slug" value="<?= e($slug) ?>">
                            <button class="btn btn-sm btn-outline-secondary" type="submit"><?= e($published ? adminT('unpublish_page') : adminT('publish_page_button')) ?></button>
                        </form>
                        <?php endif; ?>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url($page['file'])) ?>" target="_blank" rel="noopener"> <?= e(adminT('open_live_editor')) ?></a>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php foreach ($customPages as $page): 
                    $slug=(string)$page['slug']; $isHome=$homepageSlug===$slug; $published=(int)$page['is_active']===1;
                ?>
                <div class="page-row d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <i class="bi bi-file-earmark-richtext fs-4 text-secondary"></i>
                        <div><div class="fw-semibold"><?= e($page['title_ru']) ?><?php if($isHome): ?> <span class="badge text-bg-warning ms-1"><?= e(adminT('homepage_badge')) ?></span><?php endif; ?></div><small class="text-muted">page.php?slug=<?= e($slug) ?> · <?= e(adminT('custom_page')) ?></small></div>
                    </div>
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="badge <?= $published?'text-bg-success':'text-bg-secondary' ?>"><?= e($published ? adminT('page_status_published') : adminT('page_status_draft')) ?></span>
                        <form method="post" class="d-inline"><input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>"><input type="hidden" name="action" value="set_home"><input type="hidden" name="slug" value="<?= e($slug) ?>"><button class="btn btn-sm btn-outline-dark" type="submit"><?= e(adminT('set_homepage')) ?></button></form>
                        <a class="btn btn-sm btn-outline-dark" href="<?= e(url('page.php?slug=' . rawurlencode($slug))) ?>" target="_blank" rel="noopener"> <?= e(adminT('open_live_editor')) ?></a>
                        <form method="post" class="d-inline"><input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>"><input type="hidden" name="action" value="toggle_custom"><input type="hidden" name="id" value="<?= (int)$page['id'] ?>"><button class="btn btn-sm btn-outline-secondary" type="submit"><?= e($published ? adminT('unpublish_page') : adminT('publish_page_button')) ?></button></form>
                        <form method="post" class="d-inline" onsubmit="return confirm(<?= json_encode(adminT('delete_page_confirm'), JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_TAG|JSON_HEX_AMP) ?>)"><input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>"><input type="hidden" name="action" value="delete_custom"><input type="hidden" name="id" value="<?= (int)$page['id'] ?>"><button class="btn btn-sm btn-outline-danger" type="submit">Удалить</button></form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="new-page" class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5 mb-3"><?= e(adminT('new_page')) ?></h2>
                <form method="post" class="row g-3">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>"><input type="hidden" name="action" value="create_custom">
                    <div class="col-md-6"><label class="form-label"><?= e(adminT('page_name')) ?></label><input class="form-control" name="title_ru" required maxlength="200"></div>
                    <div class="col-md-4"><label class="form-label"><?= e(adminT('page_address')) ?></label><input class="form-control" name="slug" required pattern="[A-Za-z0-9-]+" placeholder="about-us"></div>
                    <div class="col-md-2 d-flex align-items-end"><button class="btn btn-dark w-100" type="submit"> <?= e(adminT('create_page')) ?></button></div>
                </form>
                <p class="form-text mt-2 mb-0"><?= e(adminT('new_page_note')) ?></p>
            </div>
        </section>
    </main>
</div></div>
</body></html>
