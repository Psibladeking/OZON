<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/core.php';
App\Services\Security::requirePostCsrf();
$pdo = db();
(new App\Controllers\OrderController($pdo, new App\Repositories\UserRepository($pdo),
    new App\Repositories\ProductRepository($pdo), new App\Repositories\OrderRepository($pdo)))->create();
