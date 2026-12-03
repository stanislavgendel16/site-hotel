<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';
requirePublishedPage('services');
$currentPage = 'services';
$pageTitle = t(['ru'=>'Услуги','en'=>'Services','de'=>'Service']) . ' · TOPTIME';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="mb-5">
            <h1 class="section-title"><?= t(['ru'=>'Услуги','en'=>'Services','de'=>'Service']) ?></h1>
            <p class="section-subtitle">
                <?= t([
                    'ru' => 'Всё, что нужно для комфортного самостоятельного проживания. Питание — в соседних кафе и ресторанах (позже появится страница ресторана).',
                    'en' => 'Everything you need for comfortable self-catering. Food — in nearby cafés and restaurants (restaurant page coming later).',
                    'de' => 'Alles für komfortables Selbstversorger-Wohnen. Essen — in nahen Cafés und Restaurants (Restaurantseite kommt später).'
                ]) ?>
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-box bg-white border h-100 rounded">
                    <div class="feature-icon"><i class="bi bi-wifi"></i></div>
                    <h4 class="h5">Wi-Fi</h4>
                    <p class="small text-muted mb-0"><?= t(['ru'=>'Быстрый интернет во всех апартаментах','en'=>'Fast internet in all apartments','de'=>'Schnelles Internet in allen Apartments']) ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box bg-white border h-100 rounded">
                    <div class="feature-icon"><i class="bi bi-cup-hot"></i></div>
                    <h4 class="h5"><?= t(['ru'=>'Кухня','en'=>'Kitchen','de'=>'Küche']) ?></h4>
                    <p class="small text-muted mb-0"><?= t(['ru'=>'Полный набор техники и посуды','en'=>'Full set of appliances and dishes','de'=>'Vollständige Ausstattung und Geschirr']) ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box bg-white border h-100 rounded">
                    <div class="feature-icon"><i class="bi bi-droplet"></i></div>
                    <h4 class="h5"><?= t(['ru'=>'Прачечная','en'=>'Laundry','de'=>'Waschraum']) ?></h4>
                    <p class="small text-muted mb-0"><?= t(['ru'=>'Общая прачечная в доме','en'=>'Shared laundry in the house','de'=>'Gemeinschaftswaschraum im Haus']) ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box bg-white border h-100 rounded">
                    <div class="feature-icon"><i class="bi bi-key"></i></div>
                    <h4 class="h5"><?= t(['ru'=>'Самозаселение','en'=>'Self check-in','de'=>'Self-Check-in']) ?></h4>
                    <p class="small text-muted mb-0"><?= t(['ru'=>'24 часа, без ресепшена','en'=>'24 hours, no reception','de'=>'24 Stunden, kein Empfang']) ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box bg-white border h-100 rounded">
                    <div class="feature-icon"><i class="bi bi-snow"></i></div>
                    <h4 class="h5"><?= t(['ru'=>'Парковка','en'=>'Parking','de'=>'Parkplatz']) ?></h4>
                    <p class="small text-muted mb-0"><?= t(['ru'=>'Места для гостей (уточняется)','en'=>'Guest parking (to be confirmed)','de'=>'Gästeparkplätze (noch zu bestätigen)']) ?></p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box bg-white border h-100 rounded">
                    <div class="feature-icon"><i class="bi bi-controller"></i></div>
                    <h4 class="h5"><?= t(['ru'=>'Игровая','en'=>'Games room','de'=>'Spielzimmer']) ?></h4>
                    <p class="small text-muted mb-0"><?= t(['ru'=>'150–170 м², настольные и VR-игры (скоро)','en'=>'150–170 m², board & VR games (coming soon)','de'=>'150–170 m², Brett- & VR-Spiele (bald)']) ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
