<?php
require_once __DIR__ . '/includes/config.php';
$currentPage = 'impressum';
$pageTitle = 'Impressum · ' . getSetting('site_name', 'TOPTIME');
$pageDescription = t([
    'ru' => 'Impressum: данные поставщика услуг TOPTIME Holiday Apartments, Reith bei Seefeld, Тироль, Австрия.',
    'en' => 'Impressum: provider details TOPTIME Holiday Apartments, Reith bei Seefeld, Tyrol, Austria.',
    'de' => 'Impressum / Anbieterkennzeichnung TOPTIME Holiday Apartments, Reith bei Seefeld, Tirol, Austria.'
]);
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
                    <p class="text-muted small"><?= t([
                        'ru' => 'Данные поставщика услуг по § 25 Закона Австрии о СМИ и § 5 Закона об электронной коммерции. Официальная версия — на немецком языке. Шаблон — сверьте с юристом перед публикацией.',
                        'en' => 'Provider details under § 25 of the Austrian Media Act and § 5 of the E-Commerce Act. The official version is in German. Template — have it checked by a lawyer before publishing.',
                        'de' => 'Offenlegung gemäß § 25 Mediengesetz und § 5 E-Commerce-Gesetz (Österreich). Vorlage — vor der Veröffentlichung mit einem Rechtsanwalt abstimmen.'
                    ]) ?></p>
                    <h2 class="h5 mt-4"><?= t(['ru'=>'Владелец и оператор','en'=>'Media owner and operator','de'=>'Medieninhaber und Betreiber']) ?></h2>
                    <p><?= nl2br(e(getSetting('site_name', 'TOPTIME Holiday Apartments'))) ?><br>
                    <?= nl2br(e(getSetting('address', "Leithener Dorfstraße 9\n6103 Reith bei Seefeld\nTirol, Austria"))) ?></p>
                    <p><?= t(['ru'=>'Эл. почта','en'=>'Email','de'=>'E-Mail']) ?>: <a href="mailto:<?= e(getSetting('email', 'info@toptime.at')) ?>"><?= e(getSetting('email', 'info@toptime.at')) ?></a>
                    <?php if (getSetting('phone')): ?><br><?= t(['ru'=>'Телефон','en'=>'Phone','de'=>'Telefon']) ?>: <?= e(getSetting('phone')) ?><?php endif; ?></p>
                    <h2 class="h5 mt-4"><?= t(['ru'=>'Данные компании','en'=>'Company details','de'=>'Unternehmensangaben']) ?> <span class="text-muted small">(<?= t(['ru'=>'пример — заполнить','en'=>'example — to be completed','de'=>'Beispiel — auszufüllen']) ?>)</span></h2>
                    <p><?= t([
                        'ru' => 'Номер в торговом реестре (Firmenbuchnummer): ___ · UID-номер: ATU___ · Надзорный орган: Bezirkshauptmannschaft Innsbruck. Применимое право: Gewerbeordnung (Промысловый устав Австрии). Палата: Wirtschaftskammer Tirol.',
                        'en' => 'Commercial register number (Firmenbuchnummer): ___ · VAT ID: ATU___ · Supervisory authority: Bezirkshauptmannschaft Innsbruck. Applicable law: Austrian Gewerbeordnung. Chamber: Wirtschaftskammer Tirol.',
                        'de' => 'Firmenbuchnummer: ___ · UID-Nummer: ATU___ · Aufsichtsbehörde / Gewerbebehörde: Bezirkshauptmannschaft Innsbruck. Anwendbare Vorschriften: Österreichische Gewerbeordnung (GewO). Kammer: Wirtschaftskammer Tirol.'
                    ]) ?></p>
                    <h2 class="h5 mt-4"><?= t(['ru'=>'Ответственность','en'=>'Liability','de'=>'Haftung']) ?></h2>
                    <p><?= t([
                        'ru' => 'Содержимое сайта составлено с должной тщательностью. Ответственность за правильность, полноту и актуальность не несётся. Внешние ссылки ведут на содержимое третьих лиц, за которое мы не отвечаем.',
                        'en' => 'The contents of this website were created with due care. No liability is accepted for correctness, completeness and topicality. External links lead to third-party content for which we accept no responsibility.',
                        'de' => 'Die Inhalte dieser Website wurden mit Sorgfalt erstellt. Für Richtigkeit, Vollständigkeit und Aktualität wird keine Haftung übernommen. Externe Links führen zu Inhalten Dritter, für die wir keine Verantwortung tragen.'
                    ]) ?></p>
                    <h2 class="h5 mt-4"><?= t(['ru'=>'Авторские права','en'=>'Copyright','de'=>'Urheberrecht']) ?></h2>
                    <p><?= t([
                        'ru' => 'Все тексты, изображения и графика на сайте защищены авторским правом, если не указано иное.',
                        'en' => 'All texts, images and graphics on this website are protected by copyright unless stated otherwise.',
                        'de' => 'Alle Texte, Bilder und Grafiken auf dieser Website sind urheberrechtlich geschützt, sofern nicht anders angegeben.'
                    ]) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
