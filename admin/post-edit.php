<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$post = [
    'slug' => '', 'title_ru' => '', 'title_en' => '', 'excerpt_ru' => '',
    'content_ru' => '', 'category' => 'guide', 'is_published' => 0
];
$message = '';
$error = '';

if ($id > 0) {
    try {
        $stmt = getDB()->prepare('SELECT * FROM posts WHERE id = ?');
        $stmt->execute([$id]);
        $found = $stmt->fetch();
        if ($found) $post = $found;
        else { $error = 'Не найдено'; $id = 0; }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'slug' => trim($_POST['slug'] ?? ''),
        'title_ru' => trim($_POST['title_ru'] ?? ''),
        'title_en' => trim($_POST['title_en'] ?? ''),
        'excerpt_ru' => trim($_POST['excerpt_ru'] ?? ''),
        'content_ru' => trim($_POST['content_ru'] ?? ''),
        'category' => trim($_POST['category'] ?? 'guide'),
        'is_published' => isset($_POST['is_published']) ? 1 : 0,
    ];
    if ($data['slug'] === '' || $data['title_ru'] === '') {
        $error = 'Slug и заголовок обязательны';
    } else {
        try {
            $pdo = getDB();
            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE posts SET slug=?, title_ru=?, title_en=?, excerpt_ru=?, content_ru=?, category=?, is_published=?, published_at=IF(?=1 AND published_at IS NULL, NOW(), published_at) WHERE id=?');
                $stmt->execute([$data['slug'], $data['title_ru'], $data['title_en'], $data['excerpt_ru'], $data['content_ru'], $data['category'], $data['is_published'], $data['is_published'], $id]);
                $message = 'Сохранено';
            } else {
                $stmt = $pdo->prepare('INSERT INTO posts (slug, title_ru, title_en, excerpt_ru, content_ru, category, is_published, published_at) VALUES (?,?,?,?,?,?,?, IF(?=1, NOW(), NULL))');
                $stmt->execute([$data['slug'], $data['title_ru'], $data['title_en'], $data['excerpt_ru'], $data['content_ru'], $data['category'], $data['is_published'], $data['is_published']]);
                $id = (int)$pdo->lastInsertId();
                $message = 'Статья создана';
            }
            $post = array_merge($post, $data);
        } catch (Exception $e) {
            $error = 'Ошибка: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id ? 'Редактировать' : 'Новая' ?> статья · TOPTIME</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f2eb; }
        .sidebar { min-height: 100vh; background: #1a1612; color: #fff; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 0.6rem 1rem; border-radius: 4px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .brand { padding: 1.5rem 1rem; font-weight: 600; letter-spacing: 0.1em; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .content { padding: 2rem; }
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
                <a href="posts.php" class="active"><i class="bi bi-journal-text me-2"></i><?=e(adminT('guide'))?></a>
                <a href="settings.php"><i class="bi bi-gear me-2"></i><?=e(adminT('settings'))?></a>
                <hr class="border-secondary">
                <a href="<?= url() ?>" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i><?=e(adminT('site'))?></a>
                <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i><?=e(adminT('logout'))?></a>
            </nav>
        </div>
        <div class="col-md-9 col-lg-10 content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0"><?= $id ? 'Редактировать статью' : 'Новая статья' ?></h1>
                <a href="posts.php" class="btn btn-outline-secondary">← К списку</a>
            </div>
            <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
            <form method="post" class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Slug *</label>
                            <input type="text" name="slug" class="form-control" required value="<?= e($post['slug']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Заголовок (RU) *</label>
                            <input type="text" name="title_ru" class="form-control" required value="<?= e($post['title_ru']) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Категория</label>
                            <input type="text" name="category" class="form-control" value="<?= e($post['category'] ?? 'guide') ?>" placeholder="Зима / Тропы / Вело">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Краткое описание</label>
                            <textarea name="excerpt_ru" class="form-control" rows="2"><?= e($post['excerpt_ru'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Текст (можно HTML)</label>
                            <textarea name="content_ru" class="form-control" rows="10"><?= e($post['content_ru'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_published" id="is_published" <?= !empty($post['is_published']) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_published">Опубликовано</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-dark px-4">Сохранить</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
