<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Constants\Database\AxisKeys;
use App\DTO\Axis;
use PDO;

final class AxisRepository {
    public function __construct(
        private PDO $pdo
    ) {}

    public function findIdBySigns(
        int $southSignId,
        int $northSignId
    ): ?int {
        $stmt = $this->pdo->prepare("
            SELECT id 
            FROM axis 
            WHERE south_sign_id = ? AND north_sign_id = ?
        ");

        $stmt->execute([
            $southSignId,
            $northSignId
        ]);

        $axisId = $stmt->fetchColumn();

        return $axisId !== false
            ? (int) $axisId
            : null;
    }

    public function findSignsById(int $axisId): Axis {
        $stmt = $this->pdo->prepare("SELECT south_sign_id, north_sign_id FROM axis WHERE id = ?");
        $stmt->execute([$axisId]);
        $axisData = $stmt->fetch(PDO::FETCH_ASSOC);

        return new Axis(
            southSignId: $axisData[AxisKeys::SOUTH_SIGN_ID],
            northSignId: $axisData[AxisKeys::NORTH_SIGN_ID]
        );
    }
}