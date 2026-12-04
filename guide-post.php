<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_status.php';
requirePublishedPage('guide');

$slug = trim($_GET['slug'] ?? '');
if ($slug === '') {
    header('Location: ' . url('guide.php'));
    exit;
}

$post = null;
try {
    $stmt = getDB()->prepare('SELECT * FROM posts WHERE slug = ? AND is_published = 1 LIMIT 1');
    $stmt->execute([$slug]);
    $post = $stmt->fetch();
} catch (Exception $e) {
    $post = null;
}

if (!$post) {
    // fallback
    $fallback = [
        'via-claudia-augusta' => [
            'slug' => 'via-claudia-augusta',
            'title_ru' => 'Via Claudia Augusta — римская дорога под окном',
            'excerpt_ru' => 'Древняя римская дорога от Адриатики до Аугсбурга проходит прямо через наш регион.',
            'content_ru' => '<p>Летом здесь гоняют велосипедисты со всей Европы. Маршрут длиной почти 700 км — один из самых красивых веломаршрутов Альп.</p><p>От дома до трассы — считанные минуты. Можно взять велосипед напрокат в Зеефельде или привезти свой.</p>',
            'category' => 'guide',
        ],
        'skiing-nearby' => [
            'slug' => 'skiing-nearby',
            'title_ru' => 'Лыжи рядом, но не у порога',
            'excerpt_ru' => '20 минут — и вы на трассах Зеефельда и окрестностей. Более 600 км подготовленных трасс.',
            'content_ru' => '<p>Reith bei Seefeld — идеальная точка: тихое проживание + быстрый доступ к большим лыжным регионам.</p><p>Прямого выхода на подъёмник нет — зато нет и шума и толп у дома.</p>',
            'category' => 'guide',
        ],
        'hiking-paths' => [
            'slug' => 'hiking-paths',
            'title_ru' => 'Пешие маршруты над Зеефельдом',
            'excerpt_ru' => 'От лёгких прогулок до серьёзных восхождений — всё начинается прямо от дома.',
            'content_ru' => '<p>Карвендель, Веттерштайн, озёра и альпийские луга. Мы подготовим для вас подробные GPX и описания.</p>',
            'category' => 'guide',
        ],
    ];
    $post = $fallback[$slug] ?? null;
}

if (!$post) {
    header('Location: ' . url('guide.php'));
    exit;
}

$currentPage = 'guide';
$inlinePageKey = 'guide-post-' . $slug;
$guideLang = currentLang();
$postTitle = ($guideLang === 'en' && !empty($post['title_en'])) ? $post['title_en'] : $post['title_ru'];
$postExcerpt = ($guideLang === 'en' && !empty($post['excerpt_en'])) ? $post['excerpt_en'] : ($post['excerpt_ru'] ?? '');
$postContent = ($guideLang === 'en' && !empty($post['content_en'])) ? $post['content_en'] : ($post['content_ru'] ?? '');
$pageTitle = e($postTitle) . ' · TOPTIME';
$pageDescription = $postExcerpt;

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url() ?>"><?= t(['ru'=>'Главная','en'=>'Home','de'=>'Start']) ?></a></li>
                <li class="breadcrumb-item"><a href="<?= url('guide.php') ?>"><?= t(['ru'=>'Путеводитель','en'=>'Guide','de'=>'Reiseführer']) ?></a></li>
                <li class="breadcrumb-item active"><?= e($post['title_ru']) ?></li>
            </ol>
        </nav>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <p class="text-oak text-uppercase small tracking-widest mb-2">
                    <?= e(guideCategoryLabel($post['category'] ?? 'guide')) ?>
                </p>
                <h1 class="section-title mb-3"><?= e($post['title_ru']) ?></h1>
                <?php if (!empty($post['excerpt_ru'])): ?>
                <p class="lead text-muted mb-4"><?= e($post['excerpt_ru']) ?></p>
                <?php endif; ?>

                <?php
                $postFallbackImg = [
                    'skiing-nearby' => 'ski.jpg',
                    'hiking-paths' => 'hike.jpg',
                    'via-claudia-augusta' => 'cycle.jpg',
                    'seefeld-nearby' => 'seefeld.jpg',
                ];
                $postHero = '';
                if (!empty($post['main_image'])) $postHero = mediaUrl($post['main_image']);
                elseif (isset($postFallbackImg[$post['slug'] ?? ''])) $postHero = url('assets/img/guide/' . $postFallbackImg[$post['slug']]);
                ?>
                <?php if ($postHero): ?>
                <img src="<?= e($postHero) ?>" alt="<?= e($postTitle) ?>" class="rounded w-100 mb-5" style="aspect-ratio:16/9;object-fit:cover;min-height:280px">
                <?php else: ?>
                <div class="img-placeholder rounded mb-5" style="aspect-ratio:16/9;min-height:280px">
                    <span><?= e($postTitle) ?></span>
                </div>
                <?php endif; ?>

                <div class="content-body">
                    <?php
                    $content = $post['content_ru'] ?? '';
                    // allow basic HTML from admin
                    echo $content;
                    ?>
                </div>

                <div class="mt-5 pt-4 border-top">
                    <a href="<?= url('guide.php') ?>" class="btn btn-outline-dark">
                        <?= icon('arrow-left', 'me-1') ?><?= t(['ru'=>'Все статьи','en'=>'All articles','de'=>'Alle Artikel']) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
