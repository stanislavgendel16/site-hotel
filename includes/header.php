<?php
if (!defined('BASE_PATH')) {
    require_once __DIR__ . '/config.php';
}
$lang = currentLang();
$siteName = getSetting('site_name', 'TOPTIME Holiday Apartments');
require_once __DIR__ . '/page_status.php';
$currentPage = $currentPage ?? 'home';
$faviconPath = (string)getSetting('favicon_path', 'assets/img/favicon.svg');
if ($faviconPath === '' || strpos($faviconPath, '..') !== false || preg_match('~^(?:https?:)?//~i', $faviconPath)) {
    $faviconPath = 'assets/img/favicon.svg';
}
// Transparent header over the hero slider (homepage only, like the reference design).
$heroHeader = ($currentPage === 'home');
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? $siteName) ?></title>
    <meta name="description" content="<?= e($pageDescription ?? 'Self check-in apartments in Reith bei Seefeld, Tirol. Contactless hotel 24/7.') ?>">

    <!-- Favicon -->
    <link rel="icon" href="<?= e(url($faviconPath)) ?>">
    <link rel="apple-touch-icon" href="<?= e(url($faviconPath)) ?>">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Custom CSS (icons: strict monochrome inline SVG sprite) -->
    <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">

    <meta name="theme-color" content="#2c2416">
    <?php if (!empty($useLightbox)): ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">
    <?php endif; ?>
</head>
<body class="<?= $heroHeader ? 'page-home' : 'page-inner' ?>">
    <?php if ($heroHeader): ?>
    <!-- Transparent header over hero (reference style) -->
    <nav class="navbar navbar-expand-lg navbar-hero fixed-top">
        <div class="container">
            <a class="navbar-brand brand-hero" href="<?= url() ?>">
                <span class="brand-roundel" aria-hidden="true">
                    <svg viewBox="0 0 64 40" width="34" height="22"><path fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round" d="M4 32 L16 16 L22 23 L30 10 L37 20 L45 12 L52 22 L60 32"/></svg>
                </span>
                <span class="brand-text">
                    <span class="brand-name">TOPTIME</span>
                    <span class="brand-sub">Holiday Apartments</span>
                </span>
            </a>

            <button class="navbar-toggler navbar-toggler-hero" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <?php if (pageIsPublished('apartments')): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('apartments.php') ?>">
                            <?= t(['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments']) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (pageIsPublished('guide')): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('guide.php') ?>">
                            <?= t(['ru'=>'Путеводитель','en'=>'Guide','de'=>'Reiseführer']) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('/#the-house') ?>">
                            <?= t(['ru'=>'Дом','en'=>'The house','de'=>'Das Haus']) ?>
                        </a>
                    </li>
                    <?php if (pageIsPublished('services')): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('services.php') ?>">
                            <?= t(['ru'=>'Услуги','en'=>'Services','de'=>'Service']) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (pageIsPublished('stay')): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('stay.php') ?>">
                            <?= t(['ru'=>'Заезд','en'=>'Your stay','de'=>'Anreise']) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (pageIsPublished('contacts')): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('contacts.php') ?>">
                            <?= t(['ru'=>'Контакты','en'=>'Contacts','de'=>'Kontakt']) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item header-langs">
                        <a href="?lang=en" class="lang-link <?= $lang === 'en' ? 'active' : '' ?>">EN</a>
                        <a href="?lang=de" class="lang-link <?= $lang === 'de' ? 'active' : '' ?>">DE</a>
                        <a href="?lang=ru" class="lang-link <?= $lang === 'ru' ? 'active' : '' ?>">RU</a>
                    </li>
                    <?php if (pageIsPublished('booking')): ?>
                    <li class="nav-item ms-lg-3">
                        <a class="btn-book-hero" href="<?= url('booking.php') ?>">
                            <?= t(['ru'=>'Забронировать','en'=>'Book your stay','de'=>'Jetzt buchen']) ?>
                            <?= icon('arrow-ur') ?>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <?php else: ?>
    <!-- Top bar -->
    <div class="top-bar d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center py-1">
            <div class="small text-muted">
                <?= icon('pin', 'me-1') ?> Reith bei Seefeld · Tirol · Austria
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
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'home' ? 'active' : '' ?>" href="<?= url() ?>">
                            <?= t(['ru'=>'Главная','en'=>'Home','de'=>'Startseite']) ?>
                        </a>
                    </li>
                    <?php if (pageIsPublished('apartments')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'apartments' ? 'active' : '' ?>" href="<?= url('apartments.php') ?>">
                            <?= t(['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments']) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (pageIsPublished('guide')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'guide' ? 'active' : '' ?>" href="<?= url('guide.php') ?>">
                            <?= t(['ru'=>'Путеводитель','en'=>'Guide','de'=>'Reiseführer']) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= url('/#the-house') ?>">
                            <?= t(['ru'=>'Дом','en'=>'The house','de'=>'Das Haus']) ?>
                        </a>
                    </li>
                    <?php if (pageIsPublished('services')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'services' ? 'active' : '' ?>" href="<?= url('services.php') ?>">
                            <?= t(['ru'=>'Услуги','en'=>'Services','de'=>'Service']) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (pageIsPublished('stay')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'stay' ? 'active' : '' ?>" href="<?= url('stay.php') ?>">
                            <?= t(['ru'=>'Заезд','en'=>'Your stay','de'=>'Anreise']) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (pageIsPublished('contacts')): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'contacts' ? 'active' : '' ?>" href="<?= url('contacts.php') ?>">
                            <?= t(['ru'=>'Контакты','en'=>'Contacts','de'=>'Kontakt']) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if (pageIsPublished('booking')): ?>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-book" href="<?= url('booking.php') ?>">
                            <?= icon('calendar', 'me-1') ?>
                            <?= t(['ru'=>'Бронь','en'=>'Book','de'=>'Buchen']) ?>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>

    <main>
