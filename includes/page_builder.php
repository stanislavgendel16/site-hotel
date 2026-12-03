<?php
/** Render only whitelisted block types created by the visual page editor. */
function renderPageLayout($raw) {
    $layout = json_decode((string)$raw, true);
    if (!is_array($layout) || !isset($layout['blocks']) || !is_array($layout['blocks'])) {
        // Legacy page content is trusted admin-authored HTML from the old CMS.
        echo '<div class="container py-5">' . (string)$raw . '</div>';
        return;
    }
    foreach ($layout['blocks'] as $block) {
        if (!is_array($block)) continue;
        $type = $block['type'] ?? 'text';
        $title = e($block['title'] ?? '');
        $text = nl2br(e($block['text'] ?? ''));
        $image = $block['image'] ?? '';
        if ($image && (!preg_match('~^assets/uploads/[A-Za-z0-9._/-]+$~', $image) || preg_match('~(?:^|/)\.\.(?:/|$)~', $image))) $image = '';
        $alt = e($block['alt'] ?? $block['title'] ?? '');
        $button = e($block['button'] ?? '');
        $url = $block['url'] ?? '';
        if ($url && (!preg_match('~^(https?://|/(?!/)|#|mailto:)~i', $url) || preg_match('~^//~', $url))) $url = '';
        $background = in_array($block['background'] ?? 'light', ['light','sand','dark','white'], true) ? $block['background'] : 'light';
        $width = in_array($block['width'] ?? 'container', ['narrow','container','wide'], true) ? $block['width'] : 'container';
        $align = in_array($block['align'] ?? 'left', ['left','center','right'], true) ? $block['align'] : 'left';
        $sectionClass = 'page-builder-block py-5 builder-bg-' . $background . ' builder-width-' . $width . ' builder-align-' . $align;
        if ($type === 'rooms') {
            echo '<section class="' . e($sectionClass) . '"><div class="container"><h2 class="section-title mb-4">' . ($title ?: 'Apartments') . '</h2><div class="row g-4">';
            try {
                $rooms = getDB()->query('SELECT slug,name_ru,name_en,name_de,short_desc_ru,short_desc_en,area,bedrooms,max_guests,price_from FROM rooms WHERE is_active=1 ORDER BY is_featured DESC,sort_order LIMIT 6')->fetchAll();
                foreach ($rooms as $room) {
                    $lang = currentLang();
                    $nameField = 'name_' . $lang;
                    $name = e($room[$nameField] ?? $room['name_ru']);
                    $description = e($room['short_desc_' . $lang] ?? $room['short_desc_ru'] ?? '');
                    echo '<div class="col-md-4"><a class="text-decoration-none text-dark" href="' . e(url('apartment.php?slug=' . rawurlencode($room['slug']))) . '"><div class="card h-100 border-0 shadow-sm"><div class="card-body"><h3 class="h5">' . $name . '</h3><p class="text-muted small">' . $description . '</p><div class="small">' . (int)$room['area'] . ' m² · ' . (int)$room['bedrooms'] . ' ' . e(t(['ru'=>'спальни','en'=>'bedrooms','de'=>'Schlafzimmer'])) . ' · ' . e(t(['ru'=>'до','en'=>'up to','de'=>'bis zu'])) . ' ' . (int)$room['max_guests'] . ' ' . e(t(['ru'=>'гостей','en'=>'guests','de'=>'Gäste'])) . '</div><strong class="d-block mt-3">' . e(t(['ru'=>'от','en'=>'from','de'=>'ab'])) . ' €' . number_format((float)$room['price_from'], 0) . ' / ' . e(t(['ru'=>'ночь','en'=>'night','de'=>'Nacht'])) . '</strong></div></div></a></div>';
                }
            } catch (Exception $e) { echo '<p class="text-muted">Apartments are temporarily unavailable.</p>'; }
            echo '</div></div></section>';
            continue;
        }
        if ($type === 'booking') {
            echo '<section class="' . e($sectionClass) . '"><div class="container"><div class="booking-mini booking-panel"><h2 class="h3 mb-3">' . ($title ?: 'Book your stay') . '</h2><form action="' . e(url('booking.php')) . '" method="get" class="booking-form"><div class="booking-field"><label>' . e(t(['ru'=>'Заезд','en'=>'Check-in','de'=>'Anreise'])) . '</label><input type="date" name="inn" required></div><div class="booking-field"><label>' . e(t(['ru'=>'Выезд','en'=>'Check-out','de'=>'Abreise'])) . '</label><input type="date" name="out" required></div><div class="booking-field"><label>' . e(t(['ru'=>'Гости','en'=>'Guests','de'=>'Gäste'])) . '</label><select name="guests">';
            for ($i=1;$i<=6;$i++) echo '<option value="' . $i . '"' . ($i===2?' selected':'') . '>' . $i . '</option>';
            echo '</select></div><button class="booking-submit" type="submit">' . e(t(['ru'=>'Найти','en'=>'Search availability','de'=>'Verfügbarkeit suchen'])) . ' <i class="bi bi-arrow-right"></i></button></form></div></div></section>';
            continue;
        }
        echo '<section class="' . e($sectionClass) . '"><div class="container">';
        if ($type === 'hero') echo '<div class="p-4 p-md-5 rounded-3 builder-hero-inner">';
        if ($image) echo '<img class="img-fluid rounded mb-4" style="max-height:520px;width:100%;object-fit:cover" src="' . e(url($image)) . '" alt="' . $alt . '">';
        if ($title) echo '<h1 class="' . ($type === 'hero' ? 'display-5' : 'h2') . ' mb-3">' . $title . '</h1>';
        if ($text) echo '<div class="lead">' . $text . '</div>';
        if ($button && $url) echo '<a class="btn btn-dark mt-3" href="' . e($url) . '">' . $button . '</a>';
        if ($type === 'hero') echo '</div>';
        echo '</div></section>';
    }
}
