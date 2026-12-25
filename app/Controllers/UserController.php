<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\UserRepository;
use App\Repositories\OrderRepository;
use App\Services\Security;

final class UserController
{
    public function __construct(private UserRepository $users, private OrderRepository $orders) {}

    public function profile(): void
    {
        $user = Security::requireUser($this->users);
        $orders = $this->orders->findByUserId((int) $user->getId());
        require APP_ROOT . '/app/Views/users/profile.php';
    }

    public function index(): void
    {
        Security::requireAdmin($this->users);
        $users = $this->users->findAll();
        require APP_ROOT . '/app/Views/users/index.php';
    }
}
