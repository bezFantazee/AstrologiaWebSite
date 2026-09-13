<?php

declare(strict_types=1);
namespace App\Repositories;
use PDO;

final class UserRepository {
    public function __construct(
        private PDO $pdo
    ) {}

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                id,
                username,
                email,
                password,
                birth_datetime,
                timezone_name,
                timezone_offset,
                axis_id
            FROM users
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }


    public function findByEmail(string $email): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT
                id,
                username,
                email,
                password,
                birth_datetime,
                timezone_name,
                timezone_offset,
                axis_id
            FROM users
            WHERE email = ?
        ");

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    public function create(
        string $username,
        string $email,
        string $passwordHash,
        string $birthDatetime,
        string $timezone,
        float $timezoneOffset,
        ?int $axisId
    ): int {
        $stmt = $this->pdo->prepare("
            INSERT INTO users (
                username,
                email,
                password,
                birth_datetime,
                timezone_name,
                timezone_offset,
                axis_id
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $username,
            $email,
            $passwordHash,
            $birthDatetime,
            $timezone,
            $timezoneOffset,
            $axisId
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updatePurpose(int $axisId, string $birthDatetime, int $userId): void {
        $stmt = $this->pdo->prepare("UPDATE users SET axis_id = ?, birth_datetime = ? WHERE id = ?");
        $stmt->execute([$axisId, $birthDatetime, $userId]);
    }
}