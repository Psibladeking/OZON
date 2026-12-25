<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\RateLimiter;
use App\Services\Security;
use App\Services\Validator;
use PDOException;

final class AuthController
{
    public function __construct(private UserRepository $users, private RateLimiter $limiter) {}

    public function register(): never
    {
        Security::requirePostCsrf();
        if (isset($_SESSION['user_id'])) {
            \redirect('/profile.php');
        }
        if (!$this->limiter->consume('register-ip', RateLimiter::clientIp(), 10)) {
            \flash('error', 'Слишком много попыток. Попробуйте через 15 минут.');
            \redirect('/register.php');
        }
        $name = trim(\post_string('name'));
        $lastName = trim(\post_string('last_name'));
        $patronymic = trim(\post_string('patronymic'));
        $email = strtolower(trim(\post_string('email')));
        $password = \post_string('password');
        $confirmation = \post_string('confirm_password');

        if (!Validator::name($name) || !Validator::name($lastName) || ($patronymic !== '' && !Validator::name($patronymic))) {
            \flash('error', 'Проверьте имя, фамилию и отчество: 2–100 символов, буквы и допустимые разделители.');
            \redirect('/register.php');
        }
        if (!Validator::email($email)) {
            \flash('error', 'Введите корректный email.');
            \redirect('/register.php');
        }
        if (!Validator::password($password) || $password !== $confirmation) {
            \flash('error', 'Пароль: минимум 15 символов, максимум 72 байта. Подтверждение должно совпадать.');
            \redirect('/register.php');
        }
        if ($this->users->findByEmail($email)) {
            \flash('error', 'Не удалось создать аккаунт. Проверьте данные или войдите.');
            \redirect('/register.php');
        }
        $user = new User(null, $name, $lastName, $patronymic !== '' ? $patronymic : null, $email,
            password_hash($password, PASSWORD_DEFAULT), 'user');
        try {
            $id = $this->users->create($user);
        } catch (PDOException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                \flash('error', 'Не удалось создать аккаунт. Проверьте данные или войдите.');
                \redirect('/register.php');
            }
            throw $e;
        }
        Security::login($user, $id);
        \flash('success', 'Аккаунт создан.');
        \redirect('/profile.php');
    }

    public function login(): never
    {
        Security::requirePostCsrf();
        if (isset($_SESSION['user_id'])) {
            \redirect('/profile.php');
        }
        $email = strtolower(trim(\post_string('email')));
        $password = \post_string('password');
        $ipAllowed = $this->limiter->consume('login-ip', RateLimiter::clientIp(), 30);
        $emailAllowed = $ipAllowed && $this->limiter->consume('login-email', substr($email, 0, 254), 8);
        if (!$ipAllowed || !$emailAllowed) {
            \flash('error', 'Слишком много попыток входа. Попробуйте через 15 минут.');
            \redirect('/login.php');
        }
        if (!Validator::email($email) || $password === '' || strlen($password) > 72 || str_contains($password, "\0")) {
            \flash('error', 'Неверный email или пароль.');
            \redirect('/login.php');
        }

        $user = $this->users->findByEmail($email);
        if (!$user) {
            // Выполняем сопоставимую по стоимости операцию, не раскрывая существование аккаунта.
            password_hash('dummy-password-not-used-to-login', PASSWORD_DEFAULT);
        }
        if (!$user || !$user->verifyPassword($password)) {
            \flash('error', 'Неверный email или пароль.');
            \redirect('/login.php');
        }
        if (password_needs_rehash($user->getPasswordHash(), PASSWORD_DEFAULT)) {
            if (!$this->users->updatePassword((int) $user->getId(), password_hash($password, PASSWORD_DEFAULT), $user->getPasswordHash())) {
                \flash('error', 'Повторите вход.');
                \redirect('/login.php');
            }
        }
        Security::login($user, (int) $user->getId());
        \redirect('/index.php');
    }

    public function changePassword(): never
    {
        Security::requirePostCsrf();
        $user = Security::requireUser($this->users);
        if (!$this->limiter->consume('change-password', (string) $user->getId(), 8)) {
            \flash('error', 'Слишком много попыток. Попробуйте через 15 минут.');
            \redirect('/profile.php');
        }
        $old = \post_string('old_password');
        $new = \post_string('new_password');
        $confirmation = \post_string('confirm_password');
        if (strlen($old) > 72 || !$user->verifyPassword($old)) {
            \flash('error', 'Неверный текущий пароль.');
            \redirect('/profile.php');
        }
        if (!Validator::password($new) || $new !== $confirmation || $old === $new) {
            \flash('error', 'Новый пароль должен отличаться от старого, содержать от 15 символов до 72 байт и совпадать с подтверждением.');
            \redirect('/profile.php');
        }
        if (!$this->users->updatePassword((int) $user->getId(), password_hash($new, PASSWORD_DEFAULT), $user->getPasswordHash(), true)) {
            \flash('error', 'Пароль уже изменился. Повторите вход.');
            \redirect('/profile.php');
        }
        $updated = $this->users->findById((int) $user->getId());
        if (!$updated) {
            Security::logout();
            \redirect('/login.php');
        }
        Security::login($updated, (int) $updated->getId());
        \flash('success', 'Пароль изменён.');
        \redirect('/profile.php');
    }
}
