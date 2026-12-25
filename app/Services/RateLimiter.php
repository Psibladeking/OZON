<?php
declare(strict_types=1);

namespace App\Services;

use PDO;

final class RateLimiter
{
    public function __construct(private PDO $pdo) {}

    // Ключ не содержит email/IP в открытом виде; счётчик находится в общей БД,
    // поэтому новая cookie не сбрасывает лимит. Окно 15 минут.
    public function consume(string $scope, string $subject, int $limit): bool
    {
        $key = hash('sha256', $scope . ':' . $subject);
        $this->pdo->beginTransaction();
        try {
            $sql = 'INSERT INTO auth_attempts (bucket_key, attempts, window_started_at)
                    VALUES (:bucket_key, 1, CURRENT_TIMESTAMP)
                    ON DUPLICATE KEY UPDATE
                    attempts = IF(window_started_at <= CURRENT_TIMESTAMP - INTERVAL 15 MINUTE, 1, LEAST(attempts + 1, 1000000)),
                    window_started_at = IF(window_started_at <= CURRENT_TIMESTAMP - INTERVAL 15 MINUTE, CURRENT_TIMESTAMP, window_started_at)';
            $this->pdo->prepare($sql)->execute(['bucket_key' => $key]);
            $stmt = $this->pdo->prepare('SELECT attempts FROM auth_attempts WHERE bucket_key = :bucket_key');
            $stmt->execute(['bucket_key' => $key]);
            $allowed = (int) $stmt->fetchColumn() <= $limit;
            $this->pdo->commit();
        } catch (\Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
        // Периодическое удаление старых счётчиков; не влияет на окно лимита.
        if (random_int(1, 100) === 1) {
            $this->pdo->exec('DELETE FROM auth_attempts WHERE window_started_at < CURRENT_TIMESTAMP - INTERVAL 1 DAY');
        }
        return $allowed;
    }

    public static function clientIp(): string
    {
        // Не доверяем заголовку X-Forwarded-For от клиента.
        return (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    }
}
