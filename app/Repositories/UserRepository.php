<?php

declare(strict_types=1);
namespace App\Repositories;

use App\Constants\Database\UserKeys;
use App\DTO\User;
use PDO;

final class UserRepository {
    public function __construct(
        private PDO $pdo
    ) {}

    public function findById(int $id): ?User {
        $stmt = $this->pdo->prepare("
            SELECT
                id,
                username,
                email,
                password,
                birth_datetime,
                axis_id
            FROM users
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user === false) {
            return null;
        }

        return new User(
            id: $user[UserKeys::ID],
            userName: $user[UserKeys::USERNAME],
            email: $user[UserKeys::EMAIL],
            password: $user[UserKeys::PASSWORD],
            birthDatetime: $user[UserKeys::BIRTH_DATETIME],
            axisId: $user[UserKeys::AXIS_ID]
        );
    }


    public function findByEmail(string $email): ?User {
        $stmt = $this->pdo->prepare("
            SELECT
                id,
                username,
                email,
                password,
                birth_datetime,
                axis_id
            FROM users
            WHERE email = ?
        ");

        $stmt->execute([$email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user === false) {
            return null;
        }

        return new User(
            id: $user[UserKeys::ID],
            userName: $user[UserKeys::USERNAME],
            email: $user[UserKeys::EMAIL],
            password: $user[UserKeys::PASSWORD],
            birthDatetime: $user[UserKeys::BIRTH_DATETIME],
            axisId: $user[UserKeys::AXIS_ID]
        );
    }

    public function create(
        User $user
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
            $user->userName,
            $user->email,
            $user->password,
            $user->birthDatetime,
            $user->timezoneName,
            $user->timezoneOffset,
            $user->axisId
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updatePurpose(int $axisId, string $birthDatetime, int $userId): void {
        $stmt = $this->pdo->prepare("UPDATE users SET axis_id = ?, birth_datetime = ? WHERE id = ?");
        $stmt->execute([$axisId, $birthDatetime, $userId]);
    }

    public function findAxisIdById(int $userId): ?int
    {
        $stmt = $this->pdo->prepare("
            SELECT axis_id
            FROM users
            WHERE id = ?
        ");

        $stmt->execute([$userId]);

        $axisId = $stmt->fetchColumn();

        return $axisId !== false ? (int) $axisId : null;
    }
}