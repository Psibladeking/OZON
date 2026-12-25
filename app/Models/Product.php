<?php
declare(strict_types=1);

namespace App\Models;

use App\Services\Money;

final class Product
{
    public function __construct(
        private ?int $id,
        private string $title,
        private string $description,
        private int $priceCents,
        private string $image,
        private string $category = ''
    ) {}

    public static function fromArray(array $row): self
    {
        return new self((int) $row['id'], (string) $row['title'], (string) ($row['description'] ?? ''),
            Money::fromDecimal((string) $row['price']), (string) ($row['image'] ?? 'no-image.png'),
            (string) ($row['category'] ?? ''));
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getPriceCents(): int { return $this->priceCents; }
    public function getImage(): string { return $this->image; }
    public function getCategory(): string { return $this->category; }
    public function getImageUrl(): string
    {
        $filename = basename(str_replace('\\', '/', $this->image));
        return '/product-image.php?file=' . rawurlencode($filename);
    }
}
