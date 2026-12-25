<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/core.php';
App\Services\Security::requirePostCsrf();
(new App\Controllers\AuthController(new App\Repositories\UserRepository(db()), new App\Services\RateLimiter(db())))->changePassword();
