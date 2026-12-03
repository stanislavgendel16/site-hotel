<?php
/** Admin UI language helper (independent from public website language). */
function adminLang(): string {
    $allowed = ['ru','en','de'];
    if (isset($_GET['admin_lang']) && in_array($_GET['admin_lang'], $allowed, true)) {
        $_SESSION['admin_lang'] = $_GET['admin_lang'];
    }
    $lang = $_SESSION['admin_lang'] ?? 'ru';
    return in_array($lang, $allowed, true) ? $lang : 'ru';
}
function adminT(string $key): string {
    static $dict = [
        'dashboard'=>['ru'=>'Дашборд','en'=>'Dashboard','de'=>'Dashboard'],
        'apartments'=>['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments'],
        'guide'=>['ru'=>'Путеводитель','en'=>'Guide','de'=>'Reiseführer'],
        'media'=>['ru'=>'Медиа','en'=>'Media','de'=>'Medien'],
        'pages'=>['ru'=>'Страницы','en'=>'Pages','de'=>'Seiten'],
        'menu'=>['ru'=>'Меню сайта','en'=>'Site menu','de'=>'Website-Menü'],
        'favicon'=>['ru'=>'Иконка сайта','en'=>'Site icon','de'=>'Website-Symbol'],
        'settings'=>['ru'=>'Настройки','en'=>'Settings','de'=>'Einstellungen'],
        'version'=>['ru'=>'Версия и обновления','en'=>'Version & updates','de'=>'Version & Updates'],
        'site'=>['ru'=>'Сайт','en'=>'Website','de'=>'Website'],
        'logout'=>['ru'=>'Выход','en'=>'Log out','de'=>'Abmelden'],
        'page_title'=>['ru'=>'Страницы сайта','en'=>'Website pages','de'=>'Website-Seiten'],
        'page_intro'=>['ru'=>'Собирайте страницы из готовых визуальных блоков','en'=>'Build pages from ready-made visual blocks','de'=>'Seiten aus fertigen visuellen Blöcken erstellen'],
        'new_page'=>['ru'=>'Новая страница','en'=>'New page','de'=>'Neue Seite'],
        'existing_pages'=>['ru'=>'Существующие страницы','en'=>'Existing pages','de'=>'Vorhandene Seiten'],
        'edit'=>['ru'=>'Изменить','en'=>'Edit','de'=>'Bearbeiten'],
        'published'=>['ru'=>'Опубликована','en'=>'Published','de'=>'Veröffentlicht'],
        'draft'=>['ru'=>'Черновик','en'=>'Draft','de'=>'Entwurf'],
        'legacy'=>['ru'=>'Архивный формат','en'=>'Legacy format','de'=>'Altes Format'],
        'page_blocks'=>['ru'=>'Блоки страницы','en'=>'Page blocks','de'=>'Seitenblöcke'],
        'preview'=>['ru'=>'Предпросмотр','en'=>'Preview','de'=>'Vorschau'],
        'save'=>['ru'=>'Сохранить','en'=>'Save','de'=>'Speichern'],
        'menu_title'=>['ru'=>'Навигация сайта','en'=>'Website navigation','de'=>'Website-Navigation'],
        'menu_intro'=>['ru'=>'Настройте подписи на русском, английском и немецком, ссылки и видимость.','en'=>'Edit labels in Russian, English and German, links and visibility.','de'=>'Beschriftungen auf Russisch, Englisch und Deutsch, Links und Sichtbarkeit bearbeiten.'],
        'add_item'=>['ru'=>'Добавить пункт','en'=>'Add item','de'=>'Eintrag hinzufügen'],
        'save_menu'=>['ru'=>'Сохранить меню','en'=>'Save menu','de'=>'Menü speichern'],
        'favicon_title'=>['ru'=>'Иконка сайта (favicon)','en'=>'Website icon (favicon)','de'=>'Website-Symbol (Favicon)'],
        'favicon_help'=>['ru'=>'Загрузите PNG или ICO. Рекомендуемый размер PNG — 512 × 512 пикселей.','en'=>'Upload PNG or ICO. Recommended PNG size: 512 × 512 pixels.','de'=>'PNG oder ICO hochladen. Empfohlene PNG-Größe: 512 × 512 Pixel.'],
        'upload'=>['ru'=>'Загрузить и применить','en'=>'Upload and apply','de'=>'Hochladen und anwenden'],
        'settings_title'=>['ru'=>'Настройки сайта','en'=>'Website settings','de'=>'Website-Einstellungen'],
        'save_settings'=>['ru'=>'Сохранить настройки','en'=>'Save settings','de'=>'Einstellungen speichern'],
    ];
    $lang = adminLang();
    return $dict[$key][$lang] ?? $dict[$key]['ru'] ?? $key;
}
function adminLangSwitcher(): string {
    $params = $_GET;
    $html = '<div class="admin-language" aria-label="Admin language" style="display:flex;gap:6px;justify-content:flex-end;margin:0 0 16px">';
    foreach (['ru'=>'RU','en'=>'EN','de'=>'DE'] as $code=>$label) {
        $params['admin_lang'] = $code;
        $href = basename($_SERVER['PHP_SELF']) . '?' . http_build_query($params);
        $active = adminLang() === $code ? ' active' : '';
        $html .= '<a class="admin-language-link'.$active.'" style="padding:5px 9px;border:1px solid #d8d1c5;border-radius:5px;text-decoration:none;color:#332d24;background:'.($active ? '#e7dfd1' : '#fff').'" href="'.htmlspecialchars($href, ENT_QUOTES, 'UTF-8').'">'.$label.'</a>';
    }
    return $html . '</div>';
}

function adminLimit(string $value, int $limit): string {
    if (function_exists('mb_substr')) return mb_substr($value, 0, $limit, 'UTF-8');
    if (preg_match_all('/./us', $value, $matches)) return implode('', array_slice($matches[0], 0, $limit));
    return substr($value, 0, $limit);
}
