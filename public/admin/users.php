<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/core.php';
(new App\Controllers\UserController(new App\Repositories\UserRepository(db()), new App\Repositories\OrderRepository(db())))->index();
