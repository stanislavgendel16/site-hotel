<?php
/**
 * TOPTIME Holiday Apartments - Configuration
 * Для Beget: измените данные подключения к БД
 */

// Локальные переопределения для продакшена (БД, DEBUG).
// Создайте на сервере includes/config.local.php по шаблону config.local.example.php.
// Этот файл НЕ хранится в git и НЕ перезаписывается при деплое.
$__toptimeLocal = __DIR__ . '/config.local.php';
if (is_readable($__toptimeLocal)) {
    require $__toptimeLocal;
}
unset($__toptimeLocal);

// Значения ниже — только для разработки; config.local.php имеет приоритет.
if (!defined('DEBUG')) define('DEBUG', true); // на продакшене: false (в config.local.php)

// Подключение к базе данных Beget
// Реальные данные — только в config.local.php на сервере, никогда в git!
if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
if (!defined('DB_NAME')) define('DB_NAME', 'yourlogin_toptime'); // замените yourlogin на ваш логин Beget
if (!defined('DB_USER')) define('DB_USER', 'yourlogin_toptime');
if (!defined('DB_PASS')) define('DB_PASS', 'your_password_here');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

// Пути
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', ''); // если сайт в корне домена, оставьте пустым. Если в подпапке — '/subdir'
define('UPLOADS_PATH', BASE_PATH . '/assets/uploads');
define('UPLOADS_URL', BASE_URL . '/assets/uploads');

// Секрет для сессий админки
define('ADMIN_SESSION_NAME', 'toptime_admin');

// Язык по умолчанию
define('DEFAULT_LANG', 'ru');

// Часовой пояс
date_default_timezone_set('Europe/Vienna');

// Обработка ошибок
if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Автозагрузка простых классов (если понадобится)
spl_autoload_register(function ($class) {
    $file = BASE_PATH . '/includes/classes/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Подключение к БД
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            if (DEBUG) {
                die('Ошибка подключения к БД: ' . $e->getMessage());
            }
            die('Ошибка подключения к базе данных. Проверьте настройки.');
        }
    }
    return $pdo;
}

// Получить настройку
function getSetting(string $key, $default = null) {
    static $cache = [];
    if (isset($cache[$key])) {
        return $cache[$key];
    }
    try {
        $stmt = getDB()->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        $cache[$key] = $row ? $row['setting_value'] : $default;
        return $cache[$key];
    } catch (Exception $e) {
        return $default;
    }
}

// Текущий язык
function currentLang(): string {
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['ru', 'en', 'de'])) {
        $_SESSION['lang'] = $_GET['lang'];
    }
    return $_SESSION['lang'] ?? DEFAULT_LANG;
}

// Хелпер перевода (простой)
function t(array $texts) {
    $lang = currentLang();
    return $texts[$lang] ?? $texts['ru'] ?? $texts['en'] ?? reset($texts);
}

// Безопасный вывод
function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

// URL хелпер
function url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}

// Строгая одноцветная иконка из SVG-спрайта (наследует currentColor).
// Пример использования в шаблонах: icon("pin"), icon("arrow-right", "ms-1")
function icon(string $name, string $class = ''): string {
    $name = preg_replace('/[^a-z-]/', '', $name);
    $cls = trim('icon ' . $class);
    return '<svg class="' . e($cls) . '" aria-hidden="true"><use href="' . e(url('assets/img/icons.svg#i-' . $name)) . '"></use></svg>';
}

// Plural labels for booking forms (homepage widget + booking page share them).
function adultWord(int $n): string {
    $lang = currentLang();
    if ($lang === 'de') return $n === 1 ? 'Erwachsener' : 'Erwachsene';
    if ($lang === 'en') return $n === 1 ? 'adult' : 'adults';
    return $n === 1 ? 'взрослый' : 'взрослых';
}

function childWord(int $n): string {
    $lang = currentLang();
    if ($lang === 'de') return $n === 1 ? 'Kind' : 'Kinder';
    if ($lang === 'en') return $n === 1 ? 'child' : 'children';
    if ($n === 1) return 'ребёнок';
    if ($n >= 2 && $n <= 4) return 'ребёнка';
    return 'детей';
}

function noChildrenLabel(): string {
    return t(['ru' => 'Без детей', 'en' => 'No children', 'de' => 'Keine Kinder']);
}

function bedroomWord(int $n): string {
    $lang = currentLang();
    if ($lang === 'de') return 'Schlafzimmer';
    if ($lang === 'en') return $n === 1 ? 'bedroom' : 'bedrooms';
    if ($n % 10 === 1 && $n % 100 !== 11) return 'спальня';
    if ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14)) return 'спальни';
    return 'спален';
}

function bathroomWord(int $n): string {
    $lang = currentLang();
    if ($lang === 'de') return $n === 1 ? 'Bad' : 'Bäder';
    if ($lang === 'en') return $n === 1 ? 'bathroom' : 'bathrooms';
    if ($n % 10 === 1 && $n % 100 !== 11) return 'санузел';
    if ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14)) return 'санузла';
    return 'санузлов';
}

function bedWord(int $n): string {
    $lang = currentLang();
    if ($lang === 'de') return $n === 1 ? 'Bett' : 'Betten';
    if ($lang === 'en') return $n === 1 ? 'bed' : 'beds';
    if ($n % 10 === 1 && $n % 100 !== 11) return 'кровать';
    if ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14)) return 'кровати';
    return 'кроватей';
}

function floorLabel(int $n): string {
    $lang = function_exists('currentLang') ? currentLang() : 'ru';
    if ($lang === 'en') return 'Floor ' . $n;
    if ($lang === 'de') return $n . '. Etage';
    return $n . ' этаж';
}

function guestWord(int $n): string {
    $lang = currentLang();
    if ($lang === 'de') return $n === 1 ? 'Gast' : 'Gäste';
    if ($lang === 'en') return $n === 1 ? 'guest' : 'guests';
    if ($n % 10 === 1 && $n % 100 !== 11) return 'гость';
    if ($n % 10 >= 2 && $n % 10 <= 4 && ($n % 100 < 12 || $n % 100 > 14)) return 'гостя';
    return 'гостей';
}

// Старт сессии
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Media helpers
require_once __DIR__ . '/media.php';
require_once __DIR__ . '/room_photos.php';

// Guide category label: raw 'guide' value becomes a translatable "online guide".
function guideCategoryLabel(?string $cat): string {
    $c = trim((string)$cat);
    if ($c === '' || mb_strtolower($c) === 'guide') {
        return t(['ru'=>'Онлайн-гид','en'=>'Online guide','de'=>'Online-Guide']);
    }
    return $c;
}
