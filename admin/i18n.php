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
        'new_page_action'=>['ru'=>'Новая страница','en'=>'New page','de'=>'Neue Seite'],
        'create_page'=>['ru'=>'Создание страницы','en'=>'Create page','de'=>'Seite erstellen'],
        'edit_page'=>['ru'=>'Редактирование страницы','en'=>'Edit page','de'=>'Seite bearbeiten'],
        'page_name'=>['ru'=>'Название','en'=>'Name','de'=>'Name'],
        'page_address'=>['ru'=>'Адрес (slug)','en'=>'Page address (slug)','de'=>'Seitenadresse (Slug)'],
        'seo_title'=>['ru'=>'SEO заголовок (необязательно)','en'=>'SEO title (optional)','de'=>'SEO-Titel (optional)'],
        'seo_title_help'=>['ru'=>'Если не заполнен, используется название страницы.','en'=>'If empty, the page name is used.','de'=>'Wenn leer, wird der Seitenname verwendet.'],
        'seo_description'=>['ru'=>'SEO описание','en'=>'SEO description','de'=>'SEO-Beschreibung'],
        'publish_page'=>['ru'=>'Опубликовать страницу','en'=>'Publish page','de'=>'Seite veröffentlichen'],
        'add_block'=>['ru'=>'Добавить','en'=>'Add block','de'=>'Block hinzufügen'],
        'cover'=>['ru'=>'Обложка','en'=>'Hero','de'=>'Titelbereich'],
        'text_block'=>['ru'=>'Текстовый блок','en'=>'Text block','de'=>'Textblock'],
        'image_block'=>['ru'=>'Изображение','en'=>'Image','de'=>'Bild'],
        'cta_block'=>['ru'=>'Блок с кнопкой','en'=>'Call-to-action','de'=>'Call-to-Action'],
        'rooms_block'=>['ru'=>'Карточки апартаментов','en'=>'Apartment cards','de'=>'Apartmentkarten'],
        'booking_block'=>['ru'=>'Форма бронирования','en'=>'Booking form','de'=>'Buchungsformular'],
        'block_title'=>['ru'=>'Заголовок','en'=>'Heading','de'=>'Überschrift'],
        'block_text'=>['ru'=>'Текст','en'=>'Text','de'=>'Text'],
        'block_image'=>['ru'=>'Фото блока','en'=>'Block image','de'=>'Blockbild'],
        'button_url'=>['ru'=>'URL кнопки','en'=>'Button URL','de'=>'Button-URL'],
        'button_text'=>['ru'=>'Текст кнопки','en'=>'Button text','de'=>'Button-Text'],
        'block_background'=>['ru'=>'Фон блока','en'=>'Block background','de'=>'Blockhintergrund'],
        'light'=>['ru'=>'Светлый','en'=>'Light','de'=>'Hell'],
        'sand'=>['ru'=>'Песочный','en'=>'Sand','de'=>'Sand'],
        'dark'=>['ru'=>'Тёмный','en'=>'Dark','de'=>'Dunkel'],
        'white'=>['ru'=>'Белый','en'=>'White','de'=>'Weiß'],
        'block_width'=>['ru'=>'Ширина','en'=>'Width','de'=>'Breite'],
        'narrow'=>['ru'=>'Узкая','en'=>'Narrow','de'=>'Schmal'],
        'normal'=>['ru'=>'Обычная','en'=>'Default','de'=>'Normal'],
        'wide'=>['ru'=>'Широкая','en'=>'Wide','de'=>'Breit'],
        'alignment'=>['ru'=>'Выравнивание','en'=>'Alignment','de'=>'Ausrichtung'],
        'left'=>['ru'=>'Слева','en'=>'Left','de'=>'Links'],
        'center'=>['ru'=>'По центру','en'=>'Center','de'=>'Zentriert'],
        'right'=>['ru'=>'Справа','en'=>'Right','de'=>'Rechts'],
        'remove'=>['ru'=>'Удалить','en'=>'Remove','de'=>'Entfernen'],
        'cancel'=>['ru'=>'Отмена','en'=>'Cancel','de'=>'Abbrechen'],
        'image_alt'=>['ru'=>'Описание изображения (alt)','en'=>'Image description (alt)','de'=>'Bildbeschreibung (Alt-Text)'],
        'uploading'=>['ru'=>'Загрузка…','en'=>'Uploading…','de'=>'Wird hochgeladen…'],
        'uploaded'=>['ru'=>'Изображение загружено','en'=>'Image uploaded','de'=>'Bild hochgeladen'],
        'home_slug_help'=>['ru'=>'Если указать адрес home, опубликованные блоки станут главной страницей сайта.','en'=>'Using the slug home makes the published blocks your website homepage.','de'=>'Mit dem Slug home werden die veröffentlichten Blöcke zur Startseite.'],
        'russian'=>['ru'=>'Русский','en'=>'Russian','de'=>'Russisch'],
        'english'=>['ru'=>'Английский','en'=>'English','de'=>'Englisch'],
        'german'=>['ru'=>'Немецкий','en'=>'German','de'=>'Deutsch'],
        'link'=>['ru'=>'Ссылка','en'=>'Link','de'=>'Link'],
        'show_item'=>['ru'=>'Показывать','en'=>'Visible','de'=>'Anzeigen'],
        'delete'=>['ru'=>'Удалить','en'=>'Delete','de'=>'Löschen'],
        'back_admin'=>['ru'=>'В админку','en'=>'Back to admin','de'=>'Zurück zum Admin'],
        'current_icon'=>['ru'=>'Текущая иконка:','en'=>'Current icon:','de'=>'Aktuelles Symbol:'],
        'favicon_updated'=>['ru'=>'Иконка сайта обновлена.','en'=>'Website icon updated.','de'=>'Website-Symbol aktualisiert.'],
        'choose_file'=>['ru'=>'Выберите файл для загрузки.','en'=>'Choose a file to upload.','de'=>'Datei zum Hochladen auswählen.'],
        'invalid_icon'=>['ru'=>'Разрешены только корректные PNG или ICO размером до 2 МБ.','en'=>'Only valid PNG or ICO files up to 2 MB are allowed.','de'=>'Nur gültige PNG- oder ICO-Dateien bis 2 MB sind zulässig.'],
        'form_expired'=>['ru'=>'Форма устарела. Обновите страницу.','en'=>'The form expired. Reload the page.','de'=>'Das Formular ist abgelaufen. Bitte laden Sie die Seite neu.'],
        'upload_dir_error'=>['ru'=>'Не удалось создать папку загрузок.','en'=>'Could not create the uploads directory.','de'=>'Upload-Verzeichnis konnte nicht erstellt werden.'],
        'upload_failed'=>['ru'=>'Не удалось сохранить файл.','en'=>'Could not save the file.','de'=>'Datei konnte nicht gespeichert werden.'],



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
