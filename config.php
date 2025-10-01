<?php

// Конфигурация базы данных
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'password');
define('DB_NAME', 'user_orders_db');
define('DB_CHARSET', 'utf8mb4');

// Настройки приложения
define('APP_DEBUG', true);
define('APP_URL', 'http://localhost/user-orders-app');

// Автозагрузка классов
spl_autoload_register(function ($class_name) {
    $file = __DIR__ . '/includes/' . $class_name . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Обработка ошибок
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>