<?php
declare(strict_types=1);
namespace App\Repositories;

use PDO;

final class SignRepository {
    public function __construct(
        private PDO $pdo
    ){}

    public function findIdByName(string $name): ?int {
        $stmt = $this->pdo->prepare("
            SELECT id
            FROM signs
            WHERE name = ?
        ");

        $stmt->execute([$name]);

        $signId =$stmt->fetchColumn();

        return $signId !== false
            ? (int) $signId
            : null;
    }

    public function findNameById(int $id): ?string {
        $stmt = $this->pdo->prepare("SELECT name FROM signs WHERE id = ?");
        $stmt->execute([$id]);
        $name = $stmt->fetchColumn();

        return $name !== false
            ? $name
            : null;
    }
}