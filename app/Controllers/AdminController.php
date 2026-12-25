<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;
use App\Services\ImageStorage;
use App\Services\Money;
use App\Services\Security;
use App\Services\Validator;

final class AdminController
{
    public function __construct(private UserRepository $users, private ProductRepository $products,
        private ImageStorage $images) {}

    public function addProduct(): void
    {
        Security::requireAdmin($this->users);
        require APP_ROOT . '/app/Views/admin-product.php';
    }

    public function saveProduct(): never
    {
        Security::requirePostCsrf();
        Security::requireAdmin($this->users);
        $title = trim(\post_string('name'));
        $description = trim(\post_string('description'));
        $category = trim(\post_string('category'));
        $price = trim(\post_string('price'));

        try {
            $priceCents = Money::fromDecimal($price);
        } catch (\InvalidArgumentException) {
            $priceCents = 0;
        }
        if (!Validator::text($title, 1, 255) || !Validator::text($description, 1, 4000)
            || !Validator::text($category, 1, 100) || $priceCents <= 0 || $priceCents > 9_999_999_999) {
            \flash('error', 'Заполните все поля. Цена должна быть положительной, до 99 999 999,99 ₽.');
            \redirect('/admin/add-product.php');
        }
        try {
            $filename = $this->images->store(is_array($_FILES['image'] ?? null) ? $_FILES['image'] : []);
        } catch (\InvalidArgumentException $e) {
            \flash('error', $e->getMessage());
            \redirect('/admin/add-product.php');
        }

        try {
            $this->products->create(new Product(null, $title, $description, $priceCents, $filename, $category));
        } catch (\Throwable $e) {
            $this->images->remove($filename);
            throw $e;
        }
        \flash('success', 'Товар успешно добавлен.');
        \redirect('/admin/add-product.php');
    }
}
