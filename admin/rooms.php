<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';
require_once dirname(__DIR__) . '/includes/version.php';

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$message = '';
$error = '';

// Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $stmt = getDB()->prepare('DELETE FROM rooms WHERE id = ?');
        $stmt->execute([(int)$_GET['delete']]);
        $message = 'Апартамент удалён';
    } catch (Exception $e) {
        $error = 'Ошибка удаления: ' . $e->getMessage();
    }
}

// Toggle active
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    try {
        $stmt = getDB()->prepare('UPDATE rooms SET is_active = NOT is_active WHERE id = ?');
        $stmt->execute([(int)$_GET['toggle']]);
        $message = 'Статус изменён';
    } catch (Exception $e) {
        $error = 'Ошибка: ' . $e->getMessage();
    }
}

$rooms = [];
$dbOk = false;
try {
    $rooms = getDB()->query('SELECT * FROM rooms ORDER BY sort_order, id')->fetchAll();
    $dbOk = true;
} catch (Exception $e) {
    $error = 'Нет связи с БД: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Апартаменты · TOPTIME Desk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f2eb; }
        .sidebar { min-height: 100vh; background: #1a1612; color: #fff; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 0.6rem 1rem; border-radius: 4px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .brand { padding: 1.5rem 1rem; font-weight: 600; letter-spacing: 0.1em; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .content { padding: 2rem; }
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
                <a href="index.php"><i class="bi bi-speedometer2 me-2"></i><?=e(adminT('dashboard'))?></a>
                <a href="rooms.php" class="active"><i class="bi bi-house me-2"></i><?=e(adminT('apartments'))?></a>
                <a href="posts.php"><i class="bi bi-journal-text me-2"></i><?=e(adminT('guide'))?></a>
                <a href="blocks.php"><i class="bi bi-layout-text-window me-2"></i>Блоки страниц</a>
                <a href="settings.php"><i class="bi bi-gear me-2"></i><?=e(adminT('settings'))?></a>
                <a href="version.php"><i class="bi bi-clock-history me-2"></i><?=e(adminT('version'))?></a>
                <hr class="border-secondary">
                <a href="<?= url() ?>" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i><?=e(adminT('site'))?></a>
                <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i><?=e(adminT('logout'))?></a>
            </nav>
        </div>
        <div class="col-md-9 col-lg-10 content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">Апартаменты</h1>
                    <div class="small text-muted">
                        БД: 
                        <span class="status-dot <?= $dbOk ? 'status-ok' : 'status-fail' ?>"></span>
                        <?= $dbOk ? 'подключена' : 'нет связи' ?>
                    </div>
                </div>
                <a href="room-edit.php" class="btn btn-dark">
                    <i class="bi bi-plus-lg me-1"></i> Добавить
                </a>
            </div>

            <?php if ($message): ?><div class="alert alert-success"><?= e($message) ?></div><?php endif; ?>
            <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

            <?php if ($dbOk): ?>
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Название</th>
                                <th>Площадь</th>
                                <th>Гостей</th>
                                <th>Цена от</th>
                                <th>Статус</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rooms)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-4">Нет апартаментов. Добавьте первый.</td></tr>
                            <?php else: ?>
                            <?php foreach ($rooms as $r): ?>
                            <tr>
                                <td><?= (int)$r['id'] ?></td>
                                <td>
                                    <strong><?= e($r['name_ru']) ?></strong>
                                    <div class="small text-muted"><?= e($r['slug']) ?></div>
                                </td>
                                <td><?= (int)$r['area'] ?> м²</td>
                                <td><?= (int)$r['max_guests'] ?></td>
                                <td>€<?= number_format((float)$r['price_from'], 0) ?></td>
                                <td>
                                    <?php if ($r['is_active']): ?>
                                    <span class="badge bg-success">Активен</span>
                                    <?php else: ?>
                                    <span class="badge bg-secondary">Скрыт</span>
                                    <?php endif; ?>
                                    <?php if ($r['is_featured']): ?>
                                    <span class="badge bg-warning text-dark">Избранный</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="room-edit.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-dark" title="Редактировать">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="?toggle=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Вкл/Выкл">
                                        <i class="bi bi-eye<?= $r['is_active'] ? '-slash' : '' ?>"></i>
                                    </a>
                                    <a href="?delete=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-danger" 
                                       onclick="return confirm('Удалить апартамент?')" title="Удалить">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
