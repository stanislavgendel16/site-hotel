<?php
if (!defined('BASE_PATH')) {
    require_once __DIR__ . '/config.php';
}
$lang = currentLang();
$siteName = getSetting('site_name', 'TOPTIME Holiday Apartments');
$currentPage = $currentPage ?? 'home';
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? $siteName) ?></title>
    <meta name="description" content="<?= e($pageDescription ?? 'Self check-in apartments in Reith bei Seefeld, Tirol. Contactless hotel 24/7.') ?>">
    
    <!-- Favicon -->
    <?php $faviconPath = getSetting('favicon_path', 'assets/img/favicon.svg'); ?>
    <link rel="icon" href="<?= e(url($faviconPath)) ?>">
    <link rel="apple-touch-icon" href="<?= e(url($faviconPath)) ?>">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
    
    <meta name="theme-color" content="#2c2416">
    <?php if (!empty($useLightbox)): ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
    <?php endif; ?>
</head>
<body>
    <!-- Top bar -->
    <div class="top-bar d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center py-1">
            <div class="small text-muted">
                <i class="bi bi-geo-alt me-1"></i> Reith bei Seefeld · Tirol · Austria
            </div>
            <div class="d-flex gap-3 align-items-center">
                <a href="?lang=ru" class="lang-link <?= $lang === 'ru' ? 'active' : '' ?>">RU</a>
                <a href="?lang=en" class="lang-link <?= $lang === 'en' ? 'active' : '' ?>">EN</a>
                <a href="?lang=de" class="lang-link <?= $lang === 'de' ? 'active' : '' ?>">DE</a>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= url() ?>">
                <svg class="logo-mark" viewBox="0 0 64 32" width="48" height="24" aria-hidden="true">
                    <path fill="currentColor" d="M2 28 L12 14 L16 19 L22 8 L27 16 L33 6 L39 15 L46 10 L54 18 L62 28 Z"/>
                </svg>
                <div class="brand-text">
                    <span class="brand-name">TOPTIME</span>
                    <span class="brand-sub d-none d-sm-inline">Holiday Apartments</span>
                </div>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <?php
                    $menuItems = json_decode((string)getSetting('site_menu_json', ''), true);
                    if (!is_array($menuItems)) $menuItems = [
                        ['ru'=>'Главная','en'=>'Home','de'=>'Startseite','url'=>'/','visible'=>1],
                        ['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments','url'=>'apartments.php','visible'=>1],
                        ['ru'=>'Путеводитель','en'=>'Guide','de'=>'Reiseführer','url'=>'guide.php','visible'=>1],
                        ['ru'=>'Услуги','en'=>'Services','de'=>'Service','url'=>'services.php','visible'=>1],
                        ['ru'=>'Заезд','en'=>'Your stay','de'=>'Anreise','url'=>'stay.php','visible'=>1],
                        ['ru'=>'Контакты','en'=>'Contacts','de'=>'Kontakt','url'=>'contacts.php','visible'=>1],
                        ['ru'=>'Бронь','en'=>'Book','de'=>'Buchen','url'=>'booking.php','visible'=>1]
                    ];
                    foreach ($menuItems as $item):
                        if (empty($item['visible'])) continue;
                        $itemUrl = trim((string)($item['url'] ?? ''));
                        if ($itemUrl === '' || preg_match('~^(javascript:|data:|//)~i', $itemUrl)) continue;
                        $itemLabel = $item[$lang] ?? $item['ru'] ?? '';
                        $isBooking = strpos($itemUrl, 'booking.php') !== false;
                        $isHome = $itemUrl === '/';
                    ?>
                    <li class="nav-item">
                        <a class="<?= $isBooking ? 'btn btn-book' : 'nav-link' ?> <?= (($isHome && $currentPage === 'home') || basename($itemUrl) === basename($_SERVER['PHP_SELF'])) ? 'active' : '' ?>" href="<?= e($isHome ? url() : (preg_match('~^https?://~i', $itemUrl) ? $itemUrl : url($itemUrl))) ?>">
                            <?= $isBooking ? '<i class="bi bi-calendar-check me-1"></i>' : '' ?><?= e($itemLabel) ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main>
