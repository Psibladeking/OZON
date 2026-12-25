<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function post_string(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? $value : '';
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][$type] = $message;
}

function render_flash(): void
{
    foreach (['error', 'success'] as $type) {
        $value = $_SESSION['flash'][$type] ?? null;
        if (is_string($value)) {
            echo '<div class="alert alert-' . $type . '">' . e($value) . '</div>';
        }
    }
    unset($_SESSION['flash']);
}

function redirect(string $path): never
{
    // Вызывается только с внутренними маршрутам приложения.
    if (!str_starts_with($path, '/') || str_starts_with($path, '//') || str_contains($path, "\r") || str_contains($path, "\n") || str_contains($path, '\\')) {
        throw new InvalidArgumentException('Invalid redirect');
    }
    header('Location: ' . $path, true, 303);
    exit;
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(App\Services\Security::csrfToken()) . '">';
}
