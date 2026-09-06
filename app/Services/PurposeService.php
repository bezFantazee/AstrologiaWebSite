<?php
declare(strict_types=1);
namespace App\Services;

use App\Constants\ResponseKeys;
use App\Repositories\SignRepository;
use App\Repositories\AxisRepository;
use App\Repositories\PurposeRepository;
use App\Infrastructure\SwissEphemeris;
use App\Repositories\UserRepository;
use App\Constants\SessionKeys;
use App\Constants\EphemerisKeys;
use App\Constants\Database\AxisKeys;
use App\Constants\Database\PurposeKeys;
use App\Constants\Database\UserKeys;
use App\Http\Session\SessionManager;
use DateTime;
use DateTimeZone;
use Exception;

class PurposeService {
    public function __construct(
        private SwissEphemeris $ephemeris,
        private SignRepository $signRepository,
        private AxisRepository $axisRepository,
        private PurposeRepository $purposeRepository,
        private UserRepository $userRepository,
        private SessionManager $session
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

        $southSign = $apiResult[EphemerisKeys::SOUTH_SIGN];
        $northSign = $apiResult[EphemerisKeys::NORTH_SIGN];

        $southSignId = $this->signRepository->findIdByName($southSign);
        $northSignId = $this->signRepository->findIdByName($northSign);

        if (!$southSignId || !$northSignId) {
            throw new Exception("Знак не найден в базе данных");
        }

        $axisId = $this->axisRepository->findIdBySigns($southSignId, $northSignId);

        if (!$axisId) {
            throw new Exception("Ось не найдена");
        }

        $this->session->set(SessionKeys::AXIS_ID, $axisId);
        $this->session->set(SessionKeys::BIRTH_DATETIME, $birthDate . ' ' . $birthTime . ':00');

        $rows = $this->purposeRepository->findByAxisId($axisId);

        $purpose = $this->structurePurpose($rows);

        return [
            ResponseKeys::SUCCESS => true,
            ResponseKeys::SOUTHSIGN => $southSign,
            ResponseKeys::NORTHSIGN => $northSign,
            ResponseKeys::DATA => array_values($purpose)
        ];
    }

    public function getForUser(int $userId): array {
        $user = $this->userRepository->findById($userId);

        if ($user && $user[UserKeys::AXIS_ID]) {
            $userAxisId = $user[UserKeys::AXIS_ID];
            $axisData = $this->axisRepository->findSignsById($userAxisId);

            if (! $axisData) {
                throw new Exception("Ось пользователя не найдена");
            }
            $southSignId = $axisData[AxisKeys::SOUTH_SIGN_ID];
            $northSignId = $axisData[AxisKeys::NORTH_SIGN_ID];

            $southSignName = $this->signRepository->findNameById($southSignId);
            $northSignName = $this->signRepository->findNameById($northSignId);

            if(! $southSignName || !$northSignName) {
                throw new Exception("Найдены неккоректные узлы");
            }

            $rows = $this->purposeRepository->findByAxisId($userAxisId);

            $purpose = $this->structurePurpose($rows);

            return [
                ResponseKeys::SUCCESS => true,
                ResponseKeys::SOUTHSIGN => $southSignName,
                ResponseKeys::NORTHSIGN => $northSignName,
                ResponseKeys::DATA => array_values($purpose)
            ];
        } else {
            return [
                ResponseKeys::SUCCESS => false,
                ResponseKeys::ERROR => "Предназначение еще не определено"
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
        return $user[UserKeys::AXIS_ID];
    }

    private function structurePurpose(array $rows): array {
        $structuredResult = [];
        foreach ($rows as $row) {
            $nodeId = $row[PurposeKeys::NODE_ID];

            if(!isset($structuredResult[$nodeId])) {
                $structuredResult[$nodeId] = [
                    'title' => $row[PurposeKeys::TITLE],
                    'description' => $row[PurposeKeys::DESCRIPTION],
                    'conclusion' => $row[PurposeKeys::CONCLUSION],
                    'traits' => []
                ];
            }

            if ($row[PurposeKeys::CONTENT]) {
                $structuredResult[$nodeId]['traits'] [] = $row[PurposeKeys::CONTENT];
            }
        }

        return $structuredResult;
    }
}