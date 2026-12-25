<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/core.php';

(new App\Controllers\CatalogController(new App\Repositories\ProductRepository(db())))->index();
