<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Services\Money;
use PDO;

final class OrderRepository
{
    public function __construct(private PDO $pdo) {}

    public function create(int $userId, string $name, string $phone, string $address, int $total, array $items): int
    {
        if (!$this->pdo->inTransaction()) {
            throw new \LogicException('Order creation requires a transaction');
        }
        $stmt = $this->pdo->prepare('INSERT INTO orders (user_id, customer_name, phone, address, total_price)
            VALUES (:user_id, :name, :phone, :address, :total)');
        $stmt->execute(['user_id' => $userId, 'name' => $name, 'phone' => $phone,
            'address' => $address, 'total' => Money::toDecimal($total)]);
        $orderId = (int) $this->pdo->lastInsertId();
        $stmt = $this->pdo->prepare('INSERT INTO order_items (order_id, product_id, product_title, quantity, price)
            VALUES (:order_id, :product_id, :title, :quantity, :price)');
        foreach ($items as $item) {
            $product = $item['product'];
            $stmt->execute(['order_id' => $orderId, 'product_id' => $product->getId(), 'title' => $product->getTitle(),
                'quantity' => $item['quantity'], 'price' => Money::toDecimal($product->getPriceCents())]);
        }
        return $orderId;
    }

    public function findByUserId(int $userId): array
    {
        $stmt = $this->pdo->prepare('SELECT id, total_price, created_at FROM orders WHERE user_id = :user_id ORDER BY id DESC LIMIT 100');
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }
}
