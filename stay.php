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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
