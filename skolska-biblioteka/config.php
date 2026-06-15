<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'skolska_biblioteka');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'Školska Biblioteka');
define('APP_URL', 'http://localhost/skolska-biblioteka');

spl_autoload_register(function ($class) {
    $file = __DIR__ . '/classes/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
