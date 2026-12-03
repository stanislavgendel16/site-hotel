<?php
/**
 * Media helpers for TOPTIME
 */

function ensureUploadsDir(): string {
    $dir = UPLOADS_PATH;
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    // protect from direct PHP execution
    $ht = $dir . '/.htaccess';
    if (!file_exists($ht)) {
        file_put_contents($ht, "php_flag engine off\nOptions -Indexes\n");
    }
    return $dir;
}

function mediaUrl(?string $filename): string {
    if (!$filename) return '';
    if (str_starts_with($filename, 'http')) return $filename;
    return UPLOADS_URL . '/' . ltrim($filename, '/');
}

function mediaPath(?string $filename): string {
    if (!$filename) return '';
    return UPLOADS_PATH . '/' . ltrim($filename, '/');
}

/**
 * Upload image from $_FILES[$field]
 * Returns relative filename or null
 */
function uploadImage(string $field, string $prefix = 'img'): ?string {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $file = $_FILES[$field];
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, $allowed, true)) {
        return null;
    }
    if ($file['size'] > 8 * 1024 * 1024) { // 8 MB
        return null;
    }
    $ext = match ($mime) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        default => 'jpg',
    };
    ensureUploadsDir();
    $name = $prefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = UPLOADS_PATH . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return null;
    }
    // optional resize for very large images
    resizeImageIfNeeded($dest, 1920);
    return $name;
}

function resizeImageIfNeeded(string $path, int $maxW = 1920): void {
    $info = @getimagesize($path);
    if (!$info || $info[0] <= $maxW) return;
    $mime = $info['mime'];
    $src = match ($mime) {
        'image/jpeg' => @imagecreatefromjpeg($path),
        'image/png' => @imagecreatefrompng($path),
        'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
        default => null,
    };
    if (!$src) return;
    $w = $info[0];
    $h = $info[1];
    $nw = $maxW;
    $nh = (int)round($h * ($maxW / $w));
    $dst = imagecreatetruecolor($nw, $nh);
    if ($mime === 'image/png') {
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
    }
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    match ($mime) {
        'image/jpeg' => imagejpeg($dst, $path, 85),
        'image/png' => imagepng($dst, $path, 7),
        'image/webp' => function_exists('imagewebp') ? imagewebp($dst, $path, 85) : null,
        default => null,
    };
    imagedestroy($src);
    imagedestroy($dst);
}

function saveMediaRecord(string $filename, string $originalName = '', ?string $entityType = null, ?int $entityId = null): int {
    $pdo = getDB();
    $path = mediaPath($filename);
    $size = file_exists($path) ? filesize($path) : 0;
    $mime = file_exists($path) ? (mime_content_type($path) ?: '') : '';
    $stmt = $pdo->prepare('INSERT INTO media (filename, original_name, mime_type, size, entity_type, entity_id) VALUES (?,?,?,?,?,?)');
    try {
        $stmt->execute([$filename, $originalName, $mime, $size, $entityType, $entityId]);
    } catch (Exception $e) {
        // fallback without entity columns
        $stmt = $pdo->prepare('INSERT INTO media (filename, original_name, mime_type, size) VALUES (?,?,?,?)');
        $stmt->execute([$filename, $originalName, $mime, $size]);
    }
    return (int)$pdo->lastInsertId();
}

function getGallery(string $jsonOrNull): array {
    if (empty($jsonOrNull)) return [];
    $arr = is_array($jsonOrNull) ? $jsonOrNull : json_decode($jsonOrNull, true);
    return is_array($arr) ? array_values(array_filter($arr)) : [];
}

function parseGalleryFromPost(string $field = 'gallery_json'): array {
    $raw = $_POST[$field] ?? '[]';
    $arr = json_decode($raw, true);
    return is_array($arr) ? array_values(array_filter($arr)) : [];
}

/** Get block content */
function getBlock(string $page, string $key, string $field = 'content_ru', $default = '') {
    static $cache = [];
    $ck = $page . ':' . $key;
    if (!isset($cache[$ck])) {
        try {
            $stmt = getDB()->prepare('SELECT * FROM blocks WHERE page = ? AND block_key = ? LIMIT 1');
            $stmt->execute([$page, $key]);
            $cache[$ck] = $stmt->fetch() ?: null;
        } catch (Exception $e) {
            $cache[$ck] = null;
        }
    }
    $row = $cache[$ck];
    if (!$row) return $default;
    if ($field === '*') return $row;
    return $row[$field] ?? $default;
}

function isBlockVisible(string $page, string $key): bool {
    $row = getBlock($page, $key, '*');
    if (!$row) return true; // default visible if not in DB
    return !empty($row['is_visible']);
}
