<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: login.php'); exit; }

$message = '';
$error = '';
$pageFilter = $_GET['page'] ?? 'home';

// save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $data = [
        'title_ru' => trim($_POST['title_ru'] ?? ''),
        'content_ru' => trim($_POST['content_ru'] ?? ''),
        'link_url' => trim($_POST['link_url'] ?? ''),
        'link_text_ru' => trim($_POST['link_text_ru'] ?? ''),
        'sort_order' => (int)($_POST['sort_order'] ?? 0),
        'is_visible' => isset($_POST['is_visible']) ? 1 : 0,
        'image' => trim($_POST['image'] ?? ''),
    ];
    // new image upload
    $up = uploadImage('image_file', 'block');
    if ($up) {
        $data['image'] = $up;
        try { saveMediaRecord($up, $_FILES['image_file']['name'] ?? ''); } catch (Exception $e) {}
    }
    try {
        $pdo = getDB();
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE blocks SET title_ru=?, content_ru=?, link_url=?, link_text_ru=?, sort_order=?, is_visible=?, image=? WHERE id=?');
            $stmt->execute([$data['title_ru'], $data['content_ru'], $data['link_url'], $data['link_text_ru'], $data['sort_order'], $data['is_visible'], $data['image'], $id]);
            $message = 'Блок сохранён';
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// toggle
if (isset($_GET['toggle'])) {
    try {
        getDB()->prepare('UPDATE blocks SET is_visible = NOT is_visible WHERE id = ?')->execute([(int)$_GET['toggle']]);
        header('Location: blocks.php?page=' . urlencode($pageFilter));
        exit;
    } catch (Exception $e) { $error = $e->getMessage(); }
}

$blocks = [];
$pages = [];
try {
    $pages = getDB()->query('SELECT DISTINCT page FROM blocks ORDER BY page')->fetchAll(PDO::FETCH_COLUMN);
    $stmt = getDB()->prepare('SELECT * FROM blocks WHERE page = ? ORDER BY sort_order, id');
    $stmt->execute([$pageFilter]);
    $blocks = $stmt->fetchAll();
} catch (Exception $e) {
    $error = 'Таблица blocks не найдена. Запустите /install_update.php — ' . $e->getMessage();
}

$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editBlock = null;
if ($editId) {
    foreach ($blocks as $b) {
        if ((int)$b['id'] === $editId) { $editBlock = $b; break; }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Блоки страниц · TOPTIME</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f2eb; }
        .sidebar { min-height: 100vh; background: #1a1612; color: #fff; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 0.6rem 1rem; border-radius: 4px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .brand { padding: 1.5rem 1rem; font-weight: 600; letter-spacing: 0.1em; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .content { padding: 2rem; }
        .thumb { width: 64px; height: 48px; object-fit: cover; border-radius: 4px; background: #e8e0d0; }
    </style>
</head>
<body><div class="container-fluid"><div class="row"><div class="col-12 px-3 pt-3"><?=adminLangSwitcher()?></div></div></div>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 sidebar p-0">
            <div class="brand">TOPTIME Desk</div>
            <nav class="p-3">
                <a href="index.php"><i class="bi bi-speedometer2 me-2"></i><?=e(adminT('dashboard'))?></a>
                <a href="rooms.php"><i class="bi bi-house me-2"></i><?=e(adminT('apartments'))?></a>
                <a href="posts.php"><i class="bi bi-journal-text me-2"></i><?=e(adminT('guide'))?></a>
                <a href="pages.php"><i class="bi bi-file-earmark-richtext me-2"></i><?=e(adminT('pages'))?></a>
                <a href="menu.php"><i class="bi bi-list me-2"></i><?=e(adminT('menu'))?></a>
                <a href="favicon.php"><i class="bi bi-image me-2"></i><?=e(adminT('favicon'))?></a>
                <a href="settings.php"><i class="bi bi-gear me-2"></i><?=e(adminT('settings'))?></a>
                <a href="version.php"><i class="bi bi-clock-history me-2"></i><?=e(adminT('version'))?></a>
                <hr class="border-secondary">
                <a href="<?= url() ?>" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i><?=e(adminT('site'))?></a>
                <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i><?=e(adminT('logout'))?></a>
            </nav>
        </div>
        <div class="col-md-9 col-lg-10 content">
            <h1 class="h3 mb-3">Блоки страниц</h1>
            <p class="text-muted">Редактируйте тексты, фото и видимость блоков. Порядок задаётся числом «Сортировка».</p>

            <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

            <div class="mb-3">
                <?php foreach (array_unique(array_merge(['home','stay','services','contacts'], $pages)) as $p): ?>
                <a href="?page=<?= urlencode($p) ?>" class="btn btn-sm <?= $pageFilter === $p ? 'btn-dark' : 'btn-outline-dark' ?> me-1 mb-1"><?= e($p) ?></a>
                <?php endforeach; ?>
            </div>

            <?php if ($editBlock): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h2 class="h5">Редактировать: <?= e($editBlock['block_key']) ?></h2>
                    <form method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?= (int)$editBlock['id'] ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Заголовок</label>
                                <input type="text" name="title_ru" class="form-control" value="<?= e($editBlock['title_ru']) ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Сортировка</label>
                                <input type="number" name="sort_order" class="form-control" value="<?= (int)$editBlock['sort_order'] ?>">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_visible" id="vis" <?= $editBlock['is_visible'] ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="vis">Показывать на сайте</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Текст / HTML</label>
                                <textarea name="content_ru" class="form-control" rows="4"><?= e($editBlock['content_ru']) ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Ссылка (URL)</label>
                                <input type="text" name="link_url" class="form-control" value="<?= e($editBlock['link_url'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Текст кнопки</label>
                                <input type="text" name="link_text_ru" class="form-control" value="<?= e($editBlock['link_text_ru'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Текущее фото</label>
                                <input type="hidden" name="image" value="<?= e($editBlock['image'] ?? '') ?>">
                                <?php if (!empty($editBlock['image'])): ?>
                                <div class="mb-2"><img src="<?= e(mediaUrl($editBlock['image'])) ?>" class="thumb" alt="" style="width:120px;height:80px"></div>
                                <?php endif; ?>
                                <input type="file" name="image_file" class="form-control" accept="image/*">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-dark">Сохранить</button>
                                <a href="blocks.php?page=<?= urlencode($pageFilter) ?>" class="btn btn-outline-secondary">Отмена</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Порядок</th>
                                <th>Ключ</th>
                                <th>Заголовок</th>
                                <th>Фото</th>
                                <th>Видимость</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$blocks): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Нет блоков. Запустите install_update.php</td></tr>
                            <?php endif; ?>
                            <?php foreach ($blocks as $b): ?>
                            <tr>
                                <td><?= (int)$b['sort_order'] ?></td>
                                <td><code><?= e($b['block_key']) ?></code></td>
                                <td><?= e($b['title_ru']) ?></td>
                                <td>
                                    <?php if (!empty($b['image'])): ?>
                                    <img src="<?= e(mediaUrl($b['image'])) ?>" class="thumb" alt="">
                                    <?php else: ?>—<?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($b['is_visible']): ?>
                                    <span class="badge bg-success">Виден</span>
                                    <?php else: ?>
                                    <span class="badge bg-secondary">Скрыт</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="?page=<?= urlencode($pageFilter) ?>&edit=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-dark"><i class="bi bi-pencil"></i></a>
                                    <a href="?page=<?= urlencode($pageFilter) ?>&toggle=<?= (int)$b['id'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye<?= $b['is_visible'] ? '-slash' : '' ?>"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
