<?php
require_once dirname(__DIR__) . '/includes/config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = (string)($_POST['current'] ?? '');
    $new = (string)($_POST['new'] ?? '');
    $confirm = (string)($_POST['confirm'] ?? '');
    $username = (string)($_SESSION['admin_user'] ?? 'admin');

    if ($new === '' || mb_strlen($new) < 8) {
        $error = 'Новый пароль должен быть не короче 8 символов';
    } elseif ($new !== $confirm) {
        $error = 'Новый пароль и подтверждение не совпадают';
    } else {
        try {
            $stmt = getDB()->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            if (!$user || !password_verify($current, (string)$user['password'])) {
                $error = 'Текущий пароль неверный';
            } else {
                $upd = getDB()->prepare('UPDATE users SET password = ? WHERE username = ?');
                $upd->execute([password_hash($new, PASSWORD_DEFAULT), $username]);
                $message = 'Пароль изменён. При следующем входе используйте новый пароль.';
            }
        } catch (Exception $e) {
            $error = 'Нет связи с БД: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../assets/img/favicon-admin.svg">
    <title>Смена пароля · TOPTIME Desk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f2eb; }
        .sidebar { min-height: 100vh; background: #1a1612; color: #fff; }
        .sidebar a { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 0.6rem 1rem; border-radius: 4px; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .brand { padding: 1.5rem 1rem; font-weight: 600; letter-spacing: 0.1em; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .content { padding: 2rem; }
        .form-card { max-width: 520px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <?php require __DIR__ . '/_sidebar.php'; ?>
        <div class="col-md-9 col-lg-10 content">
            <h1 class="h3 mb-1">Смена пароля</h1>
            <p class="text-muted mb-4">Пользователь: <strong><?= e((string)($_SESSION['admin_user'] ?? 'admin')) ?></strong></p>
            <?php if ($message): ?>
            <div class="alert alert-success form-card"><?= e($message) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
            <div class="alert alert-danger form-card"><?= e($error) ?></div>
            <?php endif; ?>
            <form method="post" class="card card-body form-card">
                <div class="mb-3">
                    <label class="form-label">Текущий пароль</label>
                    <input type="password" name="current" class="form-control" required autocomplete="current-password">
                </div>
                <div class="mb-3">
                    <label class="form-label">Новый пароль (минимум 8 символов)</label>
                    <input type="password" name="new" class="form-control" required minlength="8" autocomplete="new-password">
                </div>
                <div class="mb-3">
                    <label class="form-label">Подтверждение нового пароля</label>
                    <input type="password" name="confirm" class="form-control" required minlength="8" autocomplete="new-password">
                </div>
                <div>
                    <button type="submit" class="btn btn-dark"><i class="bi bi-key me-1"></i> Сменить пароль</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
