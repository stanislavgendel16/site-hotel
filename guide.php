<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';
requirePublishedPage('guide');
$currentPage = 'guide';
$pageTitle = t(['ru'=>'Путеводитель','en'=>'Guide','de'=>'Reiseführer']) . ' · TOPTIME';

$posts = [];
try {
    $stmt = getDB()->query('SELECT * FROM posts WHERE is_published = 1 ORDER BY published_at DESC');
    $posts = $stmt->fetchAll();
} catch (Exception $e) {
    $posts = [
        ['slug'=>'skiing-nearby','title_ru'=>'Лыжи рядом, но не у порога','excerpt_ru'=>'20 минут — и вы на трассах Зеефельда. Более 600 км подготовленных трасс.','category'=>'Зима'],
        ['slug'=>'hiking-paths','title_ru'=>'Тропы над Зеефельдом','excerpt_ru'=>'От лёгких прогулок до серьёзных восхождений — всё начинается прямо от дома.','category'=>'Тропы'],
        ['slug'=>'via-claudia-augusta','title_ru'=>'Via Claudia Augusta','excerpt_ru'=>'Старая римская дорога от Адриатики к Аугсбургу проходит этим краем Тироля.','category'=>'Вело'],
    ];
}

$totalPosts = count($posts);
$perPage = 6;
$pages = max(1, (int)ceil($totalPosts / $perPage));
$page = min($pages, max(1, (int)($_GET['page'] ?? 1)));
$posts = array_slice($posts, ($page - 1) * $perPage, $perPage);
$guideFallbackImg = [
    'skiing-nearby' => 'ski.jpg',
    'hiking-paths' => 'hike.jpg',
    'via-claudia-augusta' => 'cycle.jpg',
    'seefeld-nearby' => 'seefeld.jpg',
];

require_once __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="mb-5">
            <p class="text-oak text-uppercase small tracking-widest mb-2" data-inline-key="guide-kicker"><?= t(['ru'=>'Путеводитель','en'=>'Guide','de'=>'Reiseführer']) ?></p>
            <h1 class="section-title" data-inline-key="guide-h1">
                <?= t(['ru'=>'Куда отсюда имеет смысл ехать.','en'=>'Where it makes sense to go from here.','de'=>'Wohin es sich von hier aus lohnt.']) ?>
            </h1>
            <p class="section-subtitle" data-inline-key="guide-sub">
                <?= t([
                    'ru' => 'Маршруты от порога дома: что рядом, сколько ехать и в какой сезон лучше. Пишем только о том, что прошли и проверили сами.',
                    'en' => 'Routes from our doorstep: what is nearby, how long it takes and which season fits best. We only write about what we have walked and checked ourselves.',
                    'de' => 'Touren ab unserer Haustür: was in der Nähe liegt, wie lange es dauert und welche Saison passt. Wir schreiben nur über Wege, die wir selbst gegangen sind.'
                ]) ?>
            </p>
            <p class="text-muted small mb-0">
                <?= t(['ru'=>'Статей в гиде','en'=>'Articles in the guide','de'=>'Artikel im Guide']) ?>: <?= $totalPosts ?>
            </p>
        </div>

        <div class="row g-0" data-no-inline-edit title="Статьи правятся в Админка → Путеводитель">
            <?php foreach ($posts as $i => $post): ?>
            <?php
            $listTitle = (currentLang() === 'en' && !empty($post['title_en'])) ? $post['title_en'] : $post['title_ru'];
            $listExcerpt = (currentLang() === 'en' && !empty($post['excerpt_en'])) ? $post['excerpt_en'] : ($post['excerpt_ru'] ?? '');
            ?>
            <div class="col-12">
                <a href="<?= url('guide-post.php?slug=' . urlencode($post['slug'])) ?>" class="text-decoration-none text-dark d-block border-top py-4 py-md-5">
                    <div class="row align-items-center g-4 <?= $i % 2 === 1 ? 'flex-md-row-reverse' : '' ?>">
                        <div class="col-md-6">
                            <?php if (!empty($post['main_image'])): ?>
                            <img src="<?= e(mediaUrl($post['main_image'])) ?>" alt="<?= e($listTitle) ?>" class="rounded w-100" style="aspect-ratio:16/10;object-fit:cover;min-height:220px" loading="lazy">
                            <?php elseif (isset($guideFallbackImg[$post['slug'] ?? ''])): ?>
                            <img src="<?= e(url('assets/img/guide/' . $guideFallbackImg[$post['slug']])) ?>" alt="<?= e($listTitle) ?>" class="rounded w-100" style="aspect-ratio:16/10;object-fit:cover;min-height:220px" loading="lazy">
                            <?php else: ?>
                            <div class="img-placeholder rounded" style="aspect-ratio:16/10;min-height:220px">
                                <span><?= e(mb_substr($listTitle, 0, 24)) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <?php if (!empty($post['category'])): ?>
                            <p class="text-oak text-uppercase small tracking-widest mb-2"><?= e(guideCategoryLabel($post['category'] ?? '')) ?></p>
                            <?php endif; ?>
                            <h2 class="font-display h2 mb-3"><?= e($listTitle) ?></h2>
                            <p class="text-muted mb-3"><?= e($listExcerpt) ?></p>
                            <span class="text-oak"><?= t(['ru'=>'Читать','en'=>'Read','de'=>'Lesen']) ?> <?= icon('arrow-right', 'ms-1') ?></span>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if ($pages > 1): ?>
        <nav class="guide-pagination mt-5" aria-label="<?= e(t(['ru'=>'Страницы гида','en'=>'Guide pages','de'=>'Guide-Seiten'])) ?>">
            <?php if ($page > 1): ?>
            <a class="btn btn-outline-dark btn-sm" href="<?= e(url('guide.php?page=' . ($page - 1))) ?>"><?= icon('arrow-left', 'me-1') ?><?= t(['ru'=>'Назад','en'=>'Prev','de'=>'Zurück']) ?></a>
            <?php endif; ?>
            <?php for ($pg = 1; $pg <= $pages; $pg++): ?>
            <a class="btn btn-sm <?= $pg === $page ? 'btn-dark' : 'btn-outline-dark' ?>" href="<?= e(url('guide.php?page=' . $pg)) ?>"><?= $pg ?></a>
            <?php endfor; ?>
            <?php if ($page < $pages): ?>
            <a class="btn btn-outline-dark btn-sm" href="<?= e(url('guide.php?page=' . ($page + 1))) ?>"><?= t(['ru'=>'Далее','en'=>'Next','de'=>'Weiter']) ?><?= icon('arrow-right', 'ms-1') ?></a>
            <?php endif; ?>
        </nav>
        <?php endif; ?>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
