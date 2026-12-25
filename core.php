<?php
declare(strict_types=1);

define('APP_ROOT', __DIR__);
define('APP_NAME', 'Озоновый слой');
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = APP_ROOT . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});
require_once APP_ROOT . '/config/db.php';
require_once APP_ROOT . '/includes/helpers.php';

set_exception_handler(static function (Throwable $e): void {
    // Не выводим SQL, путь, параметры или сведения о конфигурации пользователю.
    error_log(get_class($e) . ': ' . $e->getMessage());
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Ошибка выполнения. Подробности в журнале PHP.\n");
        exit(1);
    }
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=UTF-8');
    }
    echo 'Произошла ошибка сервера. Попробуйте позже.';
});

if (PHP_SAPI !== 'cli' && !defined('APP_NO_SESSION')) {
    App\Services\Security::start();
}
