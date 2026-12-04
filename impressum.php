<?php
require_once __DIR__ . '/includes/config.php';
$currentPage = 'impressum';
$pageTitle = 'Impressum · ' . getSetting('site_name', 'TOPTIME');
$pageDescription = 'Impressum / Anbieterkennzeichnung TOPTIME Holiday Apartments, Reith bei Seefeld, Tirol, Austria.';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= e(url()) ?>"><?= e(t(['ru'=>'Главная','en'=>'Home','de'=>'Startseite'])) ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Impressum</li>
                    </ol>
                </nav>
                <h1 class="section-title mb-4">Impressum</h1>
                <div class="content-page">
                    <p class="text-muted small">Offenlegung gemäß § 25 Mediengesetz und § 5 E-Commerce-Gesetz (Österreich). Шаблон — сверьте с юристом перед публикацией.</p>
                    <h2 class="h5 mt-4">Medieninhaber und Betreiber</h2>
                    <p><?= nl2br(e(getSetting('site_name', 'TOPTIME Holiday Apartments'))) ?><br>
                    <?= nl2br(e(getSetting('address', "Leithener Dorfstraße 9\n6103 Reith bei Seefeld\nTirol, Austria"))) ?></p>
                    <p>E-Mail: <a href="mailto:<?= e(getSetting('email', 'info@toptime.at')) ?>"><?= e(getSetting('email', 'info@toptime.at')) ?></a>
                    <?php if (getSetting('phone')): ?><br>Telefon: <?= e(getSetting('phone')) ?><?php endif; ?></p>
                    <h2 class="h5 mt-4">Unternehmensangaben (пример — заполнить)</h2>
                    <p>Firmenbuchnummer: ___ · UID-Nummer: ATU___ · Aufsichtsbehörde / Gewerbebehörde: Bezirkshauptmannschaft Innsbruck.<br>
                    Anwendbare Vorschriften: Österreichische Gewerbeordnung (GewO). Kammer: Wirtschaftskammer Tirol.</p>
                    <h2 class="h5 mt-4">Haftung</h2>
                    <p>Die Inhalte dieser Website wurden mit Sorgfalt erstellt. Für Richtigkeit, Vollständigkeit und Aktualität wird keine Haftung übernommen. Externe Links führen zu Inhalten Dritter, für die wir keine Verantwortung tragen.</p>
                    <h2 class="h5 mt-4">Urheberrecht</h2>
                    <p>Alle Texte, Bilder und Grafiken auf dieser Website sind urheberrechtlich geschützt, sofern nicht anders angegeben.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
