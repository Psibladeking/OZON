<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Repositories\ProductRepository;

final class Cart
{
    public const MAX_QUANTITY = 99;
    public const MAX_PRODUCTS = 100;

    /** @return array<int,int> */
    public static function contents(): array
    {
        $raw = $_SESSION['cart'] ?? [];
        if (!is_array($raw)) {
            return [];
        }
        $cart = [];
        foreach ($raw as $id => $quantity) {
            if (is_int($id) && $id > 0 && is_int($quantity) && $quantity >= 1 && $quantity <= self::MAX_QUANTITY) {
                $cart[$id] = $quantity;
            }
            if (count($cart) >= self::MAX_PRODUCTS) {
                break;
            }
        }
        return $cart;
    }

    public static function add(int $id): bool
    {
        $cart = self::contents();
        if (($cart[$id] ?? 0) >= self::MAX_QUANTITY || (!isset($cart[$id]) && count($cart) >= self::MAX_PRODUCTS)) {
            return false;
        }
        $cart[$id] = ($cart[$id] ?? 0) + 1;
        $_SESSION['cart'] = $cart;
        return true;
    }

    public static function remove(int $id): void
    {
        $cart = self::contents();
        unset($cart[$id]);
        $_SESSION['cart'] = $cart;
    }

    public static function clear(): void { unset($_SESSION['cart']); }

    /** @param Product[] $products */
    public static function summarize(array $cart, array $products): array
    {
        $items = [];
        $total = 0;
        foreach ($products as $product) {
            $id = $product->getId();
            if ($id === null || !isset($cart[$id])) {
                continue;
            }
            $quantity = $cart[$id];
            $subtotal = $product->getPriceCents() * $quantity;
            $total += $subtotal;
            $items[] = ['product' => $product, 'quantity' => $quantity, 'subtotal' => $subtotal];
        }
        return ['items' => $items, 'total' => $total, 'missing' => count($cart) - count($items)];
    }
}
