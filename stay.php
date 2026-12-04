<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';
requirePublishedPage('stay');
$currentPage = 'stay';
$pageTitle = t(['ru'=>'Ваш заезд','en'=>'Your stay','de'=>'Ihre Anreise']) . ' · TOPTIME';
$pageDescription = t([
    'ru' => 'Как проходит заезд и выезд. Что вас ждёт после бронирования.',
    'en' => 'How check-in and check-out work. What to expect after booking.',
    'de' => 'So funktionieren Check-in und Check-out. Was Sie nach der Buchung erwartet.'
]);
require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <p class="text-oak text-uppercase small tracking-widest mb-2">
                    <?= t(['ru'=>'После бронирования','en'=>'After booking','de'=>'Nach der Buchung']) ?>
                </p>
                <h1 class="section-title mb-3">
                    <?= t(['ru'=>'Как проходит ваш заезд','en'=>'How your stay works','de'=>'So läuft Ihr Aufenthalt']) ?>
                </h1>
                <p class="lead text-muted mb-5">
                    <?= t([
                        'ru' => 'Мы работаем без ресепшена. Всё происходит онлайн и через телефон. Ниже — короткий гид, который приходит каждому гостю после подтверждения брони.',
                        'en' => 'We work without a reception. Everything happens online and via phone. Below is the short guide every guest receives after booking confirmation.',
                        'de' => 'Wir arbeiten ohne Empfang. Alles läuft online und per Telefon. Unten finden Sie den kurzen Guide, den jeder Gast nach der Buchungsbestätigung erhält.'
                    ]) ?>
                </p>

                <div class="stay-check" id="stay-check">
                    <div id="scStart">
                        <p class="stay-check-eyebrow"><?= t(['ru'=>'Старт','en'=>'Start','de'=>'Start']) ?></p>
                        <button type="button" class="btn btn-outline-dark w-100" id="scImport">
                            <?= icon('key', 'me-1') ?><?= t(['ru'=>'Импорт из кода','en'=>'Import from code','de'=>'Aus Code importieren']) ?>
                        </button>
                        <h3><?= t(['ru'=>'Быстрая проверка','en'=>'Quick check','de'=>'Schnellprüfung']) ?></h3>
                        <p class="text-muted mb-0">
                            <?= t([
                                'ru' => 'Код — в письме и SMS после бронирования. Введите его, чтобы увидеть свой апартамент, услуги и даты заезда.',
                                'en' => 'The code is in the email and SMS after booking. Enter it to see your apartment, services and stay dates.',
                                'de' => 'Der Code steht in der E-Mail und SMS nach der Buchung. Geben Sie ihn ein, um Apartment, Leistungen und Daten zu sehen.'
                            ]) ?>
                        </p>
                        <form class="sc-form" id="scForm" novalidate>
                            <input type="text" class="form-control" id="scCode" name="code" autocomplete="off"
                                placeholder="<?= e(t(['ru'=>'Код из письма, например TOPTIME2026','en'=>'Code from the email, e.g. TOPTIME2026','de'=>'Code aus der E-Mail, z. B. TOPTIME2026'])) ?>"
                                aria-label="<?= e(t(['ru'=>'Код бронирования','en'=>'Booking code','de'=>'Buchungscode'])) ?>">
                            <button type="submit" class="btn btn-dark text-nowrap">
                                <?= t(['ru'=>'Проверить','en'=>'Check','de'=>'Prüfen']) ?>
                            </button>
                        </form>
                        <p class="sc-demo small text-muted mb-2">
                            <?= t([
                                'ru' => 'Нет кода под рукой? Попробуйте демо-код:',
                                'en' => 'No code at hand? Try the demo code:',
                                'de' => 'Kein Code zur Hand? Probieren Sie den Demo-Code:'
                            ]) ?>
                            <button type="button" class="sc-demo-code" id="scDemo" title="<?= e(t(['ru'=>'Вставить и проверить','en'=>'Fill in and check','de'=>'Einsetzen und prüfen'])) ?>">TOPTIME2026</button>
                        </p>
                        <p class="sc-error d-none" id="scError" role="alert"></p>
                        <p class="small text-muted mb-0">
                            <?= t([
                                'ru' => 'Работает офлайн: код сверяется на устройстве, интернет нужен только для бронирования.',
                                'en' => 'Works offline: the code is checked on your device, internet is only needed for booking.',
                                'de' => 'Funktioniert offline: Der Code wird auf dem Gerät geprüft, Internet ist nur zum Buchen nötig.'
                            ]) ?>
                        </p>
                    </div>
                    <div id="scResult" class="d-none">
                        <p class="sc-ok"><?= icon('check', 'me-1') ?><?= t(['ru'=>'Код принят','en'=>'Code accepted','de'=>'Code akzeptiert']) ?></p>
                        <div class="sc-grid">
                            <div class="sc-cell">
                                <?= icon('bed') ?>
                                <span class="sc-cell-label"><?= t(['ru'=>'Апартамент','en'=>'Apartment','de'=>'Apartment']) ?></span>
                                <span class="sc-cell-value" id="scApt">—</span>
                            </div>
                            <div class="sc-cell">
                                <?= icon('shield') ?>
                                <span class="sc-cell-label"><?= t(['ru'=>'Услуги','en'=>'Services','de'=>'Leistungen']) ?></span>
                                <span class="sc-cell-value" id="scServices">—</span>
                            </div>
                            <div class="sc-cell">
                                <?= icon('calendar') ?>
                                <span class="sc-cell-label"><?= t(['ru'=>'Заезд','en'=>'Check-in','de'=>'Check-in']) ?></span>
                                <span class="sc-cell-value" id="scIn">—</span>
                            </div>
                            <div class="sc-cell">
                                <?= icon('calendar') ?>
                                <span class="sc-cell-label"><?= t(['ru'=>'Выезд','en'=>'Check-out','de'=>'Check-out']) ?></span>
                                <span class="sc-cell-value" id="scOut">—</span>
                            </div>
                        </div>
                        <p class="small text-muted">
                            <?= t([
                                'ru' => 'Демо-режим: после подключения Smoobu здесь появятся данные вашей брони.',
                                'en' => 'Demo mode: your booking data will appear here once Smoobu is connected.',
                                'de' => 'Demo-Modus: Nach der Smoobu-Anbindung erscheinen hier Ihre Buchungsdaten.'
                            ]) ?>
                        </p>
                        <button type="button" class="btn btn-sm btn-outline-dark" id="scAgain">
                            <?= t(['ru'=>'Проверить другой код','en'=>'Check another code','de'=>'Anderen Code prüfen']) ?>
                        </button>
                    </div>
                </div>

                <div class="d-flex flex-column gap-4">
                    <div class="d-flex gap-3">
                        <div class="flex-shrink-0 rounded-circle bg-sand d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                            <span class="fw-semibold text-oak">1</span>
                        </div>
                        <div>
                            <h3 class="h5 mb-1"><?= t(['ru'=>'Подтверждение','en'=>'Confirmation','de'=>'Bestätigung']) ?></h3>
                            <p class="text-muted mb-0">
                                <?= t([
                                    'ru' => 'После оплаты вы получаете письмо и SMS с номером брони, адресом и ссылкой на цифровой гид гостя.',
                                    'en' => 'After payment you receive an email and SMS with booking number, address and a link to the digital guest guide.',
                                    'de' => 'Nach der Zahlung erhalten Sie eine E-Mail und SMS mit Buchungsnummer, Adresse und Link zum digitalen Gäste-Guide.'
                                ]) ?>
                            </p>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <div class="flex-shrink-0 rounded-circle bg-sand d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                            <span class="fw-semibold text-oak">2</span>
                        </div>
                        <div>
                            <h3 class="h5 mb-1"><?= t(['ru'=>'Код и ключ','en'=>'Code & key','de'=>'Code & Schlüssel']) ?></h3>
                            <p class="text-muted mb-0">
                                <?= t([
                                    'ru' => 'За сутки до заезда приходит код от входной двери и инструкция, как открыть ваш апартамент. Заезд возможен в любое время суток.',
                                    'en' => 'One day before arrival you receive the entrance code and instructions how to open your apartment. Check-in is possible at any time of day.',
                                    'de' => 'Einen Tag vor der Anreise erhalten Sie den Eingangscode und die Anleitung zum Öffnen Ihres Apartments. Check-in ist jederzeit möglich.'
                                ]) ?>
                            </p>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <div class="flex-shrink-0 rounded-circle bg-sand d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                            <span class="fw-semibold text-oak">3</span>
                        </div>
                        <div>
                            <h3 class="h5 mb-1"><?= t(['ru'=>'В доме','en'=>'In the house','de'=>'Im Haus']) ?></h3>
                            <p class="text-muted mb-0">
                                <?= t([
                                    'ru' => 'Во дворе есть парковка. В апартаменте — полная кухня, постельное бельё, полотенца, Wi-Fi. Стиральная машина — в общей прачечной.',
                                    'en' => 'There is parking in the courtyard. In the apartment — full kitchen, linens, towels, Wi-Fi. Washing machine is in the shared laundry.',
                                    'de' => 'Im Hof gibt es Parkplätze. Im Apartment — volle Küche, Bettwäsche, Handtücher, WLAN. Waschmaschine im Gemeinschaftswaschraum.'
                                ]) ?>
                            </p>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <div class="flex-shrink-0 rounded-circle bg-sand d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                            <span class="fw-semibold text-oak">4</span>
                        </div>
                        <div>
                            <h3 class="h5 mb-1"><?= t(['ru'=>'Поддержка','en'=>'Support','de'=>'Support']) ?></h3>
                            <p class="text-muted mb-0">
                                <?= t([
                                    'ru' => 'Если что-то не работает или нужна помощь — пишите в чат или на телефон из письма. Отвечаем быстро.',
                                    'en' => 'If something does not work or you need help — write to the chat or phone from the email. We reply quickly.',
                                    'de' => 'Wenn etwas nicht funktioniert oder Sie Hilfe brauchen — schreiben Sie in den Chat oder an die Telefonnummer aus der E-Mail. Wir antworten schnell.'
                                ]) ?>
                            </p>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <div class="flex-shrink-0 rounded-circle bg-sand d-flex align-items-center justify-content-center" style="width:48px;height:48px">
                            <span class="fw-semibold text-oak">5</span>
                        </div>
                        <div>
                            <h3 class="h5 mb-1"><?= t(['ru'=>'Выезд','en'=>'Check-out','de'=>'Check-out']) ?></h3>
                            <p class="text-muted mb-0">
                                <?= t([
                                    'ru' => 'Выезд тоже в любое время. Просто закройте дверь. После выезда можно оставить отзыв — мы будем рады.',
                                    'en' => 'Check-out is also at any time. Just close the door. After departure you can leave a review — we would be happy.',
                                    'de' => 'Check-out ebenfalls jederzeit. Einfach die Tür schließen. Nach der Abreise können Sie eine Bewertung hinterlassen — wir freuen uns darüber.'
                                ]) ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 p-4 bg-sand rounded">
                    <h4 class="h5 mb-2"><?= t(['ru'=>'Адрес','en'=>'Address','de'=>'Adresse']) ?></h4>
                    <p class="mb-0">
                        <?= nl2br(e(getSetting('address', 'Leithener Dorfstraße 9\n6103 Reith bei Seefeld\nTirol, Austria'))) ?>
                    </p>
                </div>

                <div class="mt-4">
                    <a href="<?= url('booking.php') ?>" class="btn btn-hero">
                        <?= t(['ru'=>'Забронировать','en'=>'Book now','de'=>'Jetzt buchen']) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="<?= url('assets/js/stay-check.js') ?>" defer></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
