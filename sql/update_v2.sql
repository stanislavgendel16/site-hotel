-- TOPTIME update v2: blocks + media improvements
-- Можно выполнить через phpMyAdmin или install_update.php

SET NAMES utf8mb4;

-- Блоки страниц (визуальный редактор)
CREATE TABLE IF NOT EXISTS `blocks` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `page` varchar(50) NOT NULL COMMENT 'home, stay, services, contacts...',
  `block_key` varchar(80) NOT NULL,
  `title_ru` varchar(255) DEFAULT NULL,
  `title_en` varchar(255) DEFAULT NULL,
  `content_ru` longtext,
  `content_en` longtext,
  `image` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `link_text_ru` varchar(100) DEFAULT NULL,
  `sort_order` int DEFAULT 0,
  `is_visible` tinyint(1) DEFAULT 1,
  `block_type` varchar(40) DEFAULT 'text' COMMENT 'text, hero, features, cta, gallery, html',
  `settings` json DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `page_sort` (`page`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Начальные блоки главной
INSERT INTO `blocks` (`page`, `block_key`, `title_ru`, `content_ru`, `sort_order`, `is_visible`, `block_type`) VALUES
('home', 'hero_title', 'Заголовок hero', 'Апартаменты<br>в сердце Тироля', 10, 1, 'text'),
('home', 'hero_lead', 'Подзаголовок hero', 'Десять современных апартаментов с полной кухней. Самостоятельное заселение в любое время.', 20, 1, 'text'),
('home', 'features', 'Преимущества', '', 30, 1, 'features'),
('home', 'featured_rooms', 'Избранные апартаменты', 'Десять одинаково комфортных апартаментов. Отличаются площадью и планировкой.', 40, 1, 'text'),
('home', 'guide_teaser', 'Путеводитель на главной', 'Маршруты, озёра, трассы и римская дорога.', 50, 1, 'text'),
('home', 'cta', 'Призыв к бронированию', 'Готовы к поездке?', 60, 1, 'cta'),
('stay', 'intro', 'Вступление — Заезд', 'Мы работаем без ресепшена. Всё происходит онлайн и через телефон.', 10, 1, 'text'),
('services', 'intro', 'Вступление — Услуги', 'Всё, что нужно для комфортного самостоятельного проживания.', 10, 1, 'text'),
('contacts', 'intro', 'Вступление — Контакты', 'Мы работаем без ресепшена. Все вопросы — через email, телефон или сообщения.', 10, 1, 'text');

-- Расширяем media если нужно
ALTER TABLE `media`
  ADD COLUMN IF NOT EXISTS `entity_type` varchar(40) DEFAULT NULL COMMENT 'room, post, block, general',
  ADD COLUMN IF NOT EXISTS `entity_id` int unsigned DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `sort_order` int DEFAULT 0;
