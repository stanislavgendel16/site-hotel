<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';
requirePublishedPage('contacts');
$currentPage = 'contacts';
$pageTitle = t(['ru'=>'Контакты','en'=>'Contacts','de'=>'Kontakt']) . ' · TOPTIME';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <h1 class="section-title"><?= t(['ru'=>'Контакты','en'=>'Contacts','de'=>'Kontakt']) ?></h1>
                <p class="section-subtitle mb-4">
                    <?= t([
                        'ru' => 'Мы работаем без ресепшена. Все вопросы — через email, телефон или сообщения после бронирования.',
                        'en' => 'We work without a reception. All questions via email, phone or messages after booking.',
                        'de' => 'Wir arbeiten ohne Empfang. Alle Fragen per E-Mail, Telefon oder Nachrichten nach der Buchung.'
                    ]) ?>
                </p>
                
                <div class="mb-4">
                    <h6 class="text-muted text-uppercase small letter-spacing"><?= icon('pin', 'me-1') ?><?= t(['ru'=>'Адрес','en'=>'Address','de'=>'Adresse']) ?></h6>
                    <p class="mb-0"><?= nl2br(e(getSetting('address', 'Leithener Dorfstraße 9\n6103 Reith bei Seefeld\nTirol, Austria'))) ?></p>
                </div>
                
                <div class="mb-4">
                    <h6 class="text-muted text-uppercase small"><?= icon('mail', 'me-1') ?><?= t(['ru'=>'Email','en'=>'Email','de'=>'E-Mail']) ?></h6>
                    <p class="mb-0">
                        <a href="mailto:<?= e(getSetting('email', 'info@toptime.at')) ?>">
                            <?= e(getSetting('email', 'info@toptime.at')) ?>
                        </a>
                    </p>
                </div>
                
                <?php if (getSetting('phone')): ?>
                <div class="mb-4">
                    <h6 class="text-muted text-uppercase small"><?= icon('phone', 'me-1') ?><?= t(['ru'=>'Телефон','en'=>'Phone','de'=>'Telefon']) ?></h6>
                    <p class="mb-0"><?= e(getSetting('phone')) ?></p>
                </div>
                <?php endif; ?>
                
                <div class="mt-5">
                    <a href="<?= url('booking.php') ?>" class="btn btn-hero">
                        <?= icon('calendar', 'me-2') ?><?= t(['ru'=>'Забронировать','en'=>'Book now','de'=>'Jetzt buchen']) ?>
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="map-frame">
                    <iframe title="<?= e(t(['ru'=>'TOPTIME на карте','en'=>'TOPTIME on the map','de'=>'TOPTIME auf der Karte'])) ?>" src="https://maps.google.com/maps?q=Leithener%20Dorfstra%C3%9Fe%209%2C%206103%20Reith%20bei%20Seefeld%2C%20Austria&t=&z=15&ie=UTF8&iwloc=&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
