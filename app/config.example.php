<?php



declare(strict_types=1);

date_default_timezone_set('America/Bahia');

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_name('salonaria_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

define('APP_NAME', 'Salonaria Express');
define('APP_VERSION', '0.1.2');
define('APP_TIMEZONE', 'America/Bahia');

define('DB_HOST', 'localhost');
define('DB_NAME', 'SEU_BANCO');
define('DB_USER', 'SEU_USUARIO');
define('DB_PASS', 'SUA_SENHA');

define('APP_ROOT', dirname(__DIR__));
define('PUBLIC_ROOT', APP_ROOT . '/public');

define('DEFAULT_EMPRESA_ID', 1);



define('BASE_URL', rtrim((string)(getenv('BASE_URL') ?: ''), '/'));
