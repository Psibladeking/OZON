<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\ProductRepository;
use App\Repositories\OrderRepository;
use App\Repositories\UserRepository;
use App\Services\Cart;
use App\Services\Security;
use App\Services\Validator;
use PDO;

final class OrderController
{
    public function __construct(private PDO $pdo, private UserRepository $users,
        private ProductRepository $products, private OrderRepository $orders) {}

    public function create(): never
    {
        Security::requirePostCsrf();
        $user = Security::requireUser($this->users);
        $name = trim(\post_string('customer_name'));
        $phone = trim(\post_string('phone'));
        $address = trim(\post_string('address'));
        $digits = preg_replace('/\D/', '', $phone);
        if (!Validator::text($name, 2, 200) || !preg_match('/^[+0-9 ()-]{7,30}$/D', $phone)
            || strlen($digits) < 7 || strlen($digits) > 15 || !Validator::text($address, 5, 500)) {
            \flash('error', 'Проверьте имя, телефон и адрес доставки.');
            \redirect('/cart.php');
        }
        $cart = Cart::contents();
        if (!$cart) {
            \flash('error', 'Корзина пуста.');
            \redirect('/cart.php');
        }
        $this->pdo->beginTransaction();
        try {
            $summary = Cart::summarize($cart, $this->products->findByIds(array_keys($cart), true));
            if ($summary['missing'] > 0 || !$summary['items'] || $summary['total'] <= 0) {
                $this->pdo->rollBack();
                \flash('error', 'Часть товаров недоступна. Очистите или обновите корзину.');
                \redirect('/cart.php');
            }
            $orderId = $this->orders->create((int) $user->getId(), $name, $phone, $address,
                $summary['total'], $summary['items']);
            $this->pdo->commit();
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
        Cart::clear();
        \flash('success', 'Заказ №' . $orderId . ' успешно оформлен.');
        \redirect('/profile.php');
    }
}
