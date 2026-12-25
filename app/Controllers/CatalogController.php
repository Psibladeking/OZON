<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ProductRepository;

final class CatalogController
{
    public function __construct(private ProductRepository $products) {}
    public function index(): void
    {
        $products = $this->products->findAll();
        require APP_ROOT . '/app/Views/catalog.php';
    }
}
