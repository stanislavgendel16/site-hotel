-- TOPTIME Holiday Apartments - Database Schema for Beget (MySQL)
-- Создайте БД в панели Beget и импортируйте этот файл

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Пользователи админки
CREATE TABLE IF NOT EXISTS `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Настройки сайта
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Номера / апартаменты
CREATE TABLE IF NOT EXISTS `rooms` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(100) NOT NULL,
  `name_ru` varchar(150) NOT NULL,
  `name_en` varchar(150) DEFAULT NULL,
  `name_de` varchar(150) DEFAULT NULL,
  `short_desc_ru` text,
  `short_desc_en` text,
  `full_desc_ru` longtext,
  `full_desc_en` longtext,
  `area` decimal(5,1) DEFAULT NULL COMMENT 'м²',
  `bedrooms` tinyint unsigned DEFAULT 1,
  `bathrooms` tinyint unsigned DEFAULT 1,
  `beds` tinyint unsigned DEFAULT NULL COMMENT 'спальных мест',
  `max_guests` tinyint unsigned DEFAULT 2,
  `floor` tinyint DEFAULT NULL,
  `has_sauna` tinyint(1) DEFAULT 0,
  `has_balcony` tinyint(1) DEFAULT 0,
  `amenities` json DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `gallery` json DEFAULT NULL,
  `price_from` decimal(10,2) DEFAULT NULL,
  `sort_order` int DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `is_featured` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Страницы / блоки контента
CREATE TABLE IF NOT EXISTS `pages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(100) NOT NULL,
  `title_ru` varchar(200) NOT NULL,
  `title_en` varchar(200) DEFAULT NULL,
  `content_ru` longtext,
  `content_en` longtext,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` text,
  `is_active` tinyint(1) DEFAULT 1,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Блог / Путеводитель
CREATE TABLE IF NOT EXISTS `posts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `slug` varchar(150) NOT NULL,
  `title_ru` varchar(255) NOT NULL,
  `title_en` varchar(255) DEFAULT NULL,
  `excerpt_ru` text,
  `excerpt_en` text,
  `content_ru` longtext,
  `content_en` longtext,
  `main_image` varchar(255) DEFAULT NULL,
  `gallery` json DEFAULT NULL,
  `category` varchar(50) DEFAULT 'guide',
  `is_published` tinyint(1) DEFAULT 0,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Отзывы
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `author_name` varchar(100) NOT NULL,
  `author_country` varchar(50) DEFAULT NULL,
  `rating` tinyint unsigned DEFAULT 5,
  `text_ru` text,
  `text_en` text,
  `source` varchar(50) DEFAULT 'website',
  `is_published` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Медиафайлы
CREATE TABLE IF NOT EXISTS `media` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL,
  `original_name` varchar(255) DEFAULT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `size` int unsigned DEFAULT NULL,
  `alt_ru` varchar(255) DEFAULT NULL,
  `alt_en` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Начальные данные
INSERT INTO `users` (`username`, `password`, `email`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@toptime.at'); -- password: password

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name', 'TOPTIME Holiday Apartments'),
('site_tagline_ru', 'Апартаменты самозаселения в Тироле'),
('site_tagline_en', 'Self check-in apartments in Tyrol'),
('address', 'Leithener Dorfstraße 9, 6103 Reith bei Seefeld, Tirol, Austria'),
('phone', '+43 XXX XXXXXXX'),
('email', 'info@toptime.at'),
('smoobu_embed_code', ''),
('games_room_enabled', '0'),
('default_lang', 'ru');

INSERT INTO `pages` (`slug`, `title_ru`, `title_en`, `content_ru`, `content_en`) VALUES
('home_hero', 'Главный экран', 'Hero', 
'<h1>TOPTIME Holiday Apartments</h1><p>Самостоятельное заселение 24/7 в сердце Тироля. 10 современных апартаментов в тихом районе Reith bei Seefeld.</p>',
'<h1>TOPTIME Holiday Apartments</h1><p>Self check-in 24/7 in the heart of Tyrol. 10 modern apartments in quiet Reith bei Seefeld.</p>'),
('about', 'О нас', 'About',
'<p>Бесконтактный отель нового поколения. Нет ресепшена — всё через интернет и мобильный телефон. Бронирование, оплата, получение ключей, сопровождение и выезд — полностью онлайн.</p>',
'<p>A new generation contactless hotel. No reception — everything via internet and mobile. Booking, payment, key collection, support and checkout — fully online.</p>');

INSERT INTO `rooms` (`slug`, `name_ru`, `name_en`, `short_desc_ru`, `area`, `bedrooms`, `bathrooms`, `beds`, `max_guests`, `floor`, `has_sauna`, `amenities`, `price_from`, `sort_order`, `is_active`, `is_featured`) VALUES
('alm', 'Alm', 'Alm', 'Уютный апартамент с видом на горы', 45.0, 1, 1, 3, 3, 1, 0, '["kitchen","wifi","dishwasher","coffee","tv","balcony"]', 120.00, 1, 1, 1),
('gipfel', 'Gipfel', 'Gipfel', 'Просторный апартамент на верхнем этаже', 55.0, 1, 1, 4, 4, 2, 0, '["kitchen","wifi","dishwasher","coffee","tv","balcony"]', 140.00, 2, 1, 1),
('karwendel', 'Karwendel', 'Karwendel', 'Светлый апартамент с большой гостиной', 52.0, 1, 1, 3, 4, 1, 0, '["kitchen","wifi","dishwasher","coffee","tv"]', 135.00, 3, 1, 0),
('kiefer', 'Kiefer', 'Kiefer', 'Компактный и функциональный', 42.0, 1, 1, 2, 3, 0, 0, '["kitchen","wifi","dishwasher","coffee","tv"]', 110.00, 4, 1, 0),
('laerche', 'Lärche', 'Lärche', 'Тёплый деревянный интерьер', 48.0, 1, 1, 3, 3, 1, 0, '["kitchen","wifi","dishwasher","coffee","tv","balcony"]', 125.00, 5, 1, 0),
('rosshuette', 'Rosshütte', 'Rosshütte', 'С видом на долину', 50.0, 1, 1, 4, 4, 2, 0, '["kitchen","wifi","dishwasher","coffee","tv","balcony"]', 130.00, 6, 1, 0),
('wetterstein', 'Wetterstein', 'Wetterstein', 'Премиум с сауной', 75.0, 2, 3, 6, 6, 2, 1, '["kitchen","wifi","dishwasher","coffee","tv","sauna","balcony"]', 220.00, 7, 1, 1),
('wildsee', 'Wildsee', 'Wildsee', 'Семейный апартамент', 58.0, 2, 1, 5, 5, 1, 0, '["kitchen","wifi","dishwasher","coffee","tv"]', 155.00, 8, 1, 0),
('zirbe', 'Zirbe', 'Zirbe', 'Аромат цедры, спокойствие', 46.0, 1, 1, 2, 3, 0, 0, '["kitchen","wifi","dishwasher","coffee","tv"]', 118.00, 9, 1, 0),
('deluxe', 'Deluxe Suite', 'Deluxe Suite', 'Люкс: 2 спальни, 3 санузла, сауна', 85.0, 2, 3, 6, 6, 2, 1, '["kitchen","wifi","dishwasher","coffee","tv","sauna","balcony","washer"]', 280.00, 10, 1, 1),
('alpenrose', 'Alpenrose', 'Alpenrose', 'С видом на цветущие луга и горы', 54.0, 2, 1, 4, 4, 1, 0, '["kitchen","wifi","dishwasher","coffee","tv","balcony"]', 145.00, 11, 1, 0);

INSERT INTO `posts` (`slug`, `title_ru`, `title_en`, `excerpt_ru`, `content_ru`, `category`, `is_published`, `published_at`) VALUES
('via-claudia-augusta', 'Via Claudia Augusta — римская дорога под окном', 'Via Claudia Augusta', 
'Древняя римская дорога от Адриатики до Аугсбурга проходит прямо через наш регион.',
'<p>Летом здесь гоняют велосипедисты со всей Европы. Маршрут длиной почти 700 км — один из самых красивых веломаршрутов Альп.</p>',
'guide', 1, NOW()),
('skiing-nearby', 'Лыжи рядом, но не у порога', 'Skiing nearby',
'20 минут — и вы на трассах Зеефельда и окрестностей. Более 600 км подготовленных трасс.',
'<p>Reith bei Seefeld — идеальная точка: тихое проживание + быстрый доступ к большим лыжным регионам.</p>',
'guide', 1, NOW()),
('hiking-paths', 'Пешие маршруты над Зеефельдом', 'Hiking paths',
'От лёгких прогулок до серьёзных восхождений — всё начинается прямо от дома.',
'<p>Карвендель, Веттерштайн, озёра и альпийские луга. Мы подготовим для вас подробные GPX и описания.</p>',
'guide', 1, NOW());

SET FOREIGN_KEY_CHECKS = 1;
