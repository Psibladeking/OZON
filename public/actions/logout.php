<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/core.php';
App\Services\Security::requirePostCsrf();
App\Services\Security::logout();
redirect('/index.php');
