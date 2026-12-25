<?php
declare(strict_types=1);

namespace App\Services;

final class Validator
{
    public static function name(string $value): bool
    {
        return mb_strlen($value) >= 2 && mb_strlen($value) <= 100
            && preg_match("/^\\p{L}[\\p{L}\\p{M} ’'-]*\\p{L}$/uD", $value) === 1;
    }

    public static function email(string $value): bool
    {
        return strlen($value) <= 254 && filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function password(string $value): bool
    {
        // Bcrypt ограничивает вход 72 байтами. Не усекать пароль молча.
        return mb_check_encoding($value, 'UTF-8') && mb_strlen($value) >= 15
            && strlen($value) <= 72 && !str_contains($value, "\0");
    }

    public static function text(string $value, int $min, int $max): bool
    {
        return mb_check_encoding($value, 'UTF-8') && mb_strlen($value) >= $min
            && mb_strlen($value) <= $max && !str_contains($value, "\0");
    }

    public static function positiveId(string $value): ?int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        return $id === false ? null : $id;
    }
}
