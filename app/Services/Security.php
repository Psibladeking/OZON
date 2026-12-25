<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;

final class Security
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $secure = !empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
            ini_set('session.use_strict_mode', '1');
            ini_set('session.use_only_cookies', '1');
            ini_set('session.use_trans_sid', '0');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header("Content-Security-Policy: default-src 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'none'; form-action 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:");
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Cache-Control: no-store');
    }

    public static function csrfToken(): string
    {
        if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function requirePost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Allow: POST');
            self::abort(405, 'Используйте POST.');
        }
    }

    public static function verifyCsrf(): void
    {
        $expected = $_SESSION['csrf_token'] ?? null;
        $actual = $_POST['csrf_token'] ?? null;
        if (!is_string($expected) || !is_string($actual) || !hash_equals($expected, $actual)) {
            self::abort(403, 'Запрос не прошёл проверку безопасности. Обновите страницу.');
        }
    }

    public static function requirePostCsrf(): void
    {
        self::requirePost();
        self::verifyCsrf();
    }

    public static function login(User $user, int $id): void
    {
        if (!session_regenerate_id(true)) {
            self::abort(500, 'Не удалось создать защищённую сессию.');
        }
        $_SESSION['auth_version'] = $user->getAuthVersion();
        $_SESSION['user_id'] = $id;
        $_SESSION['user_name'] = $user->getName();
        $_SESSION['user_role'] = $user->getRole();
        unset($_SESSION['csrf_token']);
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $options = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 3600,
                'path' => $options['path'],
                'domain' => $options['domain'],
                'secure' => $options['secure'],
                'httponly' => $options['httponly'],
                'samesite' => $options['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
    }

    public static function requireUser(UserRepository $repo): User
    {
        $id = $_SESSION['user_id'] ?? null;
        if (!is_int($id) || $id <= 0) {
            \flash('error', 'Войдите в аккаунт.');
            \redirect('/login.php');
        }
        $user = $repo->findById($id);
        if (!$user || ($_SESSION['auth_version'] ?? null) !== $user->getAuthVersion()) {
            unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_role'], $_SESSION['auth_version'], $_SESSION['csrf_token']);
            session_regenerate_id(true);
            \redirect('/login.php');
        }
        $_SESSION['user_name'] = $user->getName();
        $_SESSION['user_role'] = $user->getRole();
        return $user;
    }

    public static function requireAdmin(UserRepository $repo): User
    {
        $user = self::requireUser($repo);
        if ($user->getRole() !== 'admin') {
            self::abort(403, 'Недостаточно прав.');
        }
        return $user;
    }

    public static function abort(int $status, string $message): never
    {
        http_response_code($status);
        header('Content-Type: text/plain; charset=UTF-8');
        echo $message;
        exit;
    }
}
