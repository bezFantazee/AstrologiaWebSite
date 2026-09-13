<?php
declare(strict_types=1);

namespace App\Services;

use App\Constants\Database\AxisKeys;
use App\DTO\AxisSigns;
use App\Repositories\AxisRepository;
use App\Repositories\SignRepository;
use Exception;

final class AxisService {
    public function __construct(
        private AxisRepository $axisRepository,
        private SignRepository $signRepository
    ) {}

    public function findBySigns(
        string $southSign,
        string $northSign
    ): ?int {
        $southSignId = $this->signRepository->findIdByName($southSign);
        $northSignId = $this->signRepository->findIdByName($northSign);

        if ($southSignId === null || $northSignId === null) {
            throw new Exception("Знак не найден в базе данных");
        }

        $axisId = $this->axisRepository->findIdBySigns($southSignId, $northSignId);

        return $axisId;
    }

    public function getSigns(int $axisId): AxisSigns {
        $axisData = $this->axisRepository->findSignsById($axisId);

        if (! $axisData) {
            throw new Exception("Ось пользователя не найдена");
        }
        
        $southSignId = $axisData[AxisKeys::SOUTH_SIGN_ID];
        $northSignId = $axisData[AxisKeys::NORTH_SIGN_ID];

        $southSignName = $this->signRepository->findNameById($southSignId);
        $northSignName = $this->signRepository->findNameById($northSignId);

        if(!$southSignId === null || $northSignId === null) {
            throw new Exception("Найдены неккоректные узлы");
        }

        return new AxisSigns(
            southSign: $southSignName,
            northSign: $northSignName
        );
    }
}