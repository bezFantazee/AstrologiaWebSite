<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Constants\Database\PurposeKeys;
use App\DTO\Purpose;
use PDO;

final class PurposeRepository {
    public function __construct(
        private PDO $pdo
    ) {}

    /**
     * @return Purpose[]
     */
    public function findByAxisId(int $axisId): array {
        $stmt = $this->pdo->prepare("
            SELECT
                n.id as node_id,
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

        $rows = $stmt->fetchAll();

        return array_map(
            fn(array $row): Purpose => new Purpose(
                nodeId: (int) $row[PurposeKeys::NODE_ID],
                title: $row[PurposeKeys::TITLE],
                description: $row[PurposeKeys::DESCRIPTION],
                conclusion: $row[PurposeKeys::CONCLUSION],
                content: $row[PurposeKeys::CONTENT]
            ),
            $rows
        );
    }
}