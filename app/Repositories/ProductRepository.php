<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use App\Services\Money;
use PDO;

final class ProductRepository
{
    public function __construct(private PDO $pdo) {}

    /** @return Product[] */
    public function findAll(): array
    {
        return array_map(static fn(array $row): Product => Product::fromArray($row),
            $this->pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll());
    }

    public function findById(int $id): ?Product
    {
        $products = $this->findByIds([$id]);
        return $products[0] ?? null;
    }

    /** @param int[] $ids @return Product[] */
    public function findByIds(array $ids, bool $lock = false): array
    {
        if ($ids === []) {
            return [];
        }
        $ids = array_values(array_unique(array_map('intval', $ids)));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT * FROM products WHERE id IN ($placeholders) ORDER BY id";
        if ($lock) {
            $sql .= ' FOR SHARE';
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($ids);
        return array_map(static fn(array $row): Product => Product::fromArray($row), $stmt->fetchAll());
    }

    public function create(Product $product): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO products (title, description, price, image, category)
            VALUES (:title, :description, :price, :image, :category)');
        $stmt->execute([
            'title' => $product->getTitle(),
            'description' => $product->getDescription(),
            'price' => Money::toDecimal($product->getPriceCents()),
            'image' => $product->getImage(),
            'category' => $product->getCategory(),
        ]);
        return (int) $this->pdo->lastInsertId();
    }
}
