<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/page_builder.php';
$slug = trim($_GET['slug'] ?? '');
if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) { http_response_code(404); exit('Страница не найдена'); }
$stmt = getDB()->prepare('SELECT * FROM pages WHERE slug=? AND is_active=1 LIMIT 1');
$stmt->execute([$slug]);
$page = $stmt->fetch();
if (!$page) { http_response_code(404); exit('Страница не найдена'); }
$lang = currentLang();
$pageTitle = !empty($page['meta_title']) ? $page['meta_title'] : ($page['title_' . $lang] ?? $page['title_ru']);
$pageDescription = $page['meta_description'] ?? '';
$currentPage = 'custom';
include __DIR__ . '/includes/header.php';
renderPageLayout($page['content_' . $lang] ?? $page['content_ru']);
include __DIR__ . '/includes/footer.php';
