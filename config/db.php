<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $local = is_file(__DIR__ . '/local.php') ? require __DIR__ . '/local.php' : [];
    if (!is_array($local)) {
        throw new RuntimeException('Invalid local database configuration');
    }
    $setting = static function (string $env, string $key, mixed $default) use ($local): mixed {
        $value = getenv($env);
        return $value !== false ? $value : ($local[$key] ?? $default);
    };
    $host = (string) $setting('DB_HOST', 'host', 'MySQL-8.0');
    $port = (int) $setting('DB_PORT', 'port', 3306);
    $name = (string) $setting('DB_NAME', 'database', 'shop_db');
    $user = (string) $setting('DB_USER', 'user', 'shop_app');
    $pass = (string) $setting('DB_PASSWORD', 'password', '');

    if ($user === '' || strtolower($user) === 'root' || $pass === '' || $pass === 'REPLACE_WITH_YOUR_UNIQUE_PASSWORD') {
        throw new RuntimeException('Configure a dedicated database account with a password');
    }
    if (!preg_match('/^[a-zA-Z0-9_]+$/D', $name) || !preg_match('/^[a-zA-Z0-9_.:-]+$/D', $host) || $port < 1 || $port > 65535) {
        throw new RuntimeException('Invalid database connection settings');
    }
    $pdo = new PDO("mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
