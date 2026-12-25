<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/core.php';

(new App\Controllers\CartController(new App\Repositories\ProductRepository(db())))->show();
