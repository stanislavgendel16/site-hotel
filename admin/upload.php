<?php
/**
 * AJAX upload endpoint
 * POST multipart: file field "file"
 * Returns JSON: {ok:true, filename, url} or {ok:false, error}
 */
require_once dirname(__DIR__) . '/includes/config.php';

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['admin_logged_in'])) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$prefix = preg_replace('/[^a-z0-9_]/', '', $_POST['prefix'] ?? 'img');
if ($prefix === 'page' && (empty($_SESSION['csrf_pages']) || !hash_equals($_SESSION['csrf_pages'], $_POST['csrf'] ?? ''))) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Недействительный токен безопасности']);
    exit;
}
if ($prefix === '') $prefix = 'img';

// accept field name "file" or "image"
$field = isset($_FILES['file']) ? 'file' : (isset($_FILES['image']) ? 'image' : null);
if (!$field) {
    echo json_encode(['ok' => false, 'error' => 'Файл не передан']);
    exit;
}

if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['ok' => false, 'error' => 'Ошибка загрузки: код ' . $_FILES[$field]['error']]);
    exit;
}

$filename = uploadImage($field, $prefix);
if (!$filename) {
    echo json_encode(['ok' => false, 'error' => 'Недопустимый файл (JPG/PNG/WebP/GIF, до 8 МБ)']);
    exit;
}

try {
    saveMediaRecord($filename, $_FILES[$field]['name'] ?? '', $_POST['entity_type'] ?? null, isset($_POST['entity_id']) ? (int)$_POST['entity_id'] : null);
} catch (Exception $e) {
    // non-fatal
}

echo json_encode([
    'ok' => true,
    'filename' => $filename,
    'url' => mediaUrl($filename),
]);
