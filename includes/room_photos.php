<?php
/**
 * Bundled room photos: assets/img/rooms/<slug>/01.jpg, 02.jpg, ...
 * Used automatically when a room has no uploaded main_image/gallery in DB.
 * Uploads in admin always win over bundled photos.
 */

function roomPhotoSlug(array $room): string {
    $slug = strtolower((string)($room['slug'] ?? ''));
    $slug = (string)preg_replace('/[^a-z0-9-]+/', '-', $slug);
    return trim($slug, '-');
}

/** @return string[] repo-relative paths, cover first (01.jpg). */
function roomBundledPhotos(array $room): array {
    $slug = roomPhotoSlug($room);
    if ($slug === '') return [];
    $dir = dirname(__DIR__) . '/assets/img/rooms/' . $slug;
    if (!is_dir($dir)) return [];
    $files = glob($dir . '/*.{jpg,jpeg,png,webp}', GLOB_BRACE);
    if (!$files) return [];
    usort($files, fn($a, $b) => strnatcasecmp(basename((string)$a), basename((string)$b)));
    return array_map(fn($f) => 'assets/img/rooms/' . $slug . '/' . basename((string)$f), $files);
}

/** Render-ready cover URL: uploaded main_image first, bundled 01.jpg next. */
function roomMainImageUrl(array $room): string {
    if (!empty($room['main_image'])) return mediaUrl($room['main_image']);
    $bundled = roomBundledPhotos($room);
    return $bundled ? url($bundled[0]) : '';
}

/** Render-ready gallery URLs: uploaded gallery first, bundled photos next. */
function roomGalleryUrls(array $room): array {
    $gallery = getGallery((string)($room['gallery'] ?? ''));
    if ($gallery) return array_map('mediaUrl', $gallery);
    return array_map('url', roomBundledPhotos($room));
}
