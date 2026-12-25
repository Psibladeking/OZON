<?php
declare(strict_types=1);

namespace App\Models;

final class User
{
    public function __construct(
        private ?int $id,
        private string $name,
        private string $lastName,
        private ?string $patronymic,
        private string $email,
        private string $passwordHash,
        private string $role = 'user',
        private int $authVersion = 0
    ) {}

    public static function fromArray(array $row): self
    {
        return new self((int) $row['id'], (string) $row['name'], (string) ($row['last_name'] ?? ''),
            $row['patronymic'] ?? null, (string) $row['email'], (string) ($row['password'] ?? ''),
            (string) ($row['role'] ?? 'user'), (int) ($row['auth_version'] ?? 0));
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getLastName(): string { return $this->lastName; }
    public function getPatronymic(): ?string { return $this->patronymic; }
    public function getEmail(): string { return $this->email; }
    public function getPasswordHash(): string { return $this->passwordHash; }
    public function getRole(): string { return $this->role; }
    public function getAuthVersion(): int { return $this->authVersion; }
    public function getFullName(): string
    {
        return trim($this->lastName . ' ' . $this->name . ' ' . ($this->patronymic ?? ''));
    }
    public function verifyPassword(string $plain): bool
    {
        return $this->passwordHash !== '' && !str_contains($plain, "\0") && password_verify($plain, $this->passwordHash);
    }
}
