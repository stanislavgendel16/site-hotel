<?php
require_once __DIR__ . '/includes/config.php';
$currentPage = 'rules';
$pageTitle = t(['ru'=>'Правила проживания','en'=>'House rules','de'=>'Hausordnung']) . ' · ' . getSetting('site_name', 'TOPTIME');
$pageDescription = 'Hausordnung / House rules TOPTIME Holiday Apartments.';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= e(url()) ?>"><?= e(t(['ru'=>'Главная','en'=>'Home','de'=>'Startseite'])) ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= e(t(['ru'=>'Правила проживания','en'=>'House rules','de'=>'Hausordnung'])) ?></li>
                    </ol>
                </nav>
                <h1 class="section-title mb-4"><?= e(t(['ru'=>'Правила проживания','en'=>'House rules','de'=>'Hausordnung'])) ?></h1>
                <div class="content-page">
                    <p class="text-muted small">Шаблон — адаптируйте под ваш объект. Текст можно править прямо на странице через визуальный редактор.</p>
                    <h2 class="h5 mt-4"><?= e(t(['ru'=>'Заезд и выезд','en'=>'Check-in & check-out','de'=>'Check-in & Check-out'])) ?></h2>
                    <p><?= e(t([
                        'ru' => 'Заезд с 15:00 — самостоятельно, в любое время суток по коду из письма. Выезд до 10:00. Ранний заезд и поздний выезд — по запросу и при наличии возможности.',
                        'en' => 'Check-in from 3pm — self-service, any time with the code from your email. Check-out until 10am. Early check-in and late check-out on request, subject to availability.',
                        'de' => 'Check-in ab 15:00 Uhr — kontaktlos, jederzeit mit dem Code aus Ihrer E-Mail. Check-out bis 10:00 Uhr. Früher Check-in und später Check-out auf Anfrage und nach Verfügbarkeit.'
                    ])) ?></p>
                    <h2 class="h5 mt-4"><?= e(t(['ru'=>'Тишина','en'=>'Quiet hours','de'=>'Ruhezeiten'])) ?></h2>
                    <p><?= e(t([
                        'ru' => 'Ночная тишина с 22:00 до 07:00. Вечеринки и громкая музыка запрещены — дом находится в тихом жилом районе.',
                        'en' => 'Night quiet hours from 10pm to 7am. Parties and loud music are not allowed — the house is in a quiet residential area.',
                        'de' => 'Nachtruhe von 22:00 bis 07:00 Uhr. Partys und laute Musik sind nicht gestattet — das Haus liegt in einer ruhigen Wohngegend.'
                    ])) ?></p>
                    <h2 class="h5 mt-4"><?= e(t(['ru'=>'Курение, животные, безопасность','en'=>'Smoking, pets, safety','de'=>'Rauchen, Tiere, Sicherheit'])) ?></h2>
                    <p><?= e(t([
                        'ru' => 'Курение в апартаментах запрещено (штраф за уборку — от €150). Проживание с животными — только по согласованию. Не оставляйте детей без присмотра, закрывайте окна при выходе.',
                        'en' => 'Smoking inside the apartments is prohibited (cleaning fee from €150). Pets only by prior agreement. Do not leave children unattended; close windows when leaving.',
                        'de' => 'Rauchen in den Apartments ist verboten (Reinigungsgebühr ab €150). Haustiere nur nach vorheriger Absprache. Lassen Sie Kinder nicht unbeaufsichtigt und schließen Sie die Fenster beim Verlassen.'
                    ])) ?></p>
                    <h2 class="h5 mt-4"><?= e(t(['ru'=>'Кухня, мусор, ущерб','en'=>'Kitchen, waste, damages','de'=>'Küche, Müll, Schäden'])) ?></h2>
                    <p><?= e(t([
                        'ru' => 'Посуду оставляйте чистой или загруженной в посудомойку. Мусор сортируйте по контейнерам во дворе. О повреждениях сообщайте сразу — ущерб возмещается по факту.',
                        'en' => 'Please leave dishes clean or loaded in the dishwasher. Sort waste into the courtyard bins. Report any damage immediately — it will be charged at cost.',
                        'de' => 'Bitte Geschirr sauber oder im Geschirrspüler hinterlassen. Müll in die Hofbehälter trennen. Schäden bitte sofort melden — sie werden nach Aufwand berechnet.'
                    ])) ?></p>
                    <h2 class="h5 mt-4"><?= e(t(['ru'=>'Экстренная связь','en'=>'Emergency contact','de'=>'Notfallkontakt'])) ?></h2>
                    <p><?= e(t(['ru'=>'Экстренные службы Австрии: 144 (скорая), 122 (пожарные), 133 (полиция). Связь с нами: ','en'=>'Austrian emergency numbers: 144 (ambulance), 122 (fire), 133 (police). Reach us: ','de'=>'Österreichische Notrufnummern: 144 (Rettung), 122 (Feuerwehr), 133 (Polizei). Kontakt zu uns: '])) ?><a href="mailto:<?= e(getSetting('email', 'info@toptime.at')) ?>"><?= e(getSetting('email', 'info@toptime.at')) ?></a><?php if (getSetting('phone')): ?>, <?= e(getSetting('phone')) ?><?php endif; ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
