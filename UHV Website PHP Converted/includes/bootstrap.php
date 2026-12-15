<?php
declare(strict_types=1);

date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'Asia/Kolkata');
$appEnv = getenv('APP_ENV') ?: 'production';
ini_set('display_errors', $appEnv === 'development' ? '1' : '0');
ini_set('log_errors', '1');
$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim(trim($value), "\"'");
        if ($key !== '' && getenv($key) === false) putenv($key . '=' . $value);
    }
}

define('APP_ROOT', dirname(__DIR__));
define('BASE_URL', rtrim((string)(getenv('APP_BASE_URL') ?: ''), '/'));
define('UPLOAD_MAX_BYTES', max(1024, (int)(getenv('UPLOAD_MAX_BYTES') ?: 10485760)));

ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');
session_set_cookie_params([
    'httponly' => true,
    'secure' => filter_var(getenv('SESSION_SECURE_COOKIE') ?: '0', FILTER_VALIDATE_BOOLEAN),
    'samesite' => 'Lax',
]);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/template.php';
