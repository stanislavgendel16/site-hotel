<?php
/** Safe renderer for admin-created page layouts. */
function renderPageLayout($raw) {
    $layout = json_decode((string)$raw, true);
    if (!is_array($layout) || !isset($layout['blocks']) || !is_array($layout['blocks'])) {
        echo '<div class="container py-5">' . $raw . '</div>';
        return;
    }
    foreach ($layout['blocks'] as $block) {
        if (!is_array($block)) continue;
        $type = $block['type'] ?? 'text';
        $title = e($block['title'] ?? '');
        $text = nl2br(e($block['text'] ?? ''));
        $image = $block['image'] ?? '';
        if ($image && (strpos($image, 'assets/uploads/') !== 0 || strpos($image, '..') !== false)) $image = '';
        $button = e($block['button'] ?? '');
        $url = $block['url'] ?? '';
        if ($url && !preg_match('~^(https?://|/|#|mailto:)~i', $url)) $url = '';
        echo '<section class="container py-5 page-builder-block">';
        if ($type === 'hero') echo '<div class="p-4 p-md-5 rounded-3 bg-light">';
        if ($image) echo '<img class="img-fluid rounded mb-4" style="max-height:520px;width:100%;object-fit:cover" src="' . e(url($image)) . '" alt="' . $title . '">';
        if ($title) echo '<h1 class="' . ($type === 'hero' ? 'display-5' : 'h2') . ' mb-3">' . $title . '</h1>';
        if ($text) echo '<div class="lead">' . $text . '</div>';
        if ($button && $url) echo '<a class="btn btn-dark mt-3" href="' . e($url) . '">' . $button . '</a>';
        if ($type === 'hero') echo '</div>';
        echo '</section>';
    }
}
