<?php
require_once dirname(__DIR__) . '/includes/config.php';
header('Content-Type: application/json; charset=utf-8');

function inlineJsonError(string $message, int $status = 400): void {
    http_response_code($status);
    echo json_encode(['success' => false, 'error' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($_SESSION['admin_logged_in'])) inlineJsonError('Требуется авторизация.', 403);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') inlineJsonError('Недопустимый метод.', 405);
if (empty($_SESSION['admin_csrf']) || !hash_equals($_SESSION['admin_csrf'], (string)($_POST['csrf_token'] ?? ''))) {
    inlineJsonError('Сессия формы истекла. Обновите страницу.', 403);
}

$pageKey = (string)($_POST['page_key'] ?? '');
$elementKey = (string)($_POST['element_key'] ?? '');
$type = (string)($_POST['type'] ?? '');
if (!preg_match('/^[a-zA-Z0-9_-]{1,100}$/', $pageKey)) inlineJsonError('Некорректная страница.');
if (!preg_match('/^[a-z0-9:>_()\-]+$/i', $elementKey) || strlen($elementKey) > 500) inlineJsonError('Некорректный элемент.');
if (!in_array($type, ['text', 'image'], true)) inlineJsonError('Неизвестный тип данных.');

$settingKey = 'inline_content_' . $pageKey;
$raw = (string)getSetting($settingKey, '{}');
$overrides = json_decode($raw, true);
if (!is_array($overrides)) $overrides = [];

if ($type === 'text') {
    $value = trim((string)($_POST['value'] ?? ''));
    if (strlen($value) > 30000) inlineJsonError('Текст слишком длинный.');
    $overrides[$elementKey] = ['type' => 'text', 'value' => $value];
    $url = null;
} else {
    if (empty($_FILES['image']['tmp_name']) || !is_uploaded_file($_FILES['image']['tmp_name'])) inlineJsonError('Выберите изображение.');
    $tmp = $_FILES['image']['tmp_name'];
    $size = (int)($_FILES['image']['size'] ?? 0);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    if (!isset($extensions[$mime]) || $size < 1 || $size > 8388608 || @getimagesize($tmp) === false) {
        inlineJsonError('Разрешены JPG, PNG, WebP или GIF размером до 8 МБ.');
    }
    if (!is_dir(UPLOADS_PATH) && !mkdir(UPLOADS_PATH, 0755, true) && !is_dir(UPLOADS_PATH)) inlineJsonError('Не удалось создать папку загрузок.', 500);
    $filename = 'inline-' . bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
    if (!move_uploaded_file($tmp, UPLOADS_PATH . '/' . $filename)) inlineJsonError('Не удалось сохранить изображение.', 500);
    $relative = 'assets/uploads/' . $filename;
    $overrides[$elementKey] = ['type' => 'image', 'value' => url($relative)];
    $url = url($relative);
}

$stmt = getDB()->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
$stmt->execute([$settingKey, json_encode($overrides, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)]);
echo json_encode(['success' => true, 'url' => $url], JSON_UNESCAPED_UNICODE);
