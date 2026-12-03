<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';
requirePublishedPage('booking');

$currentPage = 'booking';
$pageTitle = t(['ru'=>'Бронирование','en'=>'Booking','de'=>'Buchung']) . ' · TOPTIME';
$pageDescription = t([
    'ru' => 'Забронируйте апартамент онлайн. Самостоятельное заселение 24/7.',
    'en' => 'Book an apartment online. Self check-in 24/7.',
    'de' => 'Apartment online buchen. Self-Check-in 24/7.'
]);

$smoobuCode = getSetting('smoobu_embed_code', '');

// Prefill from homepage widget (inn/out/adults/children) with validation.
function bookingDateParam($v): string {
    $v = is_string($v) ? trim($v) : '';
    if (!preg_match('/^\\d{4}-\\d{2}-\\d{2}$/', $v)) return '';
    [$y, $m, $d] = array_map('intval', explode('-', $v));
    return checkdate($m, $d, $y) ? $v : '';
}
$prefillInn = bookingDateParam($_GET['inn'] ?? $_GET['checkin'] ?? '');
$prefillOut = bookingDateParam($_GET['out'] ?? $_GET['checkout'] ?? '');
if ($prefillInn !== '' && $prefillOut !== '' && $prefillOut <= $prefillInn) $prefillOut = '';
$prefillAdults = min(8, max(1, (int)($_GET['adults'] ?? $_GET['guests'] ?? 2)));
$prefillChildren = min(4, max(0, (int)($_GET['children'] ?? 0)));
$prefillApartment = preg_replace('/[^a-z0-9_-]/i', '', (string)($_GET['apartment'] ?? ''));
$bookingRooms = [];
try {
    $bookingRooms = getDB()->query('SELECT * FROM rooms WHERE is_active = 1 ORDER BY sort_order, id')->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Exception $e) { $bookingRooms = []; }

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <h1 class="section-title"><?= t(['ru'=>'Бронирование','en'=>'Booking','de'=>'Buchung']) ?></h1>
                    <p class="section-subtitle mx-auto">
                        <?= t([
                            'ru' => 'Выберите даты и количество гостей. После бронирования вы получите подтверждение, инструкции по заселению и цифровой ключ.',
                            'en' => 'Select dates and number of guests. After booking you will receive confirmation, check-in instructions and a digital key.',
                            'de' => 'Wählen Sie Daten und Gästeanzahl. Nach der Buchung erhalten Sie Bestätigung, Check-in-Anweisungen und einen digitalen Schlüssel.'
                        ]) ?>
                    </p>
                </div>

                <?php if (!empty($smoobuCode)): ?>
                    <!-- Real Smoobu embed -->
                    <div class="booking-card">
                        <?= $smoobuCode ?>
                    </div>
                <?php else: ?>
                    <!-- Stub / placeholder for Smoobu -->
                    <div class="booking-card">
                        <div class="alert alert-light border mb-4">
                            <div class="d-flex align-items-start gap-3">
                                <span class="text-oak" style="font-size:1.5rem"><?= icon('info') ?></span>
                                <div>
                                    <strong><?= t(['ru'=>'Модуль бронирования Smoobu','en'=>'Smoobu Booking Module','de'=>'Smoobu Buchungsmodul']) ?></strong>
                                    <p class="mb-0 small text-muted">
                                        <?= t([
                                            'ru' => 'Здесь будет встроен официальный виджет Smoobu. Сейчас показана демонстрационная форма. После получения кода вставки от Smoobu — просто вставьте его в админке в настройках «Код Smoobu».',
                                            'en' => 'The official Smoobu widget will be embedded here. Currently a demo form is shown. After receiving the embed code from Smoobu — just paste it in the admin settings under “Smoobu code”.',
                                            'de' => 'Hier wird das offizielle Smoobu-Widget eingebettet. Derzeit wird ein Demo-Formular angezeigt. Nach Erhalt des Einbettungscodes von Smoobu — einfach im Admin unter „Smoobu-Code“ einfügen.'
                                        ]) ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <?php if ($prefillInn && $prefillOut): ?>
                        <div class="alert alert-success">
                            <?= icon('calendar', 'me-1') ?>
                            <?= t(['ru'=>'Вы выбрали:','en'=>'You selected:','de'=>'Sie haben gewählt:']) ?>
                            <strong><?= e($prefillInn) ?> → <?= e($prefillOut) ?></strong>
                            · <?= $prefillAdults ?> <?= e(adultWord($prefillAdults)) ?><?php if ($prefillChildren > 0): ?> · <?= $prefillChildren ?> <?= e(childWord($prefillChildren)) ?><?php endif; ?>
                        </div>
                        <?php endif; ?>
                        <form id="booking-stub" class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label"><?= t(['ru'=>'Заезд','en'=>'Check-in','de'=>'Anreise']) ?></label>
                                <input type="date" class="form-control" name="checkin" required value="<?= e($prefillInn) ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><?= t(['ru'=>'Выезд','en'=>'Check-out','de'=>'Abreise']) ?></label>
                                <input type="date" class="form-control" name="checkout" required value="<?= e($prefillOut) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label"><?= t(['ru'=>'Взрослые','en'=>'Adults','de'=>'Erwachsene']) ?></label>
                                <select class="form-select" name="adults">
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                    <option value="<?= $i ?>" <?= $i === $prefillAdults ? 'selected' : '' ?>><?= $i ?> <?= e(adultWord($i)) ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label"><?= t(['ru'=>'Дети','en'=>'Children','de'=>'Kinder']) ?></label>
                                <select class="form-select" name="children">
                                    <option value="0" <?= $prefillChildren === 0 ? 'selected' : '' ?>><?= e(noChildrenLabel()) ?></option>
                                    <?php for ($i = 1; $i <= 4; $i++): ?>
                                    <option value="<?= $i ?>" <?= $i === $prefillChildren ? 'selected' : '' ?>><?= $i ?> <?= e(childWord($i)) ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label"><?= t(['ru'=>'Апартамент','en'=>'Apartment','de'=>'Apartment']) ?></label>
                                <select class="form-select" name="apartment">
                                    <option value=""><?= t(['ru'=>'Любой доступный','en'=>'Any available','de'=>'Beliebig verfügbar']) ?></option>
                                    <?php if ($bookingRooms): ?>
                                        <?php foreach ($bookingRooms as $br): ?>
                                        <option value="<?= e($br['slug']) ?>" <?= $br['slug'] === $prefillApartment ? 'selected' : '' ?>><?= e(t(['ru' => $br['name_ru'], 'en' => $br['name_en'] ?? $br['name_ru']])) ?></option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="alm" <?= $prefillApartment === 'alm' ? 'selected' : '' ?>>Alm</option>
                                        <option value="gipfel" <?= $prefillApartment === 'gipfel' ? 'selected' : '' ?>>Gipfel</option>
                                        <option value="wetterstein" <?= $prefillApartment === 'wetterstein' ? 'selected' : '' ?>>Wetterstein (Sauna)</option>
                                        <option value="deluxe" <?= $prefillApartment === 'deluxe' ? 'selected' : '' ?>>Deluxe Suite</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label"><?= t(['ru'=>'Имя','en'=>'Name','de'=>'Name']) ?></label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label"><?= t(['ru'=>'Телефон','en'=>'Phone','de'=>'Telefon']) ?></label>
                                <input type="tel" class="form-control" name="phone">
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-hero w-100 py-3">
                                    <?= icon('calendar', 'me-2') ?>
                                    <?= t(['ru'=>'Проверить доступность','en'=>'Check availability','de'=>'Verfügbarkeit prüfen']) ?>
                                </button>
                            </div>
                        </form>

                        <div id="booking-result" class="mt-4 d-none">
                            <div class="alert alert-success">
                                <h5 class="alert-heading"><?= t(['ru'=>'Демо-режим','en'=>'Demo mode','de'=>'Demo-Modus']) ?></h5>
                                <p class="mb-0">
                                    <?= t([
                                        'ru' => 'Это заглушка. В реальной версии здесь появится результат поиска и кнопка оплаты через Smoobu. После интеграции с вашим аккаунтом Smoobu форма будет полностью рабочей.',
                                        'en' => 'This is a placeholder. In the real version search results and a payment button via Smoobu will appear here. After integration with your Smoobu account the form will be fully functional.',
                                        'de' => 'Dies ist ein Platzhalter. In der echten Version erscheinen hier Suchergebnisse und ein Zahlungsbutton über Smoobu. Nach Integration mit Ihrem Smoobu-Konto wird das Formular voll funktionsfähig.'
                                    ]) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="row g-4 mt-5 text-center">
                    <div class="col-md-4">
                        <span class="trust-icon text-oak"><?= icon('shield') ?></span>
                        <h6 class="mt-2"><?= t(['ru'=>'Безопасная оплата','en'=>'Secure payment','de'=>'Sichere Zahlung']) ?></h6>
                        <p class="small text-muted mb-0"><?= t(['ru'=>'Через Smoobu + Stripe / PayPal','en'=>'Via Smoobu + Stripe / PayPal','de'=>'Über Smoobu + Stripe / PayPal']) ?></p>
                    </div>
                    <div class="col-md-4">
                        <span class="trust-icon text-oak"><?= icon('phone') ?></span>
                        <h6 class="mt-2"><?= t(['ru'=>'Мобильный ключ','en'=>'Mobile key','de'=>'Mobiler Schlüssel']) ?></h6>
                        <p class="small text-muted mb-0"><?= t(['ru'=>'Инструкции на телефон','en'=>'Instructions to your phone','de'=>'Anweisungen aufs Handy']) ?></p>
                    </div>
                    <div class="col-md-4">
                        <span class="trust-icon text-oak"><?= icon('chat') ?></span>
                        <h6 class="mt-2"><?= t(['ru'=>'Поддержка 24/7','en'=>'Support 24/7','de'=>'Support 24/7']) ?></h6>
                        <p class="small text-muted mb-0"><?= t(['ru'=>'Сообщения и помощь онлайн','en'=>'Messages and online help','de'=>'Nachrichten und Online-Hilfe']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('booking-stub')?.addEventListener('submit', function(e) {
    e.preventDefault();
    document.getElementById('booking-result').classList.remove('d-none');
    document.getElementById('booking-result').scrollIntoView({behavior: 'smooth', block: 'center'});
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
