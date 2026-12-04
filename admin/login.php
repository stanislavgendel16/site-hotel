<?php
require_once dirname(__DIR__) . '/includes/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    try {
        $stmt = getDB()->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_user'] = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            // Fallback for demo without DB
            if (DEBUG && $username === 'admin' && $password === 'password') { // только разработка
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_user'] = 'admin';
                header('Location: index.php');
                exit;
            }
            $error = 'Неверный логин или пароль';
        }
    } catch (Exception $e) {
        // Demo mode without DB
        if (DEBUG && $username === 'admin' && $password === 'password') { // только разработка
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_user'] = 'admin';
            header('Location: index.php');
            exit;
        }
        $error = 'Неверный логин или пароль (или БД не подключена)';
    }
}

if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../assets/img/favicon-admin.svg">
    <title>Вход · TOPTIME Desk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #1a1612; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #f7f3eb; border-radius: 8px; padding: 2.5rem; max-width: 400px; width: 100%; }
        .brand { font-family: Georgia, serif; letter-spacing: 0.15em; font-size: 1.4rem; }
    </style>
</head>
<body>
    <div class="login-card shadow">
        <div class="text-center mb-4">
            <div class="brand mb-1">TOPTIME</div>
            <div class="text-muted small">Админ-панель</div>
        </div>
        
        <?php if ($error): ?>
        <div class="alert alert-danger py-2"><?= e($error) ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Логин</label>
                <input type="text" name="username" class="form-control" required autofocus value="admin">
            </div>
            <div class="mb-4">
                <label class="form-label">Пароль</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-dark w-100">Войти</button>
        </form>
        
        <p class="text-muted small text-center mt-4 mb-0">
            По умолчанию: admin / password
        </p>
    </div>
</body>
</html>
