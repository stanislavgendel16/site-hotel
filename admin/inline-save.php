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
if (!in_array($type, ['text', 'image', 'section_style', 'section_order', 'link', 'delete'], true)) inlineJsonError('Неизвестный тип данных.');

$uploadedPath = null;
$url = null;
if ($type === 'text') {
    $value = trim((string)($_POST['value'] ?? ''));
    if (strlen($value) > 30000) inlineJsonError('Текст слишком длинный.');
    $override = ['type' => 'text', 'value' => $value];
} elseif ($type === 'link') {
    $link = json_decode((string)($_POST['value'] ?? ''), true);
    if (!is_array($link)) inlineJsonError('Некорректные данные ссылки.');
    $text = trim((string)($link['text'] ?? ''));
    $href = trim((string)($link['href'] ?? ''));
    if ($text === '' || strlen($text) > 500 || $href === '' || strlen($href) > 2048) inlineJsonError('Укажите текст и адрес ссылки.');
    // Reject whitespace/control characters before checking schemes: browsers may
    // normalize embedded tabs/newlines in dangerous URLs such as java\\nscript:.
    if (preg_match('/[\\x00-\\x20\\x7f]/', $href)) inlineJsonError('Адрес ссылки не должен содержать пробелы или управляющие символы.');
    // Allow ordinary web, in-page, relative, email and telephone links; reject executable schemes.
    if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $href) && !preg_match('/^(https?:|mailto:|tel:)/i', $href)) {
        inlineJsonError('Этот тип адреса ссылки запрещён.');
    }
    if (strpos($href, '//') === 0) inlineJsonError('Укажите полный адрес сайта с https://.');
    if (preg_match('/^https?:\\/\\//i', $href) && !filter_var($href, FILTER_VALIDATE_URL)) inlineJsonError('Некорректный адрес ссылки.');
    $override = ['type' => 'link', 'value' => ['text' => $text, 'href' => $href]];
} elseif ($type === 'section_style') {
    $style = json_decode((string)($_POST['value'] ?? ''), true);
    if (!is_array($style)) inlineJsonError('Некорректные настройки блока.');
    $background = (string)($style['background'] ?? 'default');
    $alignment = (string)($style['alignment'] ?? 'left');
    $width = (string)($style['width'] ?? 'normal');
    $padding = (string)($style['padding'] ?? 'normal');
    if (!in_array($background, ['default', 'light', 'sand', 'dark'], true)
        || !in_array($alignment, ['left', 'center', 'right'], true)
        || !in_array($width, ['normal', 'narrow', 'wide'], true)
        || !in_array($padding, ['compact', 'normal', 'spacious'], true)) {
        inlineJsonError('Недопустимые параметры оформления блока.');
    }
    $override = ['type' => 'section_style', 'value' => [
        'background' => $background,
        'alignment' => $alignment,
        'width' => $width,
        'padding' => $padding
    ]];
} elseif ($type === 'section_order') {
    $order = json_decode((string)($_POST['value'] ?? ''), true);
    if (!is_array($order) || count($order) > 50) inlineJsonError('Некорректный порядок блоков.');
    $cleanOrder = [];
    foreach ($order as $key) {
        if (!is_string($key) || !preg_match('/^section-style-[1-9][0-9]{0,2}$/', $key)) inlineJsonError('Некорректный идентификатор блока.');
        if (!in_array($key, $cleanOrder, true)) $cleanOrder[] = $key;
    }
    $override = ['type' => 'section_order', 'value' => $cleanOrder];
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
    $uploadedPath = UPLOADS_PATH . '/' . $filename;
    if (!move_uploaded_file($tmp, $uploadedPath)) inlineJsonError('Не удалось сохранить изображение.', 500);
    $relative = 'assets/uploads/' . $filename;
    $url = url($relative);
    $override = ['type' => 'image', 'value' => $url];
}

$pdo = getDB();
$settingKey = 'inline_content_' . $pageKey;
try {
    // Lock the setting row while merging one element so near-simultaneous edits
    // to two different elements cannot overwrite each other's JSON changes.
    $pdo->beginTransaction();
    $select = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ? FOR UPDATE');
    $select->execute([$settingKey]);
    $raw = $select->fetchColumn();
    $overrides = is_string($raw) ? json_decode($raw, true) : [];
    if (!is_array($overrides)) $overrides = [];
    if ($type === 'delete') {
        unset($overrides[$elementKey]);
    } else {
        $overrides[$elementKey] = $override;
    }

    $save = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    $save->execute([$settingKey, json_encode($overrides, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)]);
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    if ($uploadedPath && is_file($uploadedPath)) @unlink($uploadedPath);
    error_log('Inline editor save failed: ' . $e->getMessage());
    inlineJsonError('Не удалось сохранить изменения. Попробуйте ещё раз.', 500);
}

echo json_encode(['success' => true, 'url' => $url], JSON_UNESCAPED_UNICODE);
