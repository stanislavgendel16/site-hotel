<?php
require_once __DIR__ . '/includes/config.php';
$currentPage = 'privacy';
$pageTitle = t(['ru'=>'Конфиденциальность','en'=>'Privacy','de'=>'Datenschutz']) . ' · ' . getSetting('site_name', 'TOPTIME');
$pageDescription = 'Datenschutzerklärung / Privacy policy TOPTIME Holiday Apartments.';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= e(url()) ?>"><?= e(t(['ru'=>'Главная','en'=>'Home','de'=>'Startseite'])) ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= e(t(['ru'=>'Конфиденциальность','en'=>'Privacy','de'=>'Datenschutz'])) ?></li>
                    </ol>
                </nav>
                <h1 class="section-title mb-4"><?= e(t(['ru'=>'Политика конфиденциальности','en'=>'Privacy policy','de'=>'Datenschutzerklärung'])) ?></h1>
                <div class="content-page">
                    <p class="text-muted small">Шаблон по GDPR / DSGVO — согласуйте с юристом. Verantwortlicher: <?= e(getSetting('site_name', 'TOPTIME Holiday Apartments')) ?>, <?= e(str_replace("\n", ', ', getSetting('address', 'Leithener Dorfstraße 9, 6103 Reith bei Seefeld, Austria'))) ?>, <?= e(getSetting('email', 'info@toptime.at')) ?>.</p>
                    <h2 class="h5 mt-4"><?= e(t(['ru'=>'1. Какие данные мы обрабатываем','en'=>'1. Data we process','de'=>'1. Welche Daten wir verarbeiten'])) ?></h2>
                    <p><?= e(t([
                        'ru' => 'При бронировании: имя, email, телефон, даты проживания, состав гостей, данные оплаты (через платёжного провайдера). При проживании: данные, необходимые для гостевой регистрации и туристического налога по законам Австрии.',
                        'en' => 'When booking: name, email, phone, stay dates, guest details, payment data (via payment provider). During the stay: data required for guest registration and tourist tax under Austrian law.',
                        'de' => 'Bei Buchung: Name, E-Mail, Telefon, Aufenthaltsdaten, Gästeinformationen, Zahlungsdaten (über Zahlungsanbieter). Während des Aufenthalts: Daten für Gästemeldung und Ortstaxe nach österreichischem Recht.'
                    ])) ?></p>
                    <h2 class="h5 mt-4"><?= e(t(['ru'=>'2. Цели и основания','en'=>'2. Purposes and legal basis','de'=>'2. Zwecke und Rechtsgrundlagen'])) ?></h2>
                    <p><?= e(t([
                        'ru' => 'Исполнение договора бронирования (ст. 6(1)(b) GDPR), соблюдение законов — гостевая регистрация, налоги (ст. 6(1)(c)), ответы на обращения и безопасность объекта (ст. 6(1)(f)). Маркетинг — только с вашего согласия.',
                        'en' => 'Contract performance (Art. 6(1)(b) GDPR), legal duties — guest registration, taxes (Art. 6(1)(c)), handling requests and property safety (Art. 6(1)(f)). Marketing only with your consent.',
                        'de' => 'Vertragserfüllung (Art. 6 Abs. 1 lit. b DSGVO), rechtliche Pflichten — Gästemeldung, Steuern (lit. c), Bearbeitung von Anfragen und Sicherheit der Anlage (lit. f). Marketing nur mit Ihrer Einwilligung.'
                    ])) ?></p>
                    <h2 class="h5 mt-4"><?= e(t(['ru'=>'3. Передача данных','en'=>'3. Data sharing','de'=>'3. Datenweitergabe'])) ?></h2>
                    <p><?= e(t([
                        'ru' => 'Система бронирования Smoobu, платёжный провайдер, хостинг-провайдер, органы власти (гостевая регистрация) — только в необходимом объёме.',
                        'en' => 'Booking system Smoobu, payment provider, hosting provider, authorities (guest registration) — only as necessary.',
                        'de' => 'Buchungssystem Smoobu, Zahlungsanbieter, Hosting-Anbieter, Behörden (Gästemeldung) — nur im erforderlichen Umfang.'
                    ])) ?></p>
                    <h2 class="h5 mt-4"><?= e(t(['ru'=>'4. Ваши права','en'=>'4. Your rights','de'=>'4. Ihre Rechte'])) ?></h2>
                    <p><?= e(t([
                        'ru' => 'Доступ, исправление, удаление, ограничение, переносимость данных, отзыв согласия, жалоба в Datenschutzbehörde (Австрия). Запросы: ',
                        'en' => 'Access, rectification, erasure, restriction, portability, consent withdrawal, complaint to Datenschutzbehörde (Austria). Requests: ',
                        'de' => 'Auskunft, Berichtigung, Löschung, Einschränkung, Übertragbarkeit, Widerruf der Einwilligung, Beschwerde bei der Datenschutzbehörde (Österreich). Anfragen: '
                    ])) ?><a href="mailto:<?= e(getSetting('email', 'info@toptime.at')) ?>"><?= e(getSetting('email', 'info@toptime.at')) ?></a></p>
                    <h2 class="h5 mt-4">Cookies</h2>
                    <p><?= e(t([
                        'ru' => 'Сайт использует необходимые cookie (язык, сессия). Аналитика подключается только после вашего согласия через cookie-баннер.',
                        'en' => 'This website uses strictly necessary cookies (language, session). Analytics is enabled only after your consent via the cookie banner.',
                        'de' => 'Diese Website verwendet unbedingt erforderliche Cookies (Sprache, Sitzung). Analyse-Tools werden erst nach Ihrer Einwilligung über das Cookie-Banner aktiviert.'
                    ])) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
