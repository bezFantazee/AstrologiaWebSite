<?php
declare(strict_types=1);
namespace App\Repositories;

use PDO;

final class PurposeRepository {
    public function __construct(
        private PDO $pdo
    ) {}

    public function findByAxisId(int $axisId): array {
        $stmt = $this->pdo->prepare("
            SELECT
                n.id as node_id,
                n.type,
                n.title,
                n.description,
                n.conclusion,
                t.content
            FROM axis a
            JOIN nodes n ON n.axis_id = a.id
            LEFT JOIN traits t ON t.node_id = n.id
            WHERE a.id = ?
            ORDER BY n.id, t.id
        ");

        $stmt->execute([$axisId]);

        return $stmt->fetchAll();
    }
}