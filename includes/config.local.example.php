<?php
/**
 * TOPTIME — локальные настройки сервера (продакшен).
 * Скопируйте этот файл в config.local.php (та же папка) и впишите реальные данные.
 * config.local.php НЕ попадает в git и НЕ перезаписывается при деплое.
 */

// На продакшене всегда false: прячет ошибки PHP от посетителей
// и отключает демо-вход в админку (admin/password)
define('DEBUG', false);

// Данные из панели Beget → MySQL.
// Пример ниже для аккаунта r98112hy — сверьте имена БД/пользователя со своей панелью.
define('DB_HOST', 'localhost');
define('DB_NAME', 'r98112hy_toptime');
define('DB_USER', 'r98112hy_toptime');
define('DB_PASS', 'впишите-пароль-из-панели-beget');
