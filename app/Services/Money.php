<?php
declare(strict_types=1);

namespace App\Services;

final class Money
{
    public static function fromDecimal(string $value): int
    {
        if (!preg_match('/^(0|[1-9][0-9]{0,11})(?:\.([0-9]{1,2}))?$/D', $value, $match)) {
            throw new \InvalidArgumentException('Invalid decimal amount');
        }
        return (int) $match[1] * 100 + (int) str_pad($match[2] ?? '', 2, '0');
    }

    public static function toDecimal(int $cents): string
    {
        if ($cents < 0) {
            throw new \InvalidArgumentException('Negative amount');
        }
        return intdiv($cents, 100) . '.' . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function display(int $cents): string
    {
        $parts = explode('.', self::toDecimal($cents));
        $whole = preg_replace('/\B(?=(\d{3})+(?!\d))/', ' ', $parts[0]);
        return $whole . ',' . $parts[1] . ' ₽';
    }
}
