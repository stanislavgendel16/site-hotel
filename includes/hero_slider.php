<?php
/**
 * Hero slider helpers (v2.1).
 * Slides are stored in settings table under key 'hero_slides' as JSON:
 * [ {"image": "assets/uploads/hero_....jpg", "alt": "..."}, ... ]
 */

/**
 * Bundled photos shown on the homepage hero until the admin uploads
 * custom slides in Admin → Slider. Files are filtered by existence,
 * so the list is safe to extend (e.g. with generated art).
 */
function defaultHeroSlides(): array {
    $defaults = [
        ['image' => 'assets/img/hero/hero-village-dusk.jpg', 'alt' => 'Alpine village at dusk, Tyrol'],
        ['image' => 'assets/img/hero/hero-bedroom-alps.jpg', 'alt' => 'Bedroom with a view of the Alps'],
        ['image' => 'assets/img/hero/hero-house-exterior.jpg', 'alt' => 'TOPTIME house in Reith bei Seefeld'],
    ];
    $out = [];
    foreach ($defaults as $s) {
        if (is_file(BASE_PATH . '/' . $s['image'])) $out[] = $s;
    }
    return $out;
}

/** Custom slides uploaded in admin (may be empty). */
function getHeroDbSlides(): array {
    $raw = (string)getSetting('hero_slides', '[]');
    $slides = json_decode($raw, true);
    if (!is_array($slides)) return [];
    $clean = [];
    foreach ($slides as $s) {
        if (!is_array($s)) continue;
        $img = trim((string)($s['image'] ?? ''));
        if ($img === '') continue;
        // Only local files or http(s) URLs are allowed; block path traversal.
        if (strpos($img, '..') !== false) continue;
        $isUpload = strpos($img, 'assets/uploads/') === 0;
        $isHttp = (bool)preg_match('~^https?://~i', $img);
        $isSafePath = (bool)preg_match('~^[a-zA-Z0-9/_.-]+$~', $img);
        if ($isUpload || $isHttp || $isSafePath) {
            $clean[] = ['image' => $img, 'alt' => trim((string)($s['alt'] ?? ''))];
        }
        if (count($clean) >= 12) break;
    }
    return $clean;
}

/** Effective slides for the frontend: custom ones, or bundled defaults. */
function getHeroSlides(): array {
    $db = getHeroDbSlides();
    return $db ?: defaultHeroSlides();
}

function saveHeroSlides(array $slides): void {
    $clean = [];
    foreach ($slides as $s) {
        if (!is_array($s)) continue;
        $img = trim((string)($s['image'] ?? ''));
        if ($img === '' || strpos($img, '..') !== false) continue;
        if (strlen($img) > 500) continue;
        $alt = trim((string)($s['alt'] ?? ''));
        if (strlen($alt) > 200) $alt = mb_substr($alt, 0, 200);
        $clean[] = ['image' => $img, 'alt' => $alt];
        if (count($clean) >= 12) break;
    }
    $pdo = getDB();
    $stmt = $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    $stmt->execute(['hero_slides', json_encode(array_values($clean), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
}

function heroSlideUrl(string $image): string {
    if (preg_match('~^https?://~i', $image)) return $image;
    return url(ltrim($image, '/'));
}

function heroSliderAutoplay(): bool {
    return getSetting('hero_slider_autoplay', '1') === '1';
}

function heroSliderInterval(): int {
    $v = (int)getSetting('hero_slider_interval', '6');
    if ($v < 3) $v = 3;
    if ($v > 20) $v = 20;
    return $v;
}
