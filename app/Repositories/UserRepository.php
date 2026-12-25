<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use PDO;

final class UserRepository
{
    public function __construct(private PDO $pdo) {}

    /** @return User[] */
    public function findAll(): array
    {
        $rows = $this->pdo->query('SELECT id, name, last_name, patronymic, email, role FROM users ORDER BY id DESC')->fetchAll();
        return array_map(static fn(array $row): User => User::fromArray($row), $rows);
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? User::fromArray($row) : null;
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ? User::fromArray($row) : null;
    }

    public function create(User $user): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO users (name, last_name, patronymic, email, password)
            VALUES (:name, :last_name, :patronymic, :email, :password)');
        $stmt->execute([
            'name' => $user->getName(),
            'last_name' => $user->getLastName(),
            'patronymic' => $user->getPatronymic(),
            'email' => $user->getEmail(),
            'password' => $user->getPasswordHash(),
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function updatePassword(int $userId, string $newHash, string $oldHash, bool $revokeSessions = false): bool
    {
        $sql = 'UPDATE users SET password = :new_hash';
        if ($revokeSessions) {
            $sql .= ', auth_version = auth_version + 1';
        }
        $stmt = $this->pdo->prepare($sql . ' WHERE id = :id AND BINARY password = :old_hash');
        $stmt->execute(['new_hash' => $newHash, 'old_hash' => $oldHash, 'id' => $userId]);
        return $stmt->rowCount() === 1;
    }
}
