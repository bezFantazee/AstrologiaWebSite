<?php
declare(strict_types=1);
namespace App\Services;

use App\Repositories\SignRepository;
use App\Repositories\AxisRepository;
use App\Repositories\PurposeRepository;
use App\Infrastructure\SwissEphemeris;
use App\Repositories\UserRepository;
use DateTime;
use DateTimeZone;
use Exception;

class PurposeService {
    public function __construct(
        private SwissEphemeris $ephemeris,
        private SignRepository $signRepository,
        private AxisRepository $axisRepository,
        private PurposeRepository $purposeRepository,
        private UserRepository $userRepository
    ) {}

    public function calculate(
        string $birthDate,
        string $birthTime,
        string $timezone
    ): array {
        $date = new DateTime($birthDate);
        $time = DateTime::createFromFormat('H:i', $birthTime);
        if($time === false) {
            throw new Exception('Некорректное время');
        }

        $timezone = new DateTimeZone($timezone);

        $datetime = new DateTime($birthDate . ' ' . $birthTime, $timezone);
        if($datetime === false) {
            throw new Exception('Некорректные данные о рождении');
        }

        $offset = $timezone->getOffset($datetime) / 3600;

        $apiResult = $this->ephemeris->getTrueNode(
            (int)$date->format('Y'),
            (int)$date->format('m'),
            (int)$date->format('d'),
            (int)$time->format('H'),
            (int)$time->format('i'),
            $offset
        );

        $southSign = $apiResult["south_sign"];
        $northSign = $apiResult["north_sign"];

        $southSignId = $this->signRepository->findIdByName($southSign);
        $northSignId = $this->signRepository->findIdByName($northSign);

        if (!$southSignId || !$northSignId) {
            throw new Exception("Знак не найден в базе данных");
        }

        $axisId = $this->axisRepository->findIdBySigns($southSignId, $northSignId);

        if (!$axisId) {
            throw new Exception("Ось не найдена");
        }

        $_SESSION['axis_id'] = $axisId;
        $_SESSION['birth_datetime'] = $birthDate . ' ' . $birthTime . ':00';

        $rows = $this->purposeRepository->findByAxisId($axisId);

        $purpose = $this->structurePurpose($rows);

        return [
            'success' => true,
            'southSign' => $southSign,
            'northSign' => $northSign,
            'data' => array_values($purpose)
        ];
    }

    public function getForUser(int $userId): array {
        $user = $this->userRepository->findById($userId);

        if ($user && $user['axis_id']) {
            $userAxisId = $user['axis_id'];
            $axisData = $this->axisRepository->findSignsById($userAxisId);

            if (! $axisData) {
                throw new Exception("Ось пользователя не найдена");
            }
            $southSignId = $axisData['south_sign_id'];
            $northSignId = $axisData['north_sign_id'];

            $southSignName = $this->signRepository->findNameById($southSignId);
            $northSignName = $this->signRepository->findNameById($northSignId);

            if(! $southSignName || !$northSignName) {
                throw new Exception("Найдены неккоректные узлы");
            }

            $rows = $this->purposeRepository->findByAxisId($userAxisId);

            $purpose = $this->structurePurpose($rows);

            return [
                'success' => true,
                'southSign' => $southSignName,
                'northSign' => $northSignName,
                'data' => array_values($purpose)
            ];
        } else {
            return [
                'success' => false,
                'error' => "Предназначение еще не определено"
            ];
        }
    }

    public function saveToProfile(int $axisId, string $birthDatetime, int $userId): void {
        $this->userRepository->updatePurpose($axisId, $birthDatetime, $userId);
    }

    public function getSaveStatus(int $userId): ?int {
        $user = $this->userRepository->findById($userId);
        if(! $user) {
            return null;
        }
        return $user['axis_id'];
    }

    private function structurePurpose(array $rows): array {
        $structuredResult = [];
        foreach ($rows as $row) {
            $nodeId = $row['node_id'];

            if(!isset($structuredResult[$nodeId])) {
                $structuredResult[$nodeId] = [
                    'title' => $row['title'],
                    'description' => $row['description'],
                    'conclusion' => $row['conclusion'],
                    'traits' => []
                ];
            }

            if ($row['content']) {
                $structuredResult[$nodeId]['traits'] [] = $row['content'];
            }
        }

        return $structuredResult;
    }
}