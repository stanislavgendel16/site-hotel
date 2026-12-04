<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';
require_once dirname(__DIR__) . '/includes/hero_slider.php';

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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrfToken, (string)($_POST['csrf_token'] ?? ''))) {
        $error = adminT('form_expired');
    } else {
        $action = (string)($_POST['action'] ?? '');
        try {
            $slides = getHeroDbSlides();
            if ($action === 'upload') {
                $added = 0;
                if (!empty($_FILES['slides']['name'][0])) {
                    $count = count($_FILES['slides']['name']);
                    for ($i = 0; $i < $count; $i++) {
                        if (($_FILES['slides']['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) continue;
                        $_FILES['_slide_tmp'] = [
                            'name' => $_FILES['slides']['name'][$i],
                            'type' => $_FILES['slides']['type'][$i],
                            'tmp_name' => $_FILES['slides']['tmp_name'][$i],
                            'error' => $_FILES['slides']['error'][$i],
                            'size' => $_FILES['slides']['size'][$i],
                        ];
                        $fn = uploadImage('_slide_tmp', 'hero');
                        if ($fn) {
                            $slides[] = ['image' => 'assets/uploads/' . $fn, 'alt' => ''];
                            try { saveMediaRecord($fn, (string)$_FILES['slides']['name'][$i], 'hero', null); } catch (Exception $e) {}
                            $added++;
                        }
                    }
                }
                saveHeroSlides($slides);
                $message = $added > 0 ? ('Загружено фото: ' . $added) : 'Нет новых файлов для загрузки';
            } elseif ($action === 'save_alts') {
                $alts = $_POST['alt'] ?? [];
                foreach ($slides as $i => $s) {
                    $slides[$i]['alt'] = mb_substr(trim((string)($alts[$i] ?? '')), 0, 200);
                }
                saveHeroSlides($slides);
                // autoplay settings
                $pdo = getDB();
                $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
                $stmt->execute(['hero_slider_autoplay', isset($_POST['autoplay']) ? '1' : '0']);
                $interval = (int)($_POST['interval'] ?? 6);
                if ($interval < 3) $interval = 3;
                if ($interval > 20) $interval = 20;
                $stmt->execute(['hero_slider_interval', (string)$interval]);
                $message = 'Слайдер сохранён';
            } elseif ($action === 'move') {
                $index = (int)($_POST['index'] ?? -1);
                $dir = (int)($_POST['dir'] ?? 0);
                $j = $index + $dir;
                if (isset($slides[$index]) && isset($slides[$j])) {
                    $tmp = $slides[$index];
                    $slides[$index] = $slides[$j];
                    $slides[$j] = $tmp;
                    saveHeroSlides($slides);
                    $message = 'Порядок изменён';
                }
            } elseif ($action === 'delete') {
                $index = (int)($_POST['index'] ?? -1);
                if (isset($slides[$index])) {
                    $file = basename((string)$slides[$index]['image']);
                    array_splice($slides, $index, 1);
                    saveHeroSlides($slides);
                    // Try to remove the physical file if it is a local upload.
                    if (preg_match('/^hero_[A-Za-z0-9_.-]+$/', $file)) {
                        @unlink(UPLOADS_PATH . '/' . $file);
                    }
                    $message = 'Слайд удалён';
                }
            }
        } catch (Throwable $e) {
            $error = 'Ошибка: ' . $e->getMessage();
        }
    }
}

$slides = getHeroDbSlides();
$defaultSlides = defaultHeroSlides();
$autoplay = heroSliderAutoplay();
$interval = heroSliderInterval();
?>
<!DOCTYPE html>
<html lang="<?= e(adminLang()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../assets/img/favicon-admin.svg">
    <title>Слайдер главной · TOPTIME Desk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f2eb; }
        .sidebar { min-height: 100vh; background: #1a1612; color: #fff; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 0.6rem 1rem; border-radius: 4px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .brand { padding: 1.5rem 1rem; font-weight: 600; letter-spacing: 0.1em; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .content { padding: 2rem; }
        .slide-row { background: #fff; border: 1px solid #e8e0d0; border-radius: 10px; padding: 1rem; }
        .slide-thumb { width: 180px; height: 110px; object-fit: cover; border-radius: 8px; background: #e8e0d0; flex-shrink: 0; }
        .drop-hint { border: 2px dashed #c4a35a; border-radius: 10px; background: #fff; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php require __DIR__ . '/_sidebar.php'; ?>
        <main class="col-md-9 col-lg-10 content">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Слайдер главной страницы</h1>
                    <p class="text-muted mb-0">Фото первого экрана. Рекомендуется 3–6 горизонтальных фото 1920×1080 или больше. Пока своих фото нет — показываются стандартные фото отеля.</p>
                </div>
                <a class="btn btn-outline-dark" href="<?= e(url()) ?>" target="_blank" rel="noopener">
                    <i class="bi bi-eye me-1"></i> Посмотреть главную
                </a>
            </div>

            <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

            <div class="drop-hint p-4 mb-4">
                <form method="post" enctype="multipart/form-data" class="row g-3 align-items-end">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="action" value="upload">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Добавить фото в слайдер</label>
                        <input type="file" name="slides[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple required>
                        <div class="form-text">JPG, PNG или WebP до 8 МБ. Можно выбрать несколько файлов сразу.</div>
                    </div>
                    <div class="col-md-4">
                        <button class="btn btn-dark w-100" type="submit"><i class="bi bi-cloud-upload me-1"></i> Загрузить</button>
                    </div>
                </form>
            </div>

            <?php if (!$slides): ?>
                <div class="alert alert-info">Своих фото пока нет — на главной показываются стандартные фото отеля (ниже). Загрузите свои фото выше, чтобы заменить их.</div>
                <?php if ($defaultSlides): ?>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <?php foreach ($defaultSlides as $ds): ?>
                    <img src="<?= e(heroSlideUrl($ds['image'])) ?>" class="slide-thumb" alt="" style="opacity:.85">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            <?php else: ?>
                <form method="post">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <input type="hidden" name="action" value="save_alts">
                    <div class="d-grid gap-3 mb-4">
                        <?php foreach ($slides as $i => $s): ?>
                        <div class="slide-row d-flex flex-wrap gap-3 align-items-center">
                            <span class="badge text-bg-dark fs-6"><?= $i + 1 ?></span>
                            <img src="<?= e(heroSlideUrl($s['image'])) ?>" class="slide-thumb" alt="">
                            <div class="flex-grow-1" style="min-width:220px">
                                <label class="form-label small text-muted">Подпись (alt-текст, необязательно)</label>
                                <input type="text" name="alt[<?= $i ?>]" class="form-control" maxlength="200" value="<?= e($s['alt']) ?>" placeholder="Например: Вид на дом зимой">
                                <div class="small text-muted mt-1 text-truncate"><?= e($s['image']) ?></div>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-sm btn-outline-secondary" type="submit" form="move-up-<?= $i ?>" title="Выше" <?= $i === 0 ? 'disabled' : '' ?>>↑</button>
                                <button class="btn btn-sm btn-outline-secondary" type="submit" form="move-down-<?= $i ?>" title="Ниже" <?= $i === count($slides) - 1 ? 'disabled' : '' ?>>↓</button>
                                <button class="btn btn-sm btn-outline-danger" type="submit" form="del-<?= $i ?>" title="Удалить" onclick="return confirm('Удалить этот слайд?')"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body row g-3 align-items-end">
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="autoplay" id="autoplay" <?= $autoplay ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="autoplay">Автопрокрутка слайдов</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="interval">Пауза между слайдами (сек)</label>
                                <input type="number" min="3" max="20" name="interval" id="interval" class="form-control" value="<?= (int)$interval ?>">
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-dark w-100" type="submit"><i class="bi bi-check-lg me-1"></i> Сохранить подписи и настройки</button>
                            </div>
                        </div>
                    </div>
                </form>

                <?php foreach ($slides as $i => $s): ?>
                    <form method="post" id="move-up-<?= $i ?>" class="d-none">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="action" value="move">
                        <input type="hidden" name="index" value="<?= $i ?>">
                        <input type="hidden" name="dir" value="-1">
                    </form>
                    <form method="post" id="move-down-<?= $i ?>" class="d-none">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="action" value="move">
                        <input type="hidden" name="index" value="<?= $i ?>">
                        <input type="hidden" name="dir" value="1">
                    </form>
                    <form method="post" id="del-<?= $i ?>" class="d-none">
                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="index" value="<?= $i ?>">
                    </form>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </div>
</div>
</body>
</html>
