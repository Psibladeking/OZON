<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ProductRepository;
use App\Services\Cart;
use App\Services\Security;
use App\Services\Validator;

final class CartController
{
    public function __construct(private ProductRepository $products) {}

    public function add(): never
    {
        Security::requirePostCsrf();
        $id = Validator::positiveId(\post_string('id'));
        if (!$id || !$this->products->findById($id)) {
            \flash('error', 'Товар не найден.');
        } elseif (!Cart::add($id)) {
            \flash('error', 'Достигнут предел размера корзины.');
        } else {
            \flash('success', 'Товар добавлен в корзину.');
        }
        \redirect('/index.php');
    }

    public function update(): never
    {
        Security::requirePostCsrf();
        $operation = \post_string('operation');
        if ($operation === 'clear') {
            Cart::clear();
        } elseif ($operation === 'remove') {
            $id = Validator::positiveId(\post_string('id'));
            if ($id !== null) {
                Cart::remove($id);
            }
        } else {
            Security::abort(400, 'Неизвестное действие.');
        }
        \redirect('/cart.php');
    }

    public function show(): void
    {
        $cart = Cart::contents();
        $summary = Cart::summarize($cart, $this->products->findByIds(array_keys($cart)));
        require APP_ROOT . '/app/Views/cart.php';
    }
}
