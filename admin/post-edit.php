<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['admin_csrf'];

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post = [
    'slug' => '', 'title_ru' => '', 'title_en' => '', 'excerpt_ru' => '', 'excerpt_en' => '',
    'content_ru' => '', 'content_en' => '', 'category' => 'guide', 'is_published' => 0, 'main_image' => ''
];
$message = '';
$error = '';

if ($id > 0) {
    try {
        $stmt = getDB()->prepare('SELECT * FROM posts WHERE id = ?');
        $stmt->execute([$id]);
        $found = $stmt->fetch();
        if ($found) $post = array_merge($post, $found);
        else { $error = 'Статья не найдена'; $id = 0; }
    } catch (Exception $e) {
        $error = 'Ошибка БД: ' . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrfToken, (string)($_POST['csrf_token'] ?? ''))) {
        $error = adminT('form_expired');
    } else {
        $data = [
            'slug' => trim((string)($_POST['slug'] ?? '')),
            'title_ru' => trim((string)($_POST['title_ru'] ?? '')),
            'title_en' => trim((string)($_POST['title_en'] ?? '')),
            'excerpt_ru' => trim((string)($_POST['excerpt_ru'] ?? '')),
            'excerpt_en' => trim((string)($_POST['excerpt_en'] ?? '')),
            'content_ru' => trim((string)($_POST['content_ru'] ?? '')),
            'content_en' => trim((string)($_POST['content_en'] ?? '')),
            'category' => trim((string)($_POST['category'] ?? 'guide')),
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
            'main_image' => trim((string)($_POST['main_image'] ?? '')),
        ];
        if (isset($_POST['remove_main_image'])) {
            $data['main_image'] = '';
        }
        $up = uploadImage('main_image_file', 'post');
        if ($up) {
            $data['main_image'] = $up;
            try { saveMediaRecord($up, (string)($_FILES['main_image_file']['name'] ?? ''), 'post', $id ?: null); } catch (Exception $e) {}
        }
        if ($data['slug'] === '' || $data['title_ru'] === '') {
            $error = 'Slug и заголовок обязательны';
        } elseif (!preg_match('/^[a-z0-9-]{1,150}$/', $data['slug'])) {
            $error = 'Slug: только латиница, цифры и дефис.';
        } else {
            try {
                $pdo = getDB();
                if ($id > 0) {
                    $stmt = $pdo->prepare('UPDATE posts SET slug=?, title_ru=?, title_en=?, excerpt_ru=?, excerpt_en=?, content_ru=?, content_en=?, category=?, main_image=?, is_published=?, published_at=IF(?=1 AND published_at IS NULL, NOW(), published_at) WHERE id=?');
                    $stmt->execute([$data['slug'], $data['title_ru'], $data['title_en'], $data['excerpt_ru'], $data['excerpt_en'], $data['content_ru'], $data['content_en'], $data['category'], $data['main_image'], $data['is_published'], $data['is_published'], $id]);
                    $message = 'Статья сохранена';
                } else {
                    $stmt = $pdo->prepare('INSERT INTO posts (slug, title_ru, title_en, excerpt_ru, excerpt_en, content_ru, content_en, category, main_image, is_published, published_at) VALUES (?,?,?,?,?,?,?,?,?,?, IF(?=1, NOW(), NULL))');
                    $stmt->execute([$data['slug'], $data['title_ru'], $data['title_en'], $data['excerpt_ru'], $data['excerpt_en'], $data['content_ru'], $data['content_en'], $data['category'], $data['main_image'], $data['is_published'], $data['is_published']]);
                    $id = (int)$pdo->lastInsertId();
                    $message = 'Статья создана';
                }
                $post = array_merge($post, $data);
            } catch (Exception $e) {
                $error = 'Ошибка сохранения: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= e(adminLang()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../assets/img/favicon-admin.svg">
    <title><?= $id ? 'Редактировать статью' : 'Новая статья' ?> · TOPTIME Desk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f2eb; }
        .sidebar { min-height: 100vh; background: #1a1612; color: #fff; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 0.6rem 1rem; border-radius: 4px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .brand { padding: 1.5rem 1rem; font-weight: 600; letter-spacing: 0.1em; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .content { padding: 2rem; }
        .main-preview { max-width: 100%; max-height: 220px; object-fit: cover; border-radius: 8px; background: #e8e0d0; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php require __DIR__ . '/_sidebar.php'; ?>
        <div class="col-md-9 col-lg-10 content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0"><?= $id ? 'Редактировать статью' : 'Новая статья' ?></h1>
                <div class="d-flex gap-2">
                    <?php if ($id > 0 && !empty($post['slug'])): ?>
                    <a href="<?= e(url('guide-post.php?slug=' . urlencode($post['slug']))) ?>" target="_blank" rel="noopener" class="btn btn-outline-dark">
                        <i class="bi bi-eye me-1"></i> Открыть на сайте
                    </a>
                    <?php endif; ?>
                    <a href="posts.php" class="btn btn-outline-secondary">← К списку</a>
                </div>
            </div>
            <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <form method="post" enctype="multipart/form-data" class="card border-0 shadow-sm">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Slug *</label>
                            <input type="text" name="slug" class="form-control" required pattern="[a-z0-9-]+" value="<?= e($post['slug']) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Заголовок (RU) *</label>
                            <input type="text" name="title_ru" class="form-control" required value="<?= e($post['title_ru']) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Заголовок (EN)</label>
                            <input type="text" name="title_en" class="form-control" value="<?= e((string)($post['title_en'] ?? '')) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Категория</label>
                            <input type="text" name="category" class="form-control" value="<?= e($post['category'] ?? 'guide') ?>" placeholder="Зима / Тропы / Вело">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Обложка статьи</label>
                            <input type="hidden" name="main_image" value="<?= e((string)($post['main_image'] ?? '')) ?>">
                            <?php if (!empty($post['main_image'])): ?>
                            <div class="mb-2"><img src="<?= e(mediaUrl($post['main_image'])) ?>" class="main-preview" alt=""></div>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="remove_main_image" id="rm_main" value="1">
                                <label class="form-check-label" for="rm_main">Удалить обложку</label>
                            </div>
                            <?php endif; ?>
                            <input type="file" name="main_image_file" class="form-control" accept="image/jpeg,image/png,image/webp">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Краткое описание (RU)</label>
                            <textarea name="excerpt_ru" class="form-control mb-2" rows="2"><?= e((string)($post['excerpt_ru'] ?? '')) ?></textarea>
                            <label class="form-label">Краткое описание (EN)</label>
                            <textarea name="excerpt_en" class="form-control" rows="2"><?= e((string)($post['excerpt_en'] ?? '')) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Текст (RU, можно HTML)</label>
                            <textarea name="content_ru" class="form-control" rows="10"><?= e((string)($post['content_ru'] ?? '')) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Текст (EN, можно HTML)</label>
                            <textarea name="content_en" class="form-control" rows="10"><?= e((string)($post['content_en'] ?? '')) ?></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_published" id="is_published" <?= !empty($post['is_published']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_published">Опубликовано</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-dark px-4"><i class="bi bi-check-lg me-1"></i> Сохранить</button>
                            <a href="posts.php" class="btn btn-outline-secondary ms-2">Отмена</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
