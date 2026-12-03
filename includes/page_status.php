<?php
/**
 * Publication state for built-in public pages.
 * Missing settings mean the page remains published for backwards compatibility.
 */
function pageIsPublished(string $slug): bool {
    return getSetting('page_published_' . $slug, '1') === '1';
}

function requirePublishedPage(string $slug): void {
    if (pageIsPublished($slug)) return;
    http_response_code(404);
    $notFound = BASE_PATH . '/404.php';
    if (is_file($notFound)) require $notFound;
    else echo '404 — Page not found';
    exit;
}
